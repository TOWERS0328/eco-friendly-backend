<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");

include_once "../../config/database.php";
include_once "../../models/EntidadRecicladora.php";

$database = new Database();
$db = $database->getConnection();

$entidad = new EntidadRecicladora($db);
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_entidad)) {
    $entidad->id_entidad = $data->id_entidad;

    if ($entidad->delete()) {
        http_response_code(200);
        echo json_encode(["message" => "Entidad recicladora eliminada correctamente."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Error al eliminar la entidad."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "ID de entidad faltante."]);
}
?>
