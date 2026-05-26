<?php
session_start();

require_once '../database/Conexion.php';

$conexion = new Conexion();
$tiempo = time();
$MiConexion = $conexion->getConnection();
$conexion->sql = "SELECT * FROM usuarios WHERE id_usuario=? and token_password=? and expired_session>?";

try {
  $conexion->pps = $MiConexion->prepare($conexion->sql);
  $conexion->pps->bindParam(1, $_GET['id']);
  $conexion->pps->bindParam(2, $_GET['token']);
  $conexion->pps->bindParam(3, $tiempo);
  $conexion->pps->execute();
  $data = $conexion->pps->fetchAll(PDO::FETCH_OBJ);
} catch (\Throwable $th) {
  echo $th->getMessage();
} finally {
  $conexion->closeDataBase();
}

if (count($data) > 0):
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cambiar contraseña</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #0a0a0f; --card: #111118; --border: rgba(255,255,255,0.08);
      --accent: #34d399; --accent2: #6ee7b7; --text: #f0effe; --muted: #6b6880;
      --input-bg: rgba(255,255,255,0.04);
    }
    body { font-family: 'Sora', sans-serif; background: var(--bg); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    body::before { content: ''; position: fixed; inset: 0; background: radial-gradient(ellipse 60% 50% at 30% 30%, rgba(52,211,153,0.08) 0%, transparent 60%); pointer-events: none; }
    .wrapper { width: 100%; max-width: 400px; padding: 20px; position: relative; z-index: 1; animation: fadeUp 0.5s ease both; }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .brand { text-align: center; margin-bottom: 28px; }
    .brand-icon { width: 52px; height: 52px; background: linear-gradient(135deg, #34d399, #6ee7b7); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 12px; box-shadow: 0 8px 32px rgba(52,211,153,0.3); }
    .brand h1 { color: var(--text); font-size: 20px; font-weight: 600; }
    .brand p { color: var(--muted); font-size: 13px; margin-top: 4px; }
    .card { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 32px; box-shadow: 0 24px 60px rgba(0,0,0,0.5); }
    .form-group { margin-bottom: 20px; }
    label { display: block; color: rgba(240,238,254,0.65); font-size: 12px; font-weight: 500; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 8px; }
    input[type="password"] { width: 100%; background: var(--input-bg); border: 1px solid var(--border); border-radius: 10px; padding: 12px 16px; color: var(--text); font-family: 'Sora', sans-serif; font-size: 14px; outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
    input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(52,211,153,0.15); }
    input::placeholder { color: var(--muted); }
    .btn-primary { width: 100%; background: linear-gradient(135deg, #34d399, #10b981); color: #032718; border: none; border-radius: 10px; padding: 13px; font-family: 'Sora', sans-serif; font-size: 14px; font-weight: 700; cursor: pointer; transition: opacity 0.2s, transform 0.15s; box-shadow: 0 4px 20px rgba(52,211,153,0.3); margin-top: 6px; }
    .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }
    .alert { border-radius: 8px; padding: 11px 14px; font-size: 13px; margin-bottom: 18px; }
    .alert-danger { background: rgba(248,113,113,0.1); border: 1px solid rgba(248,113,113,0.25); color: #fca5a5; }
    .user-badge { background: rgba(52,211,153,0.08); border: 1px solid rgba(52,211,153,0.2); border-radius: 10px; padding: 14px 16px; margin-bottom: 22px; display: flex; align-items: center; gap: 10px; }
    .user-badge span { color: #6ee7b7; font-size: 13px; }
    .user-badge strong { color: var(--text); }
    footer { text-align: center; margin-top: 24px; color: var(--muted); font-size: 12px; }
  </style>
</head>
<body>
<div class="wrapper">
  <div class="brand">
    <div class="brand-icon">🛡️</div>
    <h1>Nueva contraseña</h1>
    <p>Elige una contraseña segura</p>
  </div>

  <div class="card">
    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger">⚠️ <?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="user-badge">
      <span>👤 Usuario: <strong><?php echo htmlspecialchars($data[0]->name); ?></strong></span>
    </div>

    <form action="../app/logicamail.php" method="post">
      <div class="form-group">
        <label for="password">Nueva contraseña</label>
        <input type="password" name="password" id="password" placeholder="Mínimo 8 caracteres" required>
      </div>
      <div class="form-group">
        <label for="new_password">Confirmar contraseña</label>
        <input type="password" name="new_password" id="new_password" placeholder="Repite la contraseña" required>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($_GET['id']); ?>">
      </div>
      <button class="btn-primary" name="save">Guardar nueva contraseña</button>
    </form>
  </div>

  <footer>&copy; 2026 · kadoshbar1230@gmail.com</footer>
</div>
</body>
</html>
<?php else:
  header("Location: login.php");
endif; ?>
