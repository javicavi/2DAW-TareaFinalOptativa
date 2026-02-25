<?php

class Usuario {
    private $id;
    private $dni;
    private $nombre;
    private $apellidos;
    private $email;
    private $password;
    private $verificado;
    private $token;
    private $rol;

    public function __construct($email, $password, $dni, $nombre, $apellidos) {
        $this->id = 0;
        $this->email = $email;
        $this->password = $password;
        $this->dni = $dni;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->verificado = false;
        $this->token = "";
        $this->rol = 1;
    }

    public function __get( $name) {
        return $this->$name;
    }
    public function __set( $name, $value) {
        $this->$name = $value;
    }
}

?>