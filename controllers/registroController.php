<?php

require_once './config/config.php';
require_once './models/Conectar.php';
require_once './models/Usuario.php';
require_once './models/UsuarioDAO.php';
require_once '../../../../../xampp/vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// El usuario accede tras enviar el formulario de registro
if (isset($_POST['registro_usuario'])) {
    try {
        $email = $_POST['email'];
        $contrasena = $_POST['contrasena'];
        $contrasena2 = $_POST['contrasena2'];
        $dni = $_POST['dni'];
        $nombre = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];

        // Crear DAO (Data Access Model) con conexión a la base de datos
        $dao = new UsuarioDAO(Conectar::getConexion(DB_NAME));

        // Crear un array para almacenar los errores que se puedan dar al rellenar el formulario de registro
        $errores = [];

        // Comprobar si ya existe el email en la base de datos
        if ($dao->isUsuario($email)) {
            $errores[] = "El email introducido ya se encuentra en uso.";
        }

        // Comprobar si ya existe el DNI en la base de datos
        if ($dao->isDni($dni)) {
            $errores[] = "El DNI introducido ya se encuentra en uso.";
        }

        // Comprobar si las contraseñas coinciden
        if ($contrasena !== $contrasena2) {
            $errores[] = "Las contraseñas no coinciden.";
        }

        // Si hay errores se mostrará la vista de registro y los errores almacenados
        if (!empty($errores)) {
            $_SESSION['error'] = implode("<br>", $errores);
            require 'views/registroView.php';
            exit;
        }

        // Generar el token y cifrar la contraseña
        $token = hash('sha256', rand(1, 15000));
        $hashPass = password_hash($contrasena, PASSWORD_DEFAULT);

        $insertado = $dao->insertarUsuario($email, $hashPass, 0, $token, $dni, $nombre, $apellidos);

        // Si el usuario ha sido insertado, construir el email de verificación
        if ($insertado) {
            $asunto = "Verificación de cuenta";
            $mensaje = '
                <p>Pulse en el siguiente enlace para verificar su cuenta y poder acceder a la web:</p>
                <p>
                    <a href="' . BASE_URL . 'index.php?email=' . $email . '&token=' . $token . '">Verificar cuenta</a>
                </p>
            ';

            // Intentar enviar el email al usuario
            if (enviarCorreo($email, $asunto, $mensaje)) {
                $_SESSION['success'] = "Usuario registrado. Revisa tu correo para confirmar tu cuenta.";
            } else {
                $_SESSION['error'] = "Usuario registrado pero no se pudo enviar el correo.";
            }
            require 'views/loginView.php';
            exit;
        } // Si se ha producido un error en la inserción del usuario en la base de datos
        else {
            $_SESSION['error'] = "Error al registrar usuario.";
            require 'views/registroView.php';
            exit;
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error interno al acceder a la base de datos (registro de usuario)";
        // en desarrollo:
        // $_SESSION['error'] .= "<br>" . $e->getMessage();
        header('Location: index.php');
        exit;
    }
}

// El usuario accede tras enviar el formulario para reenviar el token verificación de cuenta
if (isset($_POST['reenviar_token'])) {
    try {
        $email = $_POST['email'];

        $dao = new UsuarioDAO(Conectar::getConexion(DB_NAME));

        $usuario = $dao->getUsuario($email);

        // Si el correo introducido no existe en la base de datos
        if (!$usuario) {
            $_SESSION['info'] = "No existe ningún usuario asociado al email introducido.";
            header('Location: index.php');
            exit;
        }

        // Si la cuenta ya estaba verificado, no permitir reenviar
        if ($usuario->verificado == 1) {
            $_SESSION['info'] = "La cuenta introducida ya está verificada.";
            header('Location: index.php');
            exit;
        }

        // Recuperar token existente
        $token = $dao->obtenerToken($email);

        // Si por alguna razón la cuenta del usuario no dispone de token de identificación en su cuenta
        if (!$token) {
            $_SESSION['error'] = "El usuario introducido no dispone de token de identificación. Contacte con el administrador.";
            header('Location: index.php');
            exit;
        }

        // Construir correo
        $asunto = "Verificación de cuenta";
        $mensaje = '
            <html><head></head><body>
            <p>Pulse en el siguiente enlace para verificar su cuenta:</p>
            <p>
                <a href="' . BASE_URL . 'index.php?email=' . $email . '&token=' . $token . '">Verificar cuenta</a>
            </p>
            </body></html>
        ';

        // Intentar enviar
        if (enviarCorreo($email, $asunto, $mensaje)) {
            $_SESSION['success'] = "Le hemos enviado el correo de verificación de nuevo. Revise su bandeja de entrada.";
        } else {
            $_SESSION['error'] = "Error al enviar el correo.";
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
            $_SESSION['error'] = "Error interno al acceder a la base de datos (reenviar token de verificación)";
            // en desarrollo:
            // $_SESSION['error'] .= "<br>" . $e->getMessage();
            header('Location: index.php');
            exit;
        }
}

/* Encargada de configurar PHPMailer y enviar el email al usuario */
function enviarCorreo($email, $asunto, $mensaje){
    $mail = new PHPMailer(true);
    try {
        // Configuración básica
        $mail->CharSet = 'UTF-8';
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        // Datos de Gmail
        $mail->Username = 'fjcv2gs@gmail.com';
        $mail->Password = ''; // Introducir la contraseña de aplicación

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Destinatarios
        $mail->setFrom('noreply@gmail.com', 'Mailer');
        $mail->addAddress($email);

        // Contenido
        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body = $mensaje;

        return $mail->send();
    }
    catch (Exception $e) {
        error_log('Error enviando correo: ' . $e->getMessage());
        return false;
    }
}