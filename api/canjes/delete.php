<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");

include_once "../../config/database.php";
include_once "../../models/Canje.php";

$database = new Database();
$db = $database->getConnection();

$canje = new Canje($db);
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_canje)) {
    $canje->id_canje = $data->id_canje;

    if ($canje->delete()) {
        http_response_code(200);
        echo json_encode(["message" => "Canje eliminado correctamente."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Error al eliminar el canje."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "ID del canje no proporcionado."]);
}
?>
