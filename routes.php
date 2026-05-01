<?php

require_once __DIR__ . '/controllers/ContactoController.php';

$controller = new ContactoController();

$method = $_SERVER['REQUEST_METHOD'];

$uri = $_SERVER['REQUEST_URI'];
$uri = strtok($uri, '?');

$base = '/AEC/index.php';
$path = str_replace($base, '', $uri);

$segments = array_values(array_filter(explode('/', trim($path, '/'))));

$url = $segments[0] ?? null;
$id = $segments[1] ?? null;
$sub_url = $segments[2] ?? null;

switch ($url) {

    case 'contactos':

        switch ($method) {

            case 'GET':

                if ($id) {
                    $controller->getById($id);
                } else {
                    $controller->getAll();
                }

                break;

            case 'POST':

                if ($id && $sub_url === 'telefonos') {

                    $data = json_decode(file_get_contents("php://input"), true);
                    $controller->asignarTelefono($id, $data);

                } else {

                    $data = json_decode(file_get_contents("php://input"), true);
                    $controller->create($data);
                }

                break;

            case 'PUT':

                if ($id) {
                    $data = json_decode(file_get_contents("php://input"), true);
                    $controller->update($id, $data);
                }

                break;

            case 'DELETE':

                if ($id) {
                    $controller->delete($id);
                }

                break;

            default:
                http_response_code(405);
                echo json_encode(["error" => "Método no permitido"]);
        }

        break;

    default:
        http_response_code(404);
        echo json_encode(["error" => "Ruta no encontrada"]);
}

?>