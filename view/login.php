<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg: #0a0a0f;
      --card: #111118;
      --border: rgba(255,255,255,0.08);
      --accent: #7c6af7;
      --accent2: #a78bfa;
      --text: #f0effe;
      --muted: #6b6880;
      --input-bg: rgba(255,255,255,0.04);
      --success: #34d399;
      --danger: #f87171;
    }

    body {
      font-family: 'Sora', sans-serif;
      background: var(--bg);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    /* Fondo animado */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background:
        radial-gradient(ellipse 60% 50% at 20% 20%, rgba(124,106,247,0.12) 0%, transparent 60%),
        radial-gradient(ellipse 50% 60% at 80% 80%, rgba(167,139,250,0.08) 0%, transparent 60%);
      pointer-events: none;
    }

    .noise {
      position: fixed;
      inset: 0;
      opacity: 0.03;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
      pointer-events: none;
    }

    .wrapper {
      width: 100%;
      max-width: 420px;
      padding: 20px;
      position: relative;
      z-index: 1;
      animation: fadeUp 0.5s ease both;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .brand {
      text-align: center;
      margin-bottom: 32px;
    }

    .brand-icon {
      width: 52px;
      height: 52px;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      margin: 0 auto 14px;
      box-shadow: 0 8px 32px rgba(124,106,247,0.35);
    }

    .brand h1 {
      color: var(--text);
      font-size: 20px;
      font-weight: 600;
      letter-spacing: -0.3px;
    }

    .brand p {
      color: var(--muted);
      font-size: 13px;
      margin-top: 4px;
    }

    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 32px;
      box-shadow: 0 24px 60px rgba(0,0,0,0.5);
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      display: block;
      color: rgba(240,238,254,0.65);
      font-size: 12px;
      font-weight: 500;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      margin-bottom: 8px;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 12px 16px;
      color: var(--text);
      font-family: 'Sora', sans-serif;
      font-size: 14px;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(124,106,247,0.15);
    }

    input::placeholder { color: var(--muted); }

    .btn-primary {
      width: 100%;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      color: #fff;
      border: none;
      border-radius: 10px;
      padding: 13px;
      font-family: 'Sora', sans-serif;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
      box-shadow: 0 4px 20px rgba(124,106,247,0.3);
      margin-top: 8px;
    }

    .btn-primary:hover {
      opacity: 0.92;
      transform: translateY(-1px);
      box-shadow: 0 8px 28px rgba(124,106,247,0.4);
    }

    .btn-primary:active { transform: translateY(0); }

    .links {
      display: flex;
      justify-content: space-between;
      margin-top: 20px;
    }

    .links a {
      color: var(--accent2);
      font-size: 13px;
      text-decoration: none;
      transition: color 0.2s;
    }

    .links a:hover { color: #fff; }

    .alert {
      border-radius: 8px;
      padding: 11px 14px;
      font-size: 13px;
      margin-bottom: 18px;
    }

    .alert-danger {
      background: rgba(248,113,113,0.1);
      border: 1px solid rgba(248,113,113,0.25);
      color: #fca5a5;
    }

    .alert-info {
      background: rgba(124,106,247,0.1);
      border: 1px solid rgba(124,106,247,0.25);
      color: #c4b5fd;
    }

    .alert-success {
      background: rgba(52,211,153,0.1);
      border: 1px solid rgba(52,211,153,0.25);
      color: #6ee7b7;
    }

    footer {
      text-align: center;
      margin-top: 24px;
      color: var(--muted);
      font-size: 12px;
    }
  </style>
</head>
<body>
<div class="noise"></div>
<div class="wrapper">
  <div class="brand">
    <div class="brand-icon">🔐</div>
    <h1>Bienvenido</h1>
    <p>Ingresa tus credenciales para continuar</p>
  </div>

  <div class="card">
    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger">⚠️ <?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['message'])): ?>
      <div class="alert <?php echo $_GET['message'] === 'success_password' ? 'alert-success' : 'alert-info'; ?>">
        <?php
          switch ($_GET['message']) {
            case 'ok': echo '📧 Revisa tu correo electrónico'; break;
            case 'success_password': echo '✅ Contraseña actualizada. Ya puedes iniciar sesión'; break;
            default: echo '⚠️ Algo salió mal, intenta de nuevo'; break;
          }
        ?>
      </div>
    <?php endif; ?>

    <form action="../app/logica.php" method="post">
      <div class="form-group">
        <label for="name">Usuario o correo</label>
        <input type="text" name="name" id="name" placeholder="tu@correo.com" autocomplete="username">
      </div>
      <div class="form-group">
        <label for="password">Contraseña</label>
        <input type="password" name="password" id="password" placeholder="••••••••" autocomplete="current-password">
      </div>
      <button class="btn-primary" name="login">Iniciar sesión</button>
    </form>

    <div class="links">
      <a href="reset_password.php">¿Olvidaste tu contraseña?</a>
      <a href="registro.php">Crear cuenta</a>
    </div>
  </div>

  <footer>&copy; 2026 · kadoshbar1230@gmail.com</footer>
</div>
</body>
</html>
