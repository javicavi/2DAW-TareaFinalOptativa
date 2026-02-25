<?php

require_once './config/config.php';

/** Clase Conectar:
 *  - Gestionar conexiones PDO mediante el patrón Singleton
 *  - Mantener una única conexión
 *  - Evitar reconexiones innecesarias
 */
class Conectar {
    private static ?PDO $conexion = null;
    private function __construct(){} // Evitar instanciar la clase desde fuera
    private function __clone(){} // Evitar la clonación de la clase

    /* Devolver una conexión PDO activa
     * - Si ya existe la conexión, se reutiliza
     * - Si no existe, se crea y se almacena
     * - Si ocurre un error al conectar, se lanza excepción
     */
    public static function getConexion($nombreBD) {
        // Si NO existe una conexión almacenada para esa base de datos, se crea
        if (self::$conexion === null) {
            try {
                // Construcción del DSN (Data Source Name)
                $option = DB_DRIVER . ":host=" . DB_HOST . ";dbname=" . $nombreBD;
                // Crear y almacenar la instancia PDO
                self::$conexion = new PDO($option, DB_USER, DB_PASSWORD, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            }
            catch (PDOException $e) {
                // Si falla la conexión, eliminar cualquier rastro almacenado (si no, quedaría guardado como null y nunca se volvería a intentar)
                self::$conexion = null;
                $_SESSION['error'] = 'ERROR: no se pudo conectar a la base de datos → ' . $e->getMessage();
                header('Location: index.php');
                exit;
            }
        }
        // Devolver la conexión ya existente o recién creada
        return self::$conexion;
    }
}