<?php

session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';
require '../config/setting.php';
require '../database/Conexion.php';

if (isset($_POST['send'])):
  if (!empty($_POST['email'])) {
    $Usuario = ConsultaUsuarioPorEmail($_POST['email']);
    if (count($Usuario) > 0) {

      $token_ = bin2hex(random_bytes(32));

      if (updateUser($token_, TIEMPO_VIDA, $Usuario[0]->id_usuario)) {
        EnviarCorreoResetPassword($Usuario[0]->email, $Usuario[0]->name, $Usuario[0]->id_usuario, $token_);
      }

      $_SESSION['response'] = 'Hemos enviado un correo con instrucciones';
      header("location:../view/login.php?message=ok");

    } else {
      $_SESSION['response'] = 'No existe un usuario con ese correo';
      header("location:../view/reset_password.php?message=no_found");
    }
  } else {
    $_SESSION['response'] = 'Ingrese un correo válido';
    header("location:../view/reset_password.php?message=error");
  }
  exit;
endif;


if (isset($_POST['save'])):
  if (!empty($_POST['id'])) {
    $new_password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $id = $_POST['id'];

    $Usuario = ConsultaUsuarioPorId($_POST['id']);
    if (count($Usuario) > 0) {
      updateUserID($new_password, $id);
      header("location:../view/login.php?message=success_password");
    } else {
      $_SESSION['response'] = 'No existe usuario';
      header("location:../view/reset_password.php?message=error");
    }
  } else {
    $_SESSION['response'] = 'Error al procesar la solicitud';
    header("location:../view/reset_password.php?message=error");
  }
  exit;
endif;


function ConsultaUsuarioPorEmail($email)
{
  $conex = new Conexion;
  $conex->sql = "SELECT * FROM usuarios WHERE email=:email";
  try {
    $conex->pps = $conex->getConnection()->prepare($conex->sql);
    $conex->pps->bindParam(":email", $email);
    $conex->pps->execute();
    return $conex->pps->fetchAll(PDO::FETCH_OBJ);
  } catch (\Throwable $th) {
    echo $th->getMessage();
  } finally {
    $conex->closeDataBase();
  }
}

function ConsultaUsuarioPorId($id)
{
  $conex = new Conexion;
  $conex->sql = "SELECT * FROM usuarios WHERE id_usuario=:id";
  try {
    $conex->pps = $conex->getConnection()->prepare($conex->sql);
    $conex->pps->bindParam(":id", $id);
    $conex->pps->execute();
    return $conex->pps->fetchAll(PDO::FETCH_OBJ);
  } catch (\Throwable $th) {
    echo $th->getMessage();
  } finally {
    $conex->closeDataBase();
  }
}

function updateUser($token, $tiempo_vida, $user_id)
{
  $conex = new Conexion();
  $Valor = "1";
  $conex->sql = "UPDATE usuarios set request_password=:request_password, token_password=:token_password, expired_session=:expired_session WHERE id_usuario=:id_usuario";
  try {
    $conex->pps = $conex->getConnection()->prepare($conex->sql);
    $conex->pps->bindParam(":request_password", $Valor);
    $conex->pps->bindParam(":token_password", $token);
    $conex->pps->bindParam(":expired_session", $tiempo_vida);
    $conex->pps->bindParam(":id_usuario", $user_id);
    return $conex->pps->execute();
  } catch (\Throwable $th) {
    echo $th->getMessage();
  }
}

function updateUserID($new_password, $user_id)
{
  $conex = new Conexion();
  $conex->sql = "UPDATE usuarios set password=:password WHERE id_usuario=:id_usuario";
  try {
    $conex->pps = $conex->getConnection()->prepare($conex->sql);
    $conex->pps->bindParam(":password", $new_password);
    $conex->pps->bindParam(":id_usuario", $user_id);
    $conex->pps->execute();
  } catch (\Throwable $th) {
    echo $th->getMessage();
  }
}

function EnviarCorreoResetPassword($Correo, $NombreReceptor, $userid, $token_User)
{
  $mail = new PHPMailer(true);
  try {
    $mail->SMTPDebug = 0;
    $mail->isSMTP();
    $mail->Host       = HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = USERNAME;
    $mail->Password   = PASSWORD;
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom(USERNAME, 'Sistema de Seguridad');
    $mail->addAddress($Correo, $NombreReceptor);

    $link = "http://localhost/recuperarpassword/view/cambiar_password.php?id=" . $userid . "&&token=" . $token_User;

    $mail->isHTML(true);
    $mail->Subject = 'Recuperación de contraseña';
    $mail->Body = '
    <!DOCTYPE html>
    <html>
    <head><meta charset="UTF-8"></head>
    <body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,sans-serif;">
      <div style="max-width:520px;margin:40px auto;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
        <div style="background:linear-gradient(135deg,#1a1a2e 0%,#16213e 50%,#0f3460 100%);padding:40px 32px;text-align:center;">
          <div style="width:60px;height:60px;background:rgba(255,255,255,0.15);border-radius:50%;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;">
            <span style="font-size:28px;">🔐</span>
          </div>
          <h1 style="color:#ffffff;margin:0;font-size:22px;font-weight:700;letter-spacing:0.5px;">Recuperar Contraseña</h1>
        </div>
        <div style="padding:36px 32px;">
          <p style="color:#374151;font-size:15px;margin:0 0 12px;">Hola, <strong>' . htmlspecialchars($NombreReceptor) . '</strong></p>
          <p style="color:#6b7280;font-size:14px;line-height:1.6;margin:0 0 28px;">Recibimos una solicitud para restablecer la contraseña de tu cuenta. Haz clic en el botón para crear una nueva contraseña.</p>
          <div style="text-align:center;margin:0 0 28px;">
            <a href="' . $link . '" style="display:inline-block;background:linear-gradient(135deg,#667eea,#764ba2);color:#ffffff;text-decoration:none;padding:14px 36px;border-radius:8px;font-size:15px;font-weight:600;letter-spacing:0.3px;">Cambiar mi contraseña</a>
          </div>
          <div style="background:#fef3c7;border-left:4px solid #f59e0b;border-radius:4px;padding:12px 16px;margin:0 0 24px;">
            <p style="color:#92400e;font-size:13px;margin:0;">⚠️ Este enlace expira en <strong>1 hora</strong>. Si no solicitaste este cambio, ignora este mensaje.</p>
          </div>
          <p style="color:#9ca3af;font-size:12px;margin:0;">Si el botón no funciona, copia y pega este enlace:<br><span style="color:#6366f1;word-break:break-all;">' . $link . '</span></p>
        </div>
        <div style="background:#f9fafb;padding:20px 32px;text-align:center;border-top:1px solid #e5e7eb;">
          <p style="color:#9ca3af;font-size:12px;margin:0;">© 2026 Sistema Web · kadoshbar1230@gmail.com</p>
        </div>
      </div>
    </body>
    </html>';

    $mail->send();
  } catch (Exception $e) {
    error_log("Error enviando correo: {$mail->ErrorInfo}");
  }
}
