<?php
require_once __DIR__ . '/config.php';
$user = requireLogin();
?><!DOCTYPE html>
<html lang="da">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SmartNotifyer — Dashboard</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --ink:#0d1117;--ink2:#3d4450;--muted:#8a919e;--border:#e8eaed;
  --bg:#f7f8fa;--white:#fff;--blue:#1a56db;--blue-lt:#eff4ff;
  --green:#16a34a;--green-lt:#ecfdf5;--red:#dc2626;--red-lt:#fef2f2;
  --amber:#b45309;--amber-lt:#fffbeb;
  --serif:'DM Serif Display',Georgia,serif;--sans:'DM Sans',sans-serif;
  --shadow:0 1px 4px rgba(0,0,0,0.06);
}
html{height:100%}
body{font-family:var(--sans);color:var(--ink);background:var(--bg);font-size:14px;line-height:1.5;-webkit-font-smoothing:antialiased;min-height:100vh}
.layout{display:grid;grid-template-columns:220px 1fr;min-height:100vh}
@media(max-width:900px){.layout{grid-template-columns:1fr}}
.sidebar{background:var(--white);border-right:1px solid var(--border);display:flex;flex-direction:column;position:sticky;top:0;height:100vh;overflow-y:auto}
@media(max-width:900px){.sidebar{display:none}}
.sb-logo{padding:20px 20px 16px;border-bottom:1px solid var(--border)}
.sb-logo a{font-family:var(--serif);font-size:18px;color:var(--ink);text-decoration:none}
.sb-logo a em{color:var(--blue);font-style:normal}
.sb-badge{display:inline-block;font-size:10px;font-weight:700;padding:2px 8px;border-radius:10px;margin-top:4px;background:var(--blue-lt);color:var(--blue)}
.sb-nav{padding:12px 10px;flex:1}
.sb-section{font-size:10px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.7px;padding:12px 10px 6px}
.sb-link{display:flex;align-items:center;gap:9px;padding:8px 10px;border-radius:8px;font-size:13px;font-weight:500;color:var(--ink2);text-decoration:none;transition:.15s;cursor:pointer;border:none;background:none;width:100%;text-align:left}
.sb-link:hover{background:var(--bg);color:var(--ink)}
.sb-link.active{background:var(--blue-lt);color:var(--blue);font-weight:600}
.sb-link.monitor{color:var(--red);font-weight:600}
.sb-link.monitor:hover{background:var(--red-lt)}
.sb-icon{font-size:15px;width:20px;text-align:center;flex-shrink:0}
.sb-bottom{padding:16px;border-top:1px solid var(--border)}
.sb-user{font-size:13px;font-weight:600;color:var(--ink);margin-bottom:2px}
.sb-phone{font-size:11px;color:var(--muted)}
.sb-logout{display:block;margin-top:10px;font-size:12px;color:var(--muted);text-decoration:none}
.sb-logout:hover{color:var(--red)}
.topbar{display:none;background:var(--white);border-bottom:1px solid var(--border);padding:0 16px;height:56px;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50}
@media(max-width:900px){.topbar{display:flex}}
.top-logo{font-family:var(--serif);font-size:17px;color:var(--ink)}
.top-logo em{color:var(--blue);font-style:normal}
.main{padding:24px;max-width:900px}
@media(max-width:640px){.main{padding:16px}}
.section{display:none}
.section.active{display:block}
.page-title{font-family:var(--serif);font-size:24px;line-height:1.2;margin-bottom:4px}
.page-sub{font-size:13px;color:var(--muted);margin-bottom:24px}
.card{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:20px;box-shadow:var(--shadow);margin-bottom:16px}
.card-title{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.6px;margin-bottom:16px}
.card-hd{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.g2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
@media(max-width:640px){.g2{grid-template-columns:1fr}}
.badge{display:inline-flex;align-items:center;gap:5px;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:700}
.b-on{background:var(--green-lt);color:var(--green)}
.b-off{background:var(--red-lt);color:var(--red)}
.dot{width:6px;height:6px;border-radius:50%;background:currentColor}
.pulse{animation:pulse 1.5s infinite}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.3}}
.tog-row{display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)}
.tog-row:last-child{border-bottom:none}
.tog-lbl{font-size:14px;font-weight:500}
.tog-sub{font-size:11px;color:var(--muted);margin-top:2px}
.sw{position:relative;width:38px;height:21px;flex-shrink:0}
.sw input{opacity:0;width:0;height:0}
.sl{position:absolute;inset:0;background:var(--border);border-radius:21px;transition:.2s;cursor:pointer}
.sl::before{content:'';position:absolute;width:15px;height:15px;left:3px;top:3px;background:#fff;border-radius:50%;transition:.2s;box-shadow:0 1px 3px rgba(0,0,0,.2)}
.sw input:checked+.sl{background:var(--blue)}
.sw input:checked+.sl::before{transform:translateX(17px)}
.fi{width:100%;padding:8px 11px;background:var(--white);border:1.5px solid var(--border);border-radius:8px;color:var(--ink);font-size:13px;outline:none;transition:border-color .15s;font-family:var(--sans)}
.fi:focus{border-color:var(--blue)}
.fl{font-size:11px;font-weight:600;color:var(--ink2);display:block;margin-bottom:4px}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px}
@media(max-width:600px){.form-row{grid-template-columns:1fr}}
.btn{display:inline-flex;align-items:center;gap:5px;padding:7px 14px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;border:none;transition:.15s;font-family:var(--sans)}
.btn:hover{opacity:.88}
.btn-blue{background:var(--blue);color:#fff}
.btn-ghost{background:var(--bg);color:var(--ink2);border:1px solid var(--border)}
.btn-red{background:var(--red);color:#fff}
.btn-sm{padding:5px 10px;font-size:12px}
table{width:100%;border-collapse:collapse;font-size:13px}
th{text-align:left;padding:8px 10px;color:var(--muted);font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid var(--border)}
td{padding:10px 10px;border-bottom:1px solid var(--border);vertical-align:middle}
tr:last-child td{border-bottom:none}
tr:hover td{background:var(--bg)}
.tag{display:inline-block;padding:2px 7px;border-radius:5px;font-size:10px;font-weight:700}
.t-buy{background:var(--green-lt);color:var(--green)}
.t-sell{background:var(--red-lt);color:var(--red)}
.t-stop{background:var(--amber-lt);color:var(--amber)}
#offline-banner{background:var(--red-lt);border:1px solid #fecaca;color:var(--red);padding:10px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;display:none}
#toast{position:fixed;bottom:20px;right:20px;background:var(--ink);color:#fff;padding:10px 16px;border-radius:9px;font-size:13px;opacity:0;transition:opacity .25s;pointer-events:none;z-index:999}
#toast.show{opacity:1}
.empty{color:var(--muted);font-size:13px;text-align:center;padding:24px}
.stat-row{display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border)}
.stat-row:last-child{border-bottom:none}
.stat-lbl{font-size:13px;color:var(--ink2)}
.stat-val{font-size:13px;font-weight:600;font-family:monospace}
</style>
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <div class="sb-logo">
      <a href="/smartnotifyer/">Smart<em>Notifyer</em></a><br>
      <span class="sb-badge">Notifyer</span>
    </div>
    <nav class="sb-nav">
      <div class="sb-section">Overblik</div>
      <button class="sb-link active" onclick="showSection('overview')"><span class="sb-icon">📊</span>Dashboard</button>
      <div class="sb-section">Alarmer</div>
      <button class="sb-link" onclick="showSection('log')"><span class="sb-icon">🔔</span>Alarm-log</button>
      <a class="sb-link monitor" href="/smartnotifyer/alarm_monitor.php"><span class="sb-icon">🚨</span>Alarm Monitor</a>
      <div class="sb-section">Konto</div>
      <button class="sb-link" onclick="showSection('settings')"><span class="sb-icon">⚙️</span>Indstillinger</button>
    </nav>
    <div class="sb-bottom">
      <div class="sb-user"><?= htmlspecialchars($user['full_name'] ?? 'Bruger') ?></div>
      <div class="sb-phone"><?= htmlspecialchars($user['phone']) ?></div>
      <a href="/smartnotifyer/logout.php" class="sb-logout">Log ud</a>
    </div>
  </aside>

  <div class="topbar">
    <div class="top-logo">Smart<em>Notifyer</em></div>
    <div style="display:flex;gap:8px;align-items:center">
      <a href="/smartnotifyer/alarm_monitor.php" class="btn btn-red btn-sm">🚨 Monitor</a>
      <span id="mob-badge" class="badge b-off"><span class="dot"></span>Offline</span>
      <a href="/smartnotifyer/logout.php" class="btn btn-ghost btn-sm">Log ud</a>
    </div>
  </div>

  <main class="main">

    <!-- DASHBOARD -->
    <div class="section active" id="sec-overview">
      <div class="page-title">Dashboard</div>
      <div class="page-sub">Velkommen tilbage<?= $user['full_name'] ? ', ' . htmlspecialchars(explode(' ',$user['full_name'])[0]) : '' ?>.</div>

      <div id="offline-banner">⚠ Enheden har ikke pollet i over 60 sek — tjek WiFi og strøm.</div>

      <div class="g2">
        <!-- Enhed -->
        <div class="card">
          <div class="card-title">Hardware-enhed</div>
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
            <span id="dev-badge" class="badge b-off"><span class="dot"></span>Offline</span>
            <span style="font-size:11px;color:var(--muted)" id="dev-seen">—</span>
          </div>
          <div class="stat-row">
            <span class="stat-lbl">MAC-adresse</span>
            <span class="stat-val" id="dev-mac">—</span>
          </div>
          <div class="stat-row">
            <span class="stat-lbl">Poll interval</span>
            <span class="stat-val">15 sek</span>
          </div>
        </div>

        <!-- Notifikationer -->
        <div class="card">
          <div class="card-title">Notifikationer</div>
          <div class="tog-row">
            <div><div class="tog-lbl">📞 Opkald</div><div class="tog-sub">Ring via hardware</div></div>
            <label class="sw"><input type="checkbox" id="tog-call" onchange="saveSetting('call_enabled',this.checked)"><span class="sl"></span></label>
          </div>
          <div class="tog-row">
            <div><div class="tog-lbl">💬 SMS</div><div class="tog-sub">Send via hardware</div></div>
            <label class="sw"><input type="checkbox" id="tog-sms" onchange="saveSetting('sms_enabled',this.checked)"><span class="sl"></span></label>
          </div>
          <div class="tog-row">
            <div><div class="tog-lbl">🔊 Buzzer</div><div class="tog-sub">Bipper på enheden</div></div>
            <label class="sw"><input type="checkbox" id="tog-buzz" onchange="saveSetting('buzz_enabled',this.checked)"><span class="sl"></span></label>
          </div>
        </div>
      </div>

      <!-- Seneste alarmer -->
      <div class="card">
        <div class="card-hd">
          <div class="card-title" style="margin:0">Seneste alarmer</div>
          <button class="btn btn-ghost btn-sm" onclick="showSection('log')">Se alle</button>
        </div>
        <div style="overflow-x:auto">
          <table>
            <thead><tr><th>Tidspunkt</th><th>Kilde</th><th>Besked</th><th>📞</th><th>💬</th></tr></thead>
            <tbody id="log-preview"><tr><td colspan="5" class="empty">Ingen alarmer endnu</td></tr></tbody>
          </table>
        </div>
      </div>

      <!-- Alarm Monitor guide -->
      <div class="card" style="border-left:4px solid var(--blue)">
        <div class="card-hd" style="margin-bottom:12px">
          <div class="card-title" style="margin:0">🚨 Kom i gang med Alarm Monitor</div>
          <a href="/smartnotifyer/alarm_monitor.php" class="btn btn-blue btn-sm">Åbn monitor</a>
        </div>
        <p style="font-size:13px;color:var(--ink2);margin-bottom:16px;line-height:1.6">
          Alarm Monitor er en app du kan installere på din telefon. Den overvåger alarmer i realtid og giver dig besked med lyd og skærmbillede — selv når telefonen er låst. Alle med en SmartNotifyer-konto kan bruge den.
        </p>

        <div style="background:var(--bg);border:1px solid var(--border);border-radius:9px;padding:12px 14px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
          <div>
            <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px">Link til appen</div>
            <div style="font-size:13px;font-family:monospace;color:var(--blue)">dinsafe.dk/smartnotifyer/monitor_login.php</div>
          </div>
          <button class="btn btn-ghost btn-sm" onclick="copyLink()" id="copy-btn">Kopiér link</button>
        </div>

        <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">Sådan installerer du appen</div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div style="background:var(--bg);border:1px solid var(--border);border-radius:10px;padding:14px">
            <div style="font-size:13px;font-weight:700;color:var(--ink);margin-bottom:10px;display:flex;align-items:center;gap:6px">
              <span style="font-size:16px">🤖</span> Android
            </div>
            <ol style="padding-left:16px;font-size:12px;color:var(--ink2);line-height:1.8">
              <li>Åbn linket ovenfor i <strong>Chrome</strong></li>
              <li>Log ind med dit telefonnummer og kodeord</li>
              <li>Chrome viser automatisk en banner: <em>"Tilføj til hjemskærm"</em> — tryk på den</li>
              <li>Tryk <strong>Installér</strong> i dialogen der dukker op</li>
              <li>Appen ligger nu på din hjemskærm som en rigtig app</li>
              <li>Åbn appen og tryk <strong>"Tillad notifikationer"</strong> — så får du lyd-alarm selv når telefonen er låst</li>
            </ol>
          </div>

          <div style="background:var(--bg);border:1px solid var(--border);border-radius:10px;padding:14px">
            <div style="font-size:13px;font-weight:700;color:var(--ink);margin-bottom:10px;display:flex;align-items:center;gap:6px">
              <span style="font-size:16px">🍎</span> iPhone / iPad
            </div>
            <ol style="padding-left:16px;font-size:12px;color:var(--ink2);line-height:1.8">
              <li>Åbn linket ovenfor i <strong>Safari</strong> — virker ikke i Chrome på iPhone</li>
              <li>Log ind med dit telefonnummer og kodeord</li>
              <li>Tryk på <strong>Del-ikonet</strong> nederst (firkant med pil op)</li>
              <li>Scroll ned og tryk <strong>"Føj til hjemmeskærm"</strong></li>
              <li>Tryk <strong>Tilføj</strong> øverst til højre</li>
              <li>Åbn appen fra hjemskærmen og tryk <strong>"Tillad notifikationer"</strong></li>
            </ol>
            <div style="margin-top:10px;padding:8px 10px;background:#fffbeb;border:1px solid #fde68a;border-radius:7px;font-size:11px;color:var(--amber)">
              ⚠ Kræver iOS 16.4 eller nyere for notifikationer.
            </div>
          </div>
        </div>

        <div style="margin-top:14px;padding:10px 14px;background:#eff4ff;border:1px solid #bfdbfe;border-radius:9px;font-size:12px;color:#1e40af;line-height:1.6">
          <strong>💡 Tip:</strong> Appen skal være installeret på hjemskærmen for at modtage alarmer i baggrunden. Tryk "Kvittér alarm" i appen når du har set alarmen — så ved systemet at den er modtaget.
        </div>
      </div>

    </div>

    <!-- ALARM-LOG -->
    <div class="section" id="sec-log">
      <div class="page-title">Alarm-log</div>
      <div class="page-sub">Seneste 50 udløste alarmer</div>
      <div class="card">
        <div style="overflow-x:auto">
          <table>
            <thead><tr><th>Tidspunkt</th><th>Kilde</th><th>Besked</th><th>📞</th><th>💬</th></tr></thead>
            <tbody id="log-body"><tr><td colspan="5" class="empty">Indlæser...</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- INDSTILLINGER -->
    <div class="section" id="sec-settings">
      <div class="page-title">Indstillinger</div>
      <div class="page-sub">Konto og enhedskonfiguration</div>

      <div class="g2">
        <!-- Konto -->
        <div class="card">
          <div class="card-title">Konto</div>
          <div class="stat-row">
            <span class="stat-lbl">Navn</span>
            <span class="stat-val"><?= htmlspecialchars($user['full_name'] ?? '—') ?></span>
          </div>
          <div class="stat-row">
            <span class="stat-lbl">Telefon</span>
            <span class="stat-val"><?= htmlspecialchars($user['phone']) ?></span>
          </div>
          <div class="stat-row">
            <span class="stat-lbl">Abonnement</span>
            <span class="badge" style="background:var(--blue-lt);color:var(--blue)">Notifyer</span>
          </div>
        </div>

        <!-- Enhed -->
        <div class="card">
          <div class="card-title">Hardware-enhed</div>
          <div class="stat-row">
            <span class="stat-lbl">MAC-adresse</span>
            <span class="stat-val" id="set-mac"><?= htmlspecialchars($user['device_mac'] ?? 'Ikke tilknyttet') ?></span>
          </div>
          <?php if(!$user['device_mac']): ?>
          <div style="margin-top:14px">
            <label class="fl">Registrér ny enhed</label>
            <div style="display:flex;gap:8px;margin-top:4px">
              <input class="fi" id="reg-mac" placeholder="AABBCCDDEEFF" maxlength="12">
              <button class="btn btn-blue" onclick="registerDevice()">Gem</button>
            </div>
            <div style="font-size:11px;color:var(--muted);margin-top:6px">MAC vises i Serial Monitor ved opstart</div>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Skift kodeord -->
      <div class="card">
        <div class="card-title">Skift kodeord</div>
        <div class="form-row" style="max-width:500px">
          <div><label class="fl">Nyt kodeord</label><input class="fi" type="password" id="pw-new" placeholder="Mindst 6 tegn"></div>
          <div><label class="fl">Gentag kodeord</label><input class="fi" type="password" id="pw-rep" placeholder="Gentag"></div>
        </div>
        <button class="btn btn-blue" onclick="changePassword()">Gem kodeord</button>
      </div>
    </div>

  </main>
</div>
<div id="toast"></div>

<script>
const API = '/smartnotifyer/api.php';

function showSection(name) {
  document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
  document.querySelectorAll('.sb-link').forEach(l=>l.classList.remove('active'));
  document.getElementById('sec-'+name).classList.add('active');
  document.querySelectorAll('.sb-link').forEach(b=>{if(b.getAttribute('onclick')?.includes("'"+name+"'"))b.classList.add('active');});
  if(name==='log') loadLog();
}

document.addEventListener('DOMContentLoaded',()=>{loadDashboard();setInterval(loadDashboard,15000);});

async function loadDashboard() {
  try {
    const r = await fetch(API+'?action=dashboard');
    const dash = await r.json();
    if(dash.device) renderDevice(dash.device);
    renderSettings(dash.settings);
    renderLogPreview(dash.log);
  } catch(e){console.error(e);}
}

function renderDevice(d) {
  const online = d.online;
  [document.getElementById('dev-badge'),document.getElementById('mob-badge')].forEach(b=>{
    if(!b) return;
    b.className='badge '+(online?'b-on':'b-off');
    b.innerHTML=`<span class="dot ${online?'pulse':''}"></span>${online?'Online':'Offline'}`;
  });
  document.getElementById('offline-banner').style.display=online?'none':'block';
  document.getElementById('dev-mac').textContent=d.mac?d.mac.replace(/(.{2})/g,'$1:').slice(0,-1):'—';
  document.getElementById('dev-seen').textContent=d.last_seen?'Sidst set: '+fmtDT(d.last_seen):'—';
}

function renderSettings(s) {
  document.getElementById('tog-call').checked=s.call_enabled;
  document.getElementById('tog-sms').checked=s.sms_enabled;
  document.getElementById('tog-buzz').checked=s.buzz_enabled;
}

async function saveSetting(key,val){
  const body={};body[key]=val;
  await post('settings',body);
  toast('Gemt');
}

async function loadLog() {
  try {
    const r = await fetch(API+'?action=dashboard');
    const dash = await r.json();
    renderLog(dash.log);
  } catch(e){}
}

function renderLogPreview(log) {
  const el = document.getElementById('log-preview');
  if(!log||!log.length){el.innerHTML='<tr><td colspan="5" class="empty">Ingen alarmer endnu</td></tr>';return;}
  el.innerHTML = log.slice(0,5).map(l=>logRow(l)).join('');
}

function renderLog(log) {
  const el = document.getElementById('log-body');
  if(!log||!log.length){el.innerHTML='<tr><td colspan="5" class="empty">Ingen alarmer endnu</td></tr>';return;}
  el.innerHTML = log.map(l=>logRow(l)).join('');
}

function logRow(l) {
  return `<tr>
    <td style="color:var(--muted);white-space:nowrap">${fmtDT(l.created_at)}</td>
    <td><span style="font-size:12px;background:var(--bg);border:1px solid var(--border);padding:2px 7px;border-radius:5px">${l.coin_symbol||l.kilde||'—'}</span></td>
    <td style="font-size:12px;color:var(--ink2);max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${l.message||l.besked||'—'}</td>
    <td>${l.call_sent?'<span style="color:var(--green)">✓</span>':'<span style="opacity:.3">×</span>'}</td>
    <td>${l.sms_sent?'<span style="color:var(--green)">✓</span>':'<span style="opacity:.3">×</span>'}</td>
  </tr>`;
}

async function registerDevice(){
  const mac=document.getElementById('reg-mac').value.trim().toUpperCase().replace(/[^A-F0-9]/g,'');
  if(mac.length!==12){toast('MAC skal være 12 tegn');return;}
  const r=await post('register',{mac});
  if(r.error){toast(r.error);return;}
  document.getElementById('set-mac').textContent=mac.replace(/(.{2})/g,'$1:').slice(0,-1);
  toast('Enhed registreret');
}

async function changePassword(){
  const pw=document.getElementById('pw-new').value;
  const pw2=document.getElementById('pw-rep').value;
  if(pw.length<6){toast('Mindst 6 tegn');return;}
  if(pw!==pw2){toast('Kodeordene matcher ikke');return;}
  const r=await post('change_password',{password:pw});
  if(r.error){toast(r.error);return;}
  document.getElementById('pw-new').value='';
  document.getElementById('pw-rep').value='';
  toast('Kodeord gemt');
}

async function post(action,body){
  const r=await fetch(API+'?action='+action,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)});
  return r.json();
}

function copyLink(){
  navigator.clipboard.writeText('https://dinsafe.dk/smartnotifyer/monitor_login.php').then(()=>{
    const btn=document.getElementById('copy-btn');
    btn.textContent='Kopieret!';
    setTimeout(()=>btn.textContent='Kopiér link',2000);
  });
}

function fmtDT(ts){return ts?new Date(ts).toLocaleString('da-DK',{day:'2-digit',month:'2-digit',hour:'2-digit',minute:'2-digit'}):'—'}
let toastTimer;
function toast(msg){const el=document.getElementById('toast');el.textContent=msg;el.classList.add('show');clearTimeout(toastTimer);toastTimer=setTimeout(()=>el.classList.remove('show'),2500)}
</script>
</body>
</html>
