<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");

include_once "../../config/database.php";
include_once "../../models/Residuo.php";

$database = new Database();
$db = $database->getConnection();

$residuo = new Residuo($db);

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_residuo)) {
    $residuo->id_residuo = $data->id_residuo;

    if ($residuo->delete()) {
        echo json_encode(["message" => "Residuo eliminado correctamente."]);
    } else {
        echo json_encode(["message" => "Error al eliminar el residuo."]);
    }
} else {
    echo json_encode(["message" => "ID no proporcionado."]);
}
?>
