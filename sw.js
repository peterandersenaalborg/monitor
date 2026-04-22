// SmartNotifyer Service Worker
const CACHE = 'sn-monitor-v1';
const POLL_INTERVAL = 20000; // 20 sek i baggrunden

// ── Install ───────────────────────────────────────────────────
self.addEventListener('install', e => {
  self.skipWaiting();
});

self.addEventListener('activate', e => {
  e.waitUntil(clients.claim());
});

// ── Baggrunds-polling via periodic sync (Android Chrome) ──────
self.addEventListener('periodicsync', e => {
  if (e.tag === 'alarm-poll') {
    e.waitUntil(pollAlarm());
  }
});

// ── Besked fra app — start/stop baggrunds-poll ────────────────
self.addEventListener('message', e => {
  if (e.data === 'START_POLL') {
    startBackgroundPoll();
  }
  if (e.data === 'STOP_POLL') {
    stopBackgroundPoll();
  }
});

let pollTimer = null;

function startBackgroundPoll() {
  if (pollTimer) return;
  pollTimer = setInterval(pollAlarm, POLL_INTERVAL);
}

function stopBackgroundPoll() {
  if (pollTimer) { clearInterval(pollTimer); pollTimer = null; }
}

// ── Poll API ──────────────────────────────────────────────────
async function pollAlarm() {
  try {
    const r = await fetch('/smartnotifyer/api.php?action=alarm_monitor', {
      credentials: 'include'
    });
    if (!r.ok) return;
    const data = await r.json();

    if (data.alarm) {
      // Tjek om appen er åben og i forgrunden
      const allClients = await clients.matchAll({ type: 'window', includeUncontrolled: true });
      const appOpen = allClients.some(c => c.visibilityState === 'visible');

      // Send besked til app hvis den er åben
      allClients.forEach(c => c.postMessage({ type: 'ALARM', data }));

      // Vis notifikation hvis appen er i baggrunden
      if (!appOpen) {
        await self.registration.showNotification('⚠ ALARM: ' + (data.kilde || 'Alarm'), {
          body: data.besked || '',
          icon: '/smartnotifyer/app/icon-192.png',
          badge: '/smartnotifyer/app/icon-192.png',
          tag: 'alarm-' + (data.id || '0'),
          renotify: true,
          requireInteraction: true,
          vibrate: [300, 100, 300, 100, 300],
          data: { alarmId: data.id, url: '/smartnotifyer/alarm_monitor.php' }
        });
      }
    }
  } catch(e) {}
}

// ── Klik på notifikation — åbn appen ─────────────────────────
self.addEventListener('notificationclick', e => {
  e.notification.close();
  e.waitUntil(
    clients.matchAll({ type: 'window', includeUncontrolled: true }).then(all => {
      const existing = all.find(c => c.url.includes('alarm_monitor'));
      if (existing) return existing.focus();
      return clients.openWindow(e.notification.data?.url || '/smartnotifyer/alarm_monitor.php');
    })
  );
});
