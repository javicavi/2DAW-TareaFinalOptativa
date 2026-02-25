<?php

require_once 'Conectar.php';
require_once 'Usuario.php';

class UsuarioDAO {
    private $conexion; // Instancia de PDO
    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    /* Comprobar si un email ya existe en la base de datos */
    public function isUsuario($email) {
        try {
            // Consulta SQL para buscar el ID de un usuario con el email dado, limitando a 1 resultado
            $sql = "SELECT id FROM usuarios WHERE email = :email LIMIT 1";
            // Preparar la consulta para evitar inyecciones SQL
            $stmt = $this->conexion->prepare($sql);
            // Asociar el parámetro :email al valor recibido en $email
            $stmt->bindParam(':email', $email);
            // Ejecutar la consulta
            $stmt->execute();
            // Si fetch devuelve una fila (usuario encontrado), retorna true; de lo contrario, false
            return $stmt->fetch() ? true : false;
        } catch (PDOException $e) {
            $_SESSION['error'] = 'ERROR: no se pudo conectar a la base de datos → ' . $e->getMessage();
            header('Location: index.php');
            exit;
        }
    }

    /* Comprobar si un DNI ya existe en la base de datos */
    public function isDni($dni) {
        // Consulta SQL para buscar el ID de un usuario con el DNI dado, limitando a 1 resultado
        $sql = "SELECT id FROM usuarios WHERE dni = :dni LIMIT 1";
        // Preparar la consulta para evitar inyecciones SQL
        $stmt = $this->conexion->prepare($sql);
        // Asociar el parámetro :dni al valor recibido en $dni
        $stmt->bindParam(':dni', $dni);
        // Ejecutar la consulta
        $stmt->execute();
        // Si fetch devuelve una fila (usuario encontrado), retorna true; de lo contrario, false
        return $stmt->fetch() ? true : false;
    }

    /* Insertar un usuario con token (para verificación vía mail) */
    public function insertarUsuario($email, $password, $verificado, $token, $dni, $nombre, $apellidos) {
        $resultado = false;
        try {
            $conexion = $this->conexion;
            $consulta = $conexion->prepare("INSERT INTO usuarios (email, password, verificado, token, dni, nombre, apellidos) VALUES (:email, :password, :verificado, :token, :dni, :nombre, :apellidos)");
            $consulta->bindParam(":email", $email);
            $consulta->bindParam(":password", $password);
            $consulta->bindParam(":verificado", $verificado);
            $consulta->bindParam(":token", $token);
            $consulta->bindParam(":dni", $dni);
            $consulta->bindParam(":nombre", $nombre);
            $consulta->bindParam(":apellidos", $apellidos);

            $consulta->execute();
        }
        catch (PDOException $e) {
            return $resultado;
        }

        // Si se insertó exactamente 1 fila, se considera que fue correcto
        if($consulta->rowCount() == 1) {
            $resultado = true;
        }
        return $resultado;
    }

    /* Obtener el token de un usuario según su email */
    public function obtenerToken($email) {
        $resultado = false;

        try {
            $conexion = $this->conexion;
            $consulta = $conexion->prepare("SELECT token FROM usuarios WHERE email = :email");
            $consulta->bindParam(":email", $email);
            $consulta->execute();

            // Si se encuentra un resultado, retornar el token
            if ($consulta->rowCount() == 1) {
                $fila = $consulta->fetch(PDO::FETCH_ASSOC);
                $resultado = $fila['token'];
            }
        }
        catch (PDOException $e) {
            return $resultado;
        }
        return $resultado ;
    }

    /* Obtener un usuario completo como objeto Usuario */
    public function getUsuario($email) {
        $sql = "SELECT * FROM usuarios WHERE email = ?";

        try {
            $consulta = $this->conexion->prepare($sql);
            $consulta->execute([$email]); // Ejecutar pasando el parámetro directamente
            $fila = $consulta->fetch(PDO::FETCH_OBJ); // Devolver como objeto

            // Si no existe, retornar null
            if (!$fila) return null;

            // Instanciar un objeto Usuario con los datos
            $usuario = new Usuario($fila->email, $fila->password, $fila->dni, $fila->nombre, $fila->apellidos);
            $usuario->id = $fila->id;
            $usuario->verificado = $fila->verificado;
            $usuario->token = $fila->token;
            $usuario->rol = $fila->rol;

            return $usuario;

        } catch (PDOException $e) {
            echo "Error al obtener usuario: " . $e->getMessage();
            return null;
        }
    }

    /* Actualizar el campo verificado a 1 (true) */
    public function verificarCuenta($usuario) {
        try {
            $consulta = $this->conexion->prepare("UPDATE usuarios SET verificado = 1 WHERE id = :id");
            $consulta->bindParam(":id", $usuario->id);
            $consulta->execute();

            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

}