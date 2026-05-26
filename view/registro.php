<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #0a0a0f; --card: #111118; --border: rgba(255,255,255,0.08);
      --accent: #7c6af7; --accent2: #a78bfa; --text: #f0effe; --muted: #6b6880;
      --input-bg: rgba(255,255,255,0.04);
    }
    body { font-family: 'Sora', sans-serif; background: var(--bg); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    body::before { content: ''; position: fixed; inset: 0; background: radial-gradient(ellipse 60% 50% at 20% 20%, rgba(124,106,247,0.12) 0%, transparent 60%), radial-gradient(ellipse 50% 60% at 80% 80%, rgba(167,139,250,0.08) 0%, transparent 60%); pointer-events: none; }
    .wrapper { width: 100%; max-width: 440px; padding: 20px; position: relative; z-index: 1; animation: fadeUp 0.5s ease both; }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .brand { text-align: center; margin-bottom: 28px; }
    .brand-icon { width: 52px; height: 52px; background: linear-gradient(135deg, var(--accent), var(--accent2)); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 22px; margin: 0 auto 12px; box-shadow: 0 8px 32px rgba(124,106,247,0.35); }
    .brand h1 { color: var(--text); font-size: 20px; font-weight: 600; }
    .brand p { color: var(--muted); font-size: 13px; margin-top: 4px; }
    .card { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 32px; box-shadow: 0 24px 60px rgba(0,0,0,0.5); }
    .form-group { margin-bottom: 18px; }
    label { display: block; color: rgba(240,238,254,0.65); font-size: 12px; font-weight: 500; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 8px; }
    input[type="text"], input[type="email"], input[type="password"], select { width: 100%; background: var(--input-bg); border: 1px solid var(--border); border-radius: 10px; padding: 12px 16px; color: var(--text); font-family: 'Sora', sans-serif; font-size: 14px; outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
    select option { background: #1a1a2e; }
    input:focus, select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(124,106,247,0.15); }
    input::placeholder { color: var(--muted); }
    .btn-primary { width: 100%; background: linear-gradient(135deg, var(--accent), var(--accent2)); color: #fff; border: none; border-radius: 10px; padding: 13px; font-family: 'Sora', sans-serif; font-size: 14px; font-weight: 600; cursor: pointer; transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s; box-shadow: 0 4px 20px rgba(124,106,247,0.3); margin-top: 6px; }
    .btn-primary:hover { opacity: 0.92; transform: translateY(-1px); }
    .links { text-align: center; margin-top: 20px; }
    .links a { color: var(--accent2); font-size: 13px; text-decoration: none; }
    .links a:hover { color: #fff; }
    .alert { border-radius: 8px; padding: 11px 14px; font-size: 13px; margin-bottom: 18px; }
    .alert-success { background: rgba(52,211,153,0.1); border: 1px solid rgba(52,211,153,0.25); color: #6ee7b7; }
    .alert-danger { background: rgba(248,113,113,0.1); border: 1px solid rgba(248,113,113,0.25); color: #fca5a5; }
    footer { text-align: center; margin-top: 24px; color: var(--muted); font-size: 12px; }
  </style>
</head>
<body>
<div class="wrapper">
  <div class="brand">
    <div class="brand-icon">✨</div>
    <h1>Crear cuenta</h1>
    <p>Regístrate para acceder al sistema</p>
  </div>

  <div class="card">
    <?php if (isset($_SESSION['mensaje'])): ?>
      <div class="alert <?php echo strpos($_SESSION['mensaje'], 'Error') !== false ? 'alert-danger' : 'alert-success'; ?>">
        <?php echo strpos($_SESSION['mensaje'], 'Error') !== false ? '⚠️ ' : '✅ '; echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
      </div>
    <?php endif; ?>

    <form action="../app/logica.php" method="post">
      <div class="form-group">
        <label for="name">Nombre de usuario</label>
        <input type="text" name="name" id="name" placeholder="mi_usuario" required>
      </div>
      <div class="form-group">
        <label for="email">Correo electrónico</label>
        <input type="email" name="email" id="email" placeholder="tu@correo.com" required>
      </div>
      <div class="form-group">
        <label for="password">Contraseña</label>
        <input type="password" name="password" id="password" placeholder="Mínimo 8 caracteres" required>
      </div>
      <div class="form-group">
        <label for="rol">Rol</label>
        <select name="rol" id="rol">
          <option value="admin">Administrador</option>
          <option value="usuario" selected>Usuario</option>
        </select>
      </div>
      <button class="btn-primary" name="registro">Crear cuenta</button>
    </form>

    <div class="links">
      <a href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
    </div>
  </div>

  <footer>&copy; 2026 · kadoshbar1230@gmail.com</footer>
</div>
</body>
</html>
