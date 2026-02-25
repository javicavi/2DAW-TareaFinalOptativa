<?php

require_once './config/config.php';
require_once './models/Conectar.php';
require_once './models/Usuario.php';
require_once './models/UsuarioDAO.php';

// El usuario pulsa en el botón de iniciar sesión
if (isset($_POST['login'])) {
    // Almacenar los datos enviados por el usuario
    $email = $_POST['email'];
    $contrasena = $_POST['contrasena'];

    // Crear el DAO (Data Acess Model) usando la conexión a la base de datos
    $dao = new UsuarioDAO(Conectar::getConexion(DB_NAME));

    // Comprobar si el email existe en la base de datos
    if ($dao->isUsuario($email)) {
        $usuario = $dao->getUsuario($email);

        // Verificar que la contraseña introducida coincide con el hash almacenado en la base de datos
        $validarPass = password_verify($contrasena, $usuario->password);

        // Si la contraseña es correcta
        if ($validarPass) {
            // Si el usuario está registrado, pero aún no ha verificado su cuenta
            if ($usuario->verificado == 0) {
                $_SESSION['error'] = 'Debe verificar su cuenta para poder iniciar sesión.';
            }
            // Si el usuario está registrado y ha verificado su cuenta
            elseif ($usuario->verificado == 1) {
                $_SESSION['email'] = $usuario->email;
                $_SESSION['nombre'] = $usuario->nombre;
                $_SESSION['online'] = true;

                // Gestionar si es usuario o administrador
                if ($usuario->rol == 1){
                    $_SESSION['rol'] = 'user';
                }
                elseif ($usuario->rol == 0) {
                    $_SESSION['rol'] = 'admin';
                }
            }
            header('Location: index.php');
            exit;
        }
        // Si la contraseña introducida es incorrecta
        else {
            // Error genérico para no revelar si el email existe a un usuario malintencionado
            $_SESSION['error'] = 'Email o contraseña incorrectos.';

            require_once './views/loginView.php';
            exit;
        }
    }
    // Si el usuario no existe en la base de datos
    else {
        // No indico si el email no existe por motivos de seguridad (para evitar dar información a usuario malintencionados)
        $_SESSION['error'] = 'Email o contraseña incorrectos.';

        require_once './views/loginView.php';
        exit;
    }
}