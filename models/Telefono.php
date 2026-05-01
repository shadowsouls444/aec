<?php

class Telefono {

    private $id;
    private $numero;
    private $contacto_id;

    public function __construct($id = null, $numero = null, $contacto_id = null) {
        $this->id = $id;
        $this->numero = $numero;
        $this->contacto_id = $contacto_id;
    }

    public function getId(){
        return $this->id;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function getNumero(){
        return $this->numero;
    }

    public function setNumero($numero){
        $this->numero = $numero;
    }

    public function getContacto_id(){
        return $this->contacto_id;
    }

    public function setContacto_id($contacto_id){
        $this->contacto_id = $contacto_id;
    }

}

?>