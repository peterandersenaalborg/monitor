<?php
require_once __DIR__ . '/config.php';

// Allerede logget ind — send direkte til monitor
if (getSessionUser()) {
  header('Location: ' . BASE_URL . '/smartnotifyer/alarm_monitor.php');
  exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $db    = getDB();
  $phone = normalizePhone(trim($_POST['phone'] ?? ''));
  $pass  = $_POST['password'] ?? '';

  if (!$phone) {
    $error = 'Indtast et gyldigt telefonnummer';
  } elseif (strlen($pass) < 6) {
    $error = 'Kodeordet skal være mindst 6 tegn';
  } else {
    $stmt = $db->prepare('SELECT id, password_hash, is_active FROM sn_users WHERE phone = ? LIMIT 1');
    $stmt->execute([$phone]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($pass, $user['password_hash'])) {
      $error = 'Forkert telefonnummer eller kodeord';
    } elseif (!$user['is_active']) {
      $error = 'Denne konto er deaktiveret — kontakt administrator';
    } else {
      createSession((int) $user['id']);
      $db->prepare('UPDATE sn_users SET last_login = NOW() WHERE id = ?')->execute([$user['id']]);
      // Send direkte til monitor — ikke dashboard
      header('Location: ' . BASE_URL . '/smartnotifyer/alarm_monitor.php');
      exit;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="da">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta name="theme-color" content="#1a56db">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="SN Monitor">
<title>SmartNotifyer — Alarm Monitor</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --blue:#1a56db;--blue-dk:#1341b0;--red:#dc2626;
  --ink:#0d1117;--ink2:#3d4450;--muted:#8a919e;
  --border:#e8eaed;--bg:#f7f8fa;--white:#fff;
  --serif:'DM Serif Display',Georgia,serif;
  --sans:'DM Sans',sans-serif;
}
html,body{min-height:100vh;font-family:var(--sans);color:var(--ink);-webkit-font-smoothing:antialiased}
body{
  background: var(--bg);
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  padding:24px 16px;
}

/* ── Logo øverst ── */
.brand{text-align:center;margin-bottom:32px}
.brand-logo{font-family:var(--serif);font-size:28px;color:var(--ink)}
.brand-logo em{color:var(--blue);font-style:normal}
.brand-sub{font-size:13px;color:var(--muted);margin-top:4px;letter-spacing:.3px}

/* ── Alarm ikon ── */
.alarm-icon{
  width:64px;height:64px;border-radius:50%;
  background:var(--blue);
  display:flex;align-items:center;justify-content:center;
  margin:0 auto 24px;
  box-shadow:0 0 0 12px rgba(26,86,219,0.08);
}
.alarm-icon svg{width:30px;height:30px;fill:none;stroke:#fff;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

/* ── Kort ── */
.card{
  background:var(--white);
  border:1px solid var(--border);
  border-radius:16px;
  padding:36px 32px;
  width:100%;max-width:380px;
  box-shadow:0 4px 24px rgba(0,0,0,.06);
}
@media(max-width:420px){.card{padding:28px 20px}}

.card-title{font-family:var(--serif);font-size:22px;text-align:center;margin-bottom:6px;color:var(--ink)}
.card-sub{font-size:13px;color:var(--muted);text-align:center;margin-bottom:28px}

/* ── Fejl ── */
.alert{
  background:#fef2f2;border:1px solid #fecaca;color:var(--red);
  border-radius:9px;padding:11px 14px;font-size:13px;margin-bottom:20px;
  display:flex;align-items:center;gap:8px;
}

/* ── Felter ── */
.field{margin-bottom:16px}
.field label{display:block;font-size:12px;font-weight:600;color:var(--ink2);margin-bottom:6px;letter-spacing:.2px}
.field input{
  width:100%;padding:12px 14px;
  border:1.5px solid var(--border);border-radius:10px;
  font-size:15px;color:var(--ink);background:var(--white);
  outline:none;transition:border-color .15s;font-family:var(--sans);
}
.field input:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(26,86,219,0.08)}
.field input::placeholder{color:var(--muted)}

/* ── Knap ── */
.btn-submit{
  width:100%;padding:13px;
  background:var(--blue);color:#fff;
  border:none;border-radius:10px;
  font-size:15px;font-weight:600;
  cursor:pointer;transition:background .15s;
  margin-top:8px;font-family:var(--sans);
  display:flex;align-items:center;justify-content:center;gap:8px;
}
.btn-submit:hover{background:var(--blue-dk)}
.btn-submit:active{transform:scale(.99)}

/* ── Footer ── */
.footer{margin-top:28px;text-align:center;font-size:12px;color:var(--muted)}
.footer a{color:var(--blue);text-decoration:none;font-weight:500}
.footer a:hover{text-decoration:underline}

/* ── Puls animation på ikon ── */
@keyframes ring{
  0%{box-shadow:0 0 0 0 rgba(26,86,219,0.25)}
  70%{box-shadow:0 0 0 16px rgba(26,86,219,0)}
  100%{box-shadow:0 0 0 0 rgba(26,86,219,0)}
}
.alarm-icon{animation:ring 2.5s ease infinite}
</style>
</head>
<body>

<div class="brand">
  <div class="brand-logo">Smart<em>Notifyer</em></div>
  <div class="brand-sub">Alarm Monitor</div>
</div>

<div class="card">

  <div class="alarm-icon">
    <svg viewBox="0 0 24 24">
      <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
      <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
    </svg>
  </div>

  <div class="card-title">Log ind</div>
  <div class="card-sub">Indtast dine oplysninger for at overvåge alarmer</div>

  <?php if ($error): ?>
    <div class="alert">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <form method="POST" autocomplete="on">
    <div class="field">
      <label>Telefonnummer</label>
      <input type="tel" name="phone" placeholder="12345678 eller +4512345678"
             required autofocus autocomplete="tel"
             value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Kodeord</label>
      <input type="password" name="password" placeholder="Dit kodeord"
             required autocomplete="current-password">
    </div>
    <button type="submit" class="btn-submit">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
      Log ind
    </button>
  </form>

</div>

<div class="footer">
  Har du et dashboard? <a href="/smartnotifyer/login.php">Log ind her</a>
</div>

</body>
</html>
