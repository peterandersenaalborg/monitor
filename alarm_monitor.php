<!DOCTYPE html>
<html lang="da">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta name="theme-color" content="#1a56db">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="SN Monitor">
<meta name="mobile-web-app-capable" content="yes">
<link rel="manifest" href="/smartnotifyer/app/manifest.json">
<link rel="apple-touch-icon" href="/smartnotifyer/app/icon-192.png">
<title>SmartNotifyer — Monitor</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Mono:wght@400;500&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --ink:#0d1117;--ink2:#3d4450;--muted:#8a919e;--border:#e8eaed;
  --bg:#f7f8fa;--white:#fff;
  --blue:#1a56db;--blue-lt:#eff4ff;
  --green:#16a34a;--green-lt:#ecfdf5;
  --red:#dc2626;--red-lt:#fef2f2;
  --amber:#b45309;--amber-lt:#fffbeb;
  --serif:'DM Serif Display',Georgia,serif;
  --sans:'DM Sans',sans-serif;
  --mono:'DM Mono',monospace;
}
html,body{height:100%;font-family:var(--sans);color:var(--ink);background:var(--bg);font-size:15px;line-height:1.5;-webkit-font-smoothing:antialiased}
.topbar{position:fixed;top:0;left:0;right:0;z-index:50;background:var(--white);border-bottom:1px solid var(--border);height:56px;display:flex;align-items:center;justify-content:space-between;padding:0 20px;}
.logo{font-family:var(--serif);font-size:20px;color:var(--ink)}
.logo em{color:var(--blue);font-style:normal}
.topbar-right{display:flex;align-items:center;gap:12px}
.status-pill{display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600;transition:.3s;}
.status-pill.online{background:var(--green-lt);color:var(--green)}
.status-pill.offline{background:var(--border);color:var(--muted)}
.status-pill.alarm{background:var(--red-lt);color:var(--red)}
.dot{width:7px;height:7px;border-radius:50%;background:currentColor}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.25}}
.dot.pulse{animation:pulse 1s infinite}
.main{padding:80px 20px 40px;max-width:480px;margin:0 auto}
.card{background:var(--white);border:1px solid var(--border);border-radius:14px;padding:20px;margin-bottom:14px;}
.card-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--muted);margin-bottom:14px}
.status-card{text-align:center;padding:32px 20px}
.status-icon{width:72px;height:72px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:32px;transition:.3s;}
.status-icon.ok{background:var(--green-lt)}
.status-icon.alarm{background:var(--red-lt);animation:shake .4s ease infinite}
.status-icon.offline{background:var(--border)}
@keyframes shake{0%,100%{transform:translateX(0)}20%{transform:translateX(-4px)}40%{transform:translateX(4px)}60%{transform:translateX(-4px)}80%{transform:translateX(4px)}}
.status-headline{font-family:var(--serif);font-size:26px;color:var(--ink);margin-bottom:6px}
.status-sub{font-size:13px;color:var(--muted)}
.alarm-overlay{position:fixed;inset:0;z-index:200;background:rgba(220,38,38,0.96);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:32px;text-align:center;opacity:0;pointer-events:none;transition:opacity .25s;}
.alarm-overlay.show{opacity:1;pointer-events:all}
.alarm-overlay-kilde{font-size:13px;font-weight:600;color:rgba(255,255,255,.7);text-transform:uppercase;letter-spacing:.8px;margin-bottom:12px;}
.alarm-overlay-besked{font-family:var(--serif);font-size:32px;color:#fff;line-height:1.2;margin-bottom:8px;}
.alarm-overlay-tid{font-size:12px;color:rgba(255,255,255,.6);margin-bottom:36px}
.dismiss-btn{background:#fff;color:var(--red);border:none;font-family:var(--sans);font-size:15px;font-weight:600;padding:14px 36px;border-radius:12px;cursor:pointer;width:100%;max-width:320px;transition:transform .1s,opacity .1s;}
.dismiss-btn:active{transform:scale(.97);opacity:.9}
.log-item{display:flex;align-items:flex-start;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border);gap:12px;}
.log-item:last-child{border-bottom:none}
.log-kilde{display:inline-block;font-size:11px;font-weight:700;background:var(--bg);border:1px solid var(--border);padding:2px 8px;border-radius:5px;margin-bottom:3px;}
.log-besked{font-size:13px;color:var(--ink2)}
.log-tid{font-size:11px;color:var(--muted);white-space:nowrap;font-family:var(--mono);padding-top:2px}
.empty{color:var(--muted);font-size:13px;text-align:center;padding:20px}
.poll-row{display:flex;align-items:center;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border)}
.poll-row:last-child{border-bottom:none}
.poll-lbl{font-size:13px;color:var(--ink2)}
.poll-val{font-size:13px;font-family:var(--mono);color:var(--ink)}
.btn{display:inline-flex;align-items:center;gap:5px;padding:8px 16px;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;border:1px solid var(--border);background:var(--white);color:var(--ink2);font-family:var(--sans);transition:.15s}
.btn:hover{background:var(--bg)}
.btn.blue{background:var(--blue);color:#fff;border-color:var(--blue)}
.notif-banner{background:var(--amber-lt);border:1px solid #fde68a;color:var(--amber);border-radius:10px;padding:10px 14px;font-size:12px;margin-bottom:14px;display:none}
.notif-banner.show{display:flex;align-items:center;justify-content:space-between;gap:10px}
.install-banner{background:var(--blue-lt);border:1px solid #bfdbfe;color:var(--blue);border-radius:10px;padding:10px 14px;font-size:12px;margin-bottom:14px;display:none;align-items:center;justify-content:space-between;gap:10px}
.install-banner.show{display:flex}
</style>
</head>
<body>

<header class="topbar">
  <div class="logo">Smart<em>Notifyer</em></div>
  <div class="topbar-right">
    <span class="status-pill offline" id="status-pill">
      <span class="dot" id="status-dot"></span>
      <span id="status-text">Forbinder...</span>
    </span>
    <a href="/smartnotifyer/dashboard.php" class="btn" style="font-size:12px;padding:5px 10px">← Dashboard</a>
  </div>
</header>

<div class="alarm-overlay" id="alarm-overlay">
  <div class="alarm-overlay-kilde" id="ov-kilde"></div>
  <div class="alarm-overlay-besked" id="ov-besked"></div>
  <div class="alarm-overlay-tid" id="ov-tid"></div>
  <button class="dismiss-btn" onclick="kvitterAlarm()">Kvittér alarm</button>
</div>

<main class="main">

  <div class="install-banner" id="install-banner">
    <span>Tilføj til hjemskærm for at bruge som app</span>
    <button class="btn blue" onclick="installPWA()" style="font-size:12px;padding:5px 12px;white-space:nowrap">Installér</button>
  </div>

  <div class="notif-banner" id="notif-banner">
    <span>Tillad notifikationer for advarsler når appen er i baggrunden</span>
    <button class="btn blue" onclick="requestNotif()" style="white-space:nowrap;font-size:12px;padding:5px 12px">Tillad</button>
  </div>

  <div class="card status-card">
    <div class="status-icon ok" id="status-icon">✓</div>
    <div class="status-headline" id="status-headline">Ingen alarm</div>
    <div class="status-sub" id="status-sub">Overvåger dit system...</div>
  </div>

  <div class="card">
    <div class="card-label">Overvågning</div>
    <div class="poll-row"><span class="poll-lbl">Status</span><span class="poll-val" id="info-status">—</span></div>
    <div class="poll-row"><span class="poll-lbl">Sidst tjekket</span><span class="poll-val" id="info-sidst">—</span></div>
    <div class="poll-row"><span class="poll-lbl">Næste tjek om</span><span class="poll-val" id="info-naeste">—</span></div>
    <div class="poll-row"><span class="poll-lbl">Telefon</span><span class="poll-val" id="info-telefon">—</span></div>
  </div>

  <div class="card">
    <div class="card-label">Seneste alarmer</div>
    <div id="alarm-log"><div class="empty">Ingen alarmer</div></div>
  </div>

</main>

<script>
const API      = '/smartnotifyer/api.php';
const POLL_SEC = 15;

let lastAlarmId    = -1;
let countdown      = 0;
let countdownTimer = null;
let alarmLog       = [];
let currentAlarm   = null;
let audioCtx       = null;
let deferredPrompt = null;

// ── PWA install ───────────────────────────────────────────────
window.addEventListener('beforeinstallprompt', e => {
  e.preventDefault();
  deferredPrompt = e;
  document.getElementById('install-banner').classList.add('show');
});
async function installPWA() {
  if (!deferredPrompt) return;
  deferredPrompt.prompt();
  await deferredPrompt.userChoice;
  deferredPrompt = null;
  document.getElementById('install-banner').classList.remove('show');
}
window.addEventListener('appinstalled', () => {
  document.getElementById('install-banner').classList.remove('show');
});

// ── Service Worker ────────────────────────────────────────────
async function registerSW() {
  if (!('serviceWorker' in navigator)) return;
  try {
    const reg = await navigator.serviceWorker.register('/smartnotifyer/app/sw.js', {
      scope: '/smartnotifyer/'
    });
    navigator.serviceWorker.addEventListener('message', e => {
      if (e.data?.type === 'ALARM') handleData(e.data.data);
    });
    // Send besked til SW om at starte baggrunds-poll
    const sw = reg.active || reg.installing || reg.waiting;
    if (sw) sw.postMessage('START_POLL');
  } catch(e) { console.warn('SW:', e); }
}

// ── Init ──────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  registerSW();
  checkNotifPermission();
  poll();
});

// ── Notifikationer ────────────────────────────────────────────
function checkNotifPermission() {
  if (!('Notification' in window)) return;
  if (Notification.permission === 'default') {
    document.getElementById('notif-banner').classList.add('show');
  }
}
async function requestNotif() {
  const p = await Notification.requestPermission();
  document.getElementById('notif-banner').classList.remove('show');
  if (p !== 'granted') {
    document.getElementById('notif-banner').innerHTML =
      '<span>Notifikationer er blokeret — tillad dem i browserindstillinger.</span>';
    document.getElementById('notif-banner').classList.add('show');
  }
}

// ── Alarm lyd ─────────────────────────────────────────────────
function playAlarm() {
  try {
    if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    const pattern = [880,0,880,0,660,880,660,880];
    let t = audioCtx.currentTime + 0.05;
    pattern.forEach(freq => {
      if (!freq) { t += 0.15; return; }
      const osc = audioCtx.createOscillator();
      const gain = audioCtx.createGain();
      osc.connect(gain); gain.connect(audioCtx.destination);
      osc.type = 'square'; osc.frequency.value = freq;
      gain.gain.setValueAtTime(0.25, t);
      gain.gain.exponentialRampToValueAtTime(0.001, t+0.25);
      osc.start(t); osc.stop(t+0.25); t += 0.3;
    });
  } catch(e) {}
}

// ── Poll ──────────────────────────────────────────────────────
async function poll() {
  try {
    const r = await fetch(API+'?action=alarm_monitor', {credentials:'include'});
    if (r.redirected || r.status===302) { window.location.href='/smartnotifyer/login.php'; return; }
    handleData(await r.json());
  } catch(e) {
    setStatus('offline');
    document.getElementById('info-status').textContent = 'Fejl: '+e.message;
  }
  startCountdown();
}

function startCountdown() {
  clearInterval(countdownTimer);
  countdown = POLL_SEC;
  document.getElementById('info-naeste').textContent = countdown+' sek';
  countdownTimer = setInterval(() => {
    countdown--;
    document.getElementById('info-naeste').textContent = Math.max(0,countdown)+' sek';
    if (countdown <= 0) { clearInterval(countdownTimer); poll(); }
  }, 1000);
}

// ── Data ──────────────────────────────────────────────────────
function handleData(data) {
  document.getElementById('info-telefon').textContent = data.telefon || '—';
  document.getElementById('info-sidst').textContent   = fmtTid(new Date());
  if (data.alarm) {
    const id = parseInt(data.id)||0;
    if (id>0 && id===lastAlarmId) { setStatus('alarm-active'); return; }
    lastAlarmId=id; currentAlarm=data;
    addLog(data); setStatus('alarm'); showOverlay(data); playAlarm();
  } else {
    lastAlarmId=-1; currentAlarm=null;
    setStatus('ok'); hideOverlay();
  }
}

// ── UI ────────────────────────────────────────────────────────
function setStatus(state) {
  const pill=document.getElementById('status-pill');
  const dot=document.getElementById('status-dot');
  const txt=document.getElementById('status-text');
  const icon=document.getElementById('status-icon');
  const hl=document.getElementById('status-headline');
  const sub=document.getElementById('status-sub');
  const info=document.getElementById('info-status');
  dot.className='dot'; pill.className='status-pill'; icon.className='status-icon';
  if (state==='ok') {
    pill.classList.add('online'); dot.classList.add('pulse'); txt.textContent='Online';
    icon.classList.add('ok'); icon.textContent='✓';
    hl.textContent='Ingen alarm'; sub.textContent='Systemet overvåges aktivt.'; info.textContent='Overvåger';
  } else if (state==='alarm'||state==='alarm-active') {
    pill.classList.add('alarm'); dot.classList.add('pulse'); txt.textContent='ALARM';
    icon.classList.add('alarm'); icon.textContent='⚠';
    hl.textContent='ALARM AKTIV';
    sub.textContent=currentAlarm?currentAlarm.kilde+': '+currentAlarm.besked:'';
    info.textContent='ALARM AKTIV';
  } else {
    pill.classList.add('offline'); txt.textContent='Offline';
    icon.classList.add('offline'); icon.textContent='!';
    hl.textContent='Forbindelsesfejl'; sub.textContent='Tjek netværk og login.'; info.textContent='Fejl';
  }
}

function showOverlay(data) {
  document.getElementById('ov-kilde').textContent  = data.kilde||'Alarm';
  document.getElementById('ov-besked').textContent = data.besked||'';
  document.getElementById('ov-tid').textContent    = 'Kl. '+fmtTid(new Date());
  document.getElementById('alarm-overlay').classList.add('show');
}
function hideOverlay() { document.getElementById('alarm-overlay').classList.remove('show'); }

async function kvitterAlarm() {
  if (currentAlarm?.id) {
    try {
      await fetch(API+'?action=kvitter', {
        method:'POST', credentials:'include',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify({id:currentAlarm.id})
      });
    } catch(e) {}
  }
  hideOverlay(); currentAlarm=null; lastAlarmId=-1; setStatus('ok');
}

function addLog(data) {
  alarmLog.unshift({kilde:data.kilde||'Ukendt',besked:data.besked||'',tid:new Date()});
  if (alarmLog.length>20) alarmLog.pop();
  renderLog();
}
function renderLog() {
  const el=document.getElementById('alarm-log');
  if (!alarmLog.length) { el.innerHTML='<div class="empty">Ingen alarmer</div>'; return; }
  el.innerHTML=alarmLog.map(a=>`
    <div class="log-item">
      <div><div class="log-kilde">${esc(a.kilde)}</div><div class="log-besked">${esc(a.besked)}</div></div>
      <div class="log-tid">${fmtTid(a.tid)}</div>
    </div>`).join('');
}

function fmtTid(d){return d.toLocaleTimeString('da-DK',{hour:'2-digit',minute:'2-digit',second:'2-digit'})}
function esc(s){return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}
</script>
</body>
</html>
