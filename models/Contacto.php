<?php

require_once 'Telefono.php';

class Contacto {

    private $id;
    private $nombre;
    private $apellido;
    private $email;
    private $telefonos = [];

    public function __construct($id = null, $nombre = null, $apellido = null, $email = null) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->email = $email;
    }

    public function getId(){
        return $this->id;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function getNombre(){
        return $this->nombre;
    }

    public function setNombre($nombre){
        $this->nombre = $nombre;
    }

    public function getApellido(){
        return $this->apellido;
    }

    public function setApellido($apellido){
        $this->apellido = $apellido;
    }

    public function getEmail(){
        return $this->email;
    }

    public function setEmail($email){
        $this->email = $email;
    }

    public function agregarTelefono(Telefono $telefono) {
        $this->telefonos[] = $telefono;
    }

}

?>