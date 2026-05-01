<?php

require_once __DIR__ . '/../models/Contacto.php';
require_once __DIR__ . '/../models/Telefono.php';
require_once __DIR__ . '/../db/db.php';

class ContactoService {

    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
    }

    public function createContacto(Contacto $contacto){
        $query = "INSERT INTO contactos (nombre, apellido, email) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($query);

        $stmt->execute([
            $contacto->getNombre(),
            $contacto->getApellido(),
            $contacto->getEmail()
        ]);
    }

    public function getContactos() {
        $query = $this->pdo->query("SELECT * FROM contactos");
        $rows = $query->fetchAll(PDO::FETCH_ASSOC);

        $resultado = [];

        foreach ($rows as $row) {

            $contacto = new Contacto(
                $row['id'],
                $row['nombre'],
                $row['apellido'],
                $row['email']
            );

            $queryTelefonos = $this->pdo->prepare("SELECT * FROM telefonos WHERE contacto_id = ?");
            $queryTelefonos->execute([$row['id']]);

            $telefonosData = $queryTelefonos->fetchAll(PDO::FETCH_ASSOC);

            $telefonosArray = [];

            foreach ($telefonosData as $telofono) {

                $objTelefono = new Telefono($telofono['id'], $telofono['numero'], $telofono['contacto_id']);
                
                $contacto->agregarTelefono($objTelefono);

                $telefonosArray[] = [
                    'id'          => $objTelefono->getId(),
                    'numero'      => $objTelefono->getNumero(),
                    'contacto_id' => $objTelefono->getContacto_id()
                ];
            }

            $resultado[] = [
                'id'        => $contacto->getId(),
                'nombre'    => $contacto->getNombre(),
                'apellido'  => $contacto->getApellido(),
                'email'     => $contacto->getEmail(),
                'telefonos' => $telefonosArray
            ];
        }

        return $resultado;
   }

    public function updateContacto($id, Contacto $contacto){

        $stmt = $this->pdo->prepare("UPDATE contactos SET nombre = ?, apellido = ?, email = ? WHERE id = ?");

        $stmt->execute([
            $contacto->getNombre(),
            $contacto->getApellido(),
            $contacto->getEmail(),
            $id,
        ]);

    }

    public function deleteContacto($id){
        return $this->pdo->prepare("DELETE FROM contactos WHERE id = ?")->execute([$id]);
    }

    public function asignarTelefono($id, Telefono $telefono) {

        $query = "INSERT INTO telefonos (numero, contacto_id) VALUES (?, ?)";

        $stmt = $this->pdo->prepare($query);

        $stmt->execute([
            $telefono->getNumero(),
            $id
        ]);
    }

}

?>