<?php

require_once __DIR__ . '/../services/ContactoService.php';
require_once __DIR__ . '/../models/Contacto.php';
require_once __DIR__ . '/../models/Telefono.php';

class ContactoController {

    private $contactoService;

    public function __construct() {
        $this->contactoService = new ContactoService();
    }

    public function create($data) {

        try {

            $contacto = new Contacto(
                null,
                $data['nombre'],
                $data['apellido'],
                $data['email']
            );

            $this->contactoService->createContacto($contacto);
            http_response_code(201);
            echo json_encode([ "Mensaje" => "Se creo exitosamente el contacto" ]);

        } catch (Exception $e){
            http_response_code(500);
            echo json_encode([ "Error" => "Error interno" ]);
        }

    }

    public function getAll() {
        try {

            $contactos = $this->contactoService->getContactos();

            http_response_code(200);
            echo json_encode($contactos);

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([ "Error" => "Error interno" ]);
        }
    }

    public function update($id, $data) {
        try {
            $contacto = new Contacto(
            null,
            $data['nombre'],
            $data['apellido'],
            $data['email']
        );

        $this->contactoService->updateContacto($id, $contacto);

        http_response_code(200);
        echo json_encode(["mensaje" => "Contacto actualizado"]);

        } catch (Exception $e){
            http_response_code(500);
            echo json_encode([ "Error" => "Error interno" ]);
        }
    }

    public function delete($id) {
        try {
            $this->contactoService->deleteContacto($id);
            echo json_encode(["mensaje" => "Contacto eliminado exitosamente"]);

        } catch(Exception $e) {
            http_response_code(200);
            echo json_encode(["mensaje" => "Contacto eliminado"]);
        }
    }

    public function asignarTelefono($id, $data) {

        try {

            $telefono = new Telefono(
                null,
                $data['numero'],
                $id
            );

            $this->contactoService->asignarTelefono($id, $telefono);

            http_response_code(201);
            echo json_encode([
                "mensaje" => "Teléfono asignado al contacto"
            ]);

        } catch(Exception $e) {

            http_response_code(500);
            echo json_encode([
                "error" => "Error interno"
            ]);
        }
   }
}