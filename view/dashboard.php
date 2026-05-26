<?php
session_start();
// Proteger la ruta
// if (!isset($_SESSION['usuario'])) {
//   header("Location: login.php");
//   exit;
// }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #0a0a0f; --card: #111118; --border: rgba(255,255,255,0.08);
      --accent: #7c6af7; --accent2: #a78bfa; --text: #f0effe; --muted: #6b6880;
    }
    body { font-family: 'Sora', sans-serif; background: var(--bg); min-height: 100vh; color: var(--text); }
    body::before { content: ''; position: fixed; inset: 0; background: radial-gradient(ellipse 60% 50% at 10% 10%, rgba(124,106,247,0.1) 0%, transparent 60%); pointer-events: none; }

    nav {
      background: rgba(17,17,24,0.9);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border);
      padding: 0 32px;
      height: 64px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .nav-brand { display: flex; align-items: center; gap: 10px; }
    .nav-icon { width: 32px; height: 32px; background: linear-gradient(135deg, var(--accent), var(--accent2)); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; }
    .nav-brand span { font-weight: 600; font-size: 15px; color: var(--text); }

    .nav-logout a {
      color: var(--muted);
      text-decoration: none;
      font-size: 13px;
      padding: 8px 14px;
      border: 1px solid var(--border);
      border-radius: 8px;
      transition: all 0.2s;
    }
    .nav-logout a:hover { color: var(--text); border-color: rgba(255,255,255,0.2); }

    .main { max-width: 900px; margin: 0 auto; padding: 48px 24px; }

    .welcome { margin-bottom: 40px; }
    .welcome h1 { font-size: 28px; font-weight: 700; letter-spacing: -0.5px; }
    .welcome h1 span { background: linear-gradient(135deg, var(--accent), var(--accent2)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .welcome p { color: var(--muted); font-size: 14px; margin-top: 8px; }

    .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 32px; }

    .stat-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 24px;
      transition: border-color 0.2s;
    }
    .stat-card:hover { border-color: rgba(124,106,247,0.3); }
    .stat-icon { font-size: 24px; margin-bottom: 12px; }
    .stat-value { font-size: 28px; font-weight: 700; color: var(--text); }
    .stat-label { color: var(--muted); font-size: 12px; margin-top: 4px; }

    .info-box {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 28px;
    }
    .info-box h2 { font-size: 16px; font-weight: 600; margin-bottom: 16px; color: var(--text); }
    .info-row { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--border); }
    .info-row:last-child { border-bottom: none; }
    .info-row .dot { width: 8px; height: 8px; background: var(--accent); border-radius: 50%; flex-shrink: 0; }
    .info-row span { color: var(--muted); font-size: 13px; }
    .info-row strong { color: var(--text); }
  </style>
</head>
<body>
<nav>
  <div class="nav-brand">
    <div class="nav-icon">🏠</div>
    <span>Panel Principal</span>
  </div>
  <div class="nav-logout">
    <a href="../index.php?logout=1">Cerrar sesión</a>
  </div>
</nav>

<div class="main">
  <div class="welcome">
    <h1>Bienvenido al <span>sistema</span> 👋</h1>
    <p>Has iniciado sesión correctamente. Aquí está tu panel de control.</p>
  </div>

  <div class="cards">
    <div class="stat-card">
      <div class="stat-icon">🔐</div>
      <div class="stat-value">Activa</div>
      <div class="stat-label">Sesión</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">✅</div>
      <div class="stat-value">OK</div>
      <div class="stat-label">Autenticación</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📧</div>
      <div class="stat-value">Gmail</div>
      <div class="stat-label">SMTP configurado</div>
    </div>
  </div>

  <div class="info-box">
    <h2>ℹ️ Información del sistema</h2>
    <div class="info-row"><div class="dot"></div><span>Correo emisor: <strong>kadoshbar1230@gmail.com</strong></span></div>
    <div class="info-row"><div class="dot"></div><span>Base de datos: <strong>reset_password (MySQL)</strong></span></div>
    <div class="info-row"><div class="dot"></div><span>Seguridad: <strong>PDO + password_hash (bcrypt)</strong></span></div>
    <div class="info-row"><div class="dot"></div><span>Tokens: <strong>bin2hex(random_bytes(32))</strong></span></div>
    <div class="info-row"><div class="dot"></div><span>Expiración de token: <strong>1 hora</strong></span></div>
  </div>
</div>
</body>
</html>
