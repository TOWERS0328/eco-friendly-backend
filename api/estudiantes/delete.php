<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once "../../config/database.php";
include_once "../../models/Estudiante.php";

$database = new Database();
$db = $database->getConnection();

$estudiante = new Estudiante($db);
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_estudiantil)) {
    $estudiante->id_estudiantil = $data->id_estudiantil;

    if ($estudiante->delete()) {
        http_response_code(200);
        echo json_encode(["message" => "Estudiante eliminado correctamente."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Error al eliminar el estudiante."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "ID del estudiante requerido."]);
}
?>
