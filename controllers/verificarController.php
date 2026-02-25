<?php

require_once './config/config.php';
require_once './models/Conectar.php';
require_once './models/Usuario.php';
require_once './models/UsuarioDAO.php';
require_once './controllers/registroController.php';

$dao = new UsuarioDAO(Conectar::getConexion(DB_NAME));

// El usuario accede desde la URL envíada por email para verificar su cuenta
if (isset($_GET['email'], $_GET['token'])) {
    $usuario = $dao->getUsuario($_GET['email']);

    // Si el usuario no existe en la base de datos
    if (!$usuario) {
        $_SESSION['error'] = "El email introducido no existe.";
    }
    // Si la cuenta del usuario ya está verificada
    elseif ($usuario->verificado == 1) {
        $_SESSION['info'] = "Su cuenta ya había sido verificada anteriormente.";
    }
    // Si el token almacenado en la cuenta del usuario y el que llega por GET son iguales
    elseif ($usuario->token === $_GET['token']) {
        // Si se puede verificar la cuenta del usuario
        if ($dao->verificarCuenta($usuario)) {
            $_SESSION['success'] = "Su cuenta ha sido verificada correctamente.";
            $usuario->verificado = 1;
        }
        // Si no se pudo verificar la cuenta del usuario
        else {
            $_SESSION['error'] = "No se pudo verificar su cuenta.";
        }
    }
    // Si el token de la cuenta del usuario es incorrecto
    else {
        $_SESSION['error'] = "Token inválido, contacte con el administrador.";
    }
    header('Location: index.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}

// El usuario accede desde el formulario de para reenviar el token de verificación
if (isset($_POST['reenviar_token'])) {
    $email = $_POST['email'];

    $usuario = $dao->getUsuario($email);

    // Si el email proporcionado no existe en la base de datos
    if (!$usuario) {
        $_SESSION['error'] = "No existe ningún usuario con el email introducido.";
        return;
    }

    // Si la cuenta del usuario ya está verificada
    if ($usuario->verificado == 1) {
        $_SESSION['error'] = "La cuenta introducida ya se ha verificado anteriormente.";
        return;
    }

    // Recuperar el token asignado a la cuenta del usuario
    $token = $dao->obtenerToken($email);

    // Finalizar el proceso si la cuenta del usuario no tiene un token de verificación asignado
    if (!$token) {
        $_SESSION['error'] = "No se pudo completar el proceso, contacte con el administrador.";
        return;
    }

    // Construir el correo para enviar al usuario
    $asunto = "Reenvío de verificación de correo";
    $mensaje = '
        <html><head></head><body>
        <p>Pulse en el siguiente enlace para verificar su cuenta:</p>
        <p>
            <a href="' . BASE_URL . 'index.php?email=' . $email . '&token=' . $token . '">Verificar cuenta</a>
        </p>
        </body></html>
    ';

    // Enviar el correo de verificación al usuario
    if (enviarCorreo($email, $asunto, $mensaje)) {
        $_SESSION['success'] = "El email se ha reenviado correctamente. Revise su bandeja de entrada.";
    } else {
        $_SESSION['error'] = "Error al enviar el correo, intentelo de nuevo más tarde.";
    }

    return;
}