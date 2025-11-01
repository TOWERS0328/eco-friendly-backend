<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once "../../config/database.php";
include_once "../../models/Estudiante.php";

$database = new Database();
$db = $database->getConnection();

$estudiante = new Estudiante($db);
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_estudiantil)) {
    $estudiante->id_estudiantil = $data->id_estudiantil;
    $estudiante->nombre = $data->nombre ?? null;
    $estudiante->apellido = $data->apellido ?? null;
    $estudiante->cedula = $data->cedula ?? null;
    $estudiante->genero = $data->genero ?? null;
    $estudiante->correo = $data->correo ?? null;
    $estudiante->carrera = $data->carrera ?? null;
    $estudiante->puntos_acumulados = $data->puntos_acumulados ?? 0;
    $estudiante->foto_perfil = $data->foto_perfil ?? "default.jpg";

    if ($estudiante->update()) {
        http_response_code(200);
        echo json_encode(["message" => "Estudiante actualizado correctamente."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Error al actualizar el estudiante."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "ID del estudiante requerido."]);
}
?>
