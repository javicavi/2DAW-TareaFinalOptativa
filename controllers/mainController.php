<?php

// Comprobar si NO hay una sesión iniciada y, si es así, usar session_start() para abrirla
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Si el usuario cierra la sesión desde la cabecera
if (isset($_POST['cerrar_sesion'])) {
    require_once './controllers/logoutController.php';
    exit;
}

// El usuario inicia sesión correctamente
if (isset($_SESSION['email'], $_SESSION['online'])) {
    // Si es un administrador
    if ($_SESSION['rol'] == 'admin') {
        require_once './views/adminLogeadoView.php';
        exit;
    }
    // Si es un usuario normal
    elseif ($_SESSION['rol'] == 'user') {
        require_once './controllers/userController.php';
        require_once './views/usuarioLogeadoView.php';
        exit;
    }
}

// Si se han envíado datos post GET, se gestionan aquí
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // El usuario accede desde la URL envíada por email para verificar su cuenta
    if (isset($_GET['email'], $_GET['token'])) {
        require_once './controllers/verificarController.php';
        exit;
    }
}

// Si se han envíado datos post POST, se gestionan aquí
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Volver al login
    if (isset($_POST['volver_a_index'])) {
        require_once './views/loginView.php';
        exit;
    }

    // Ir desde el login al formulario de registro de usuario
    if (isset($_POST['login_a_registroView'])) {
        require_once 'controllers/registroController.php';
        require_once 'views/registroView.php';
        exit;
    }

    // Ir desde el login al formulario de reenvío de token para verificar la cuenta
    if (isset($_POST['login_a_reenviarView'])) {
        require_once './views/reenviarView.php';
        exit;
    }

    // Enviar el formulario de registro
    if (isset($_POST['registro_usuario'])) {
        require_once 'controllers/registroController.php';
        exit;
    }

    // Enviar de nuevo el correo para verificar la cuenta del usuario
    if (isset($_POST['reenviar_token'])) {
        require_once './controllers/verificarController.php';
        exit;
    }

    // El usuario pulsa en el botón de iniciar sesión
    if (isset($_POST['login'])) {
        require_once './controllers/loginController.php';
        exit;
    }
}

// Mostrar la vista del login por defecto
require './views/loginView.php';
exit;