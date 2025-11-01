<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");

include_once "../../config/database.php";
include_once "../../models/Premio.php";

$database = new Database();
$db = $database->getConnection();

$premio = new Premio($db);
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_premio)) {
    $premio->id_premio = $data->id_premio;

    if ($premio->delete()) {
        http_response_code(200);
        echo json_encode(["message" => "Premio eliminado correctamente."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Error al eliminar el premio."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "ID del premio no proporcionado."]);
}
?>

