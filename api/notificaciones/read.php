<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "../../models/Notificacion.php";

$database = new Database();
$db = $database->getConnection();

$notificacion = new Notificacion($db);
$stmt = $notificacion->read();
$num = $stmt->rowCount();

if ($num > 0) {
    $notificaciones_arr = ["records" => []];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);

        $notificacion_item = [
            "id_notificacion" => $id_notificacion,
            "id_coordinador" => $id_coordinador,
            "coordinador_nombre" => $coordinador_nombre,
            "id_entidad" => $id_entidad,
            "entidad_nombre" => $entidad_nombre,
            "mensaje" => $mensaje,
            "fecha_envio" => $fecha_envio,
            "hora_envio" => $hora_envio
        ];

        array_push($notificaciones_arr["records"], $notificacion_item);
    }

    http_response_code(200);
    echo json_encode($notificaciones_arr);
} else {
    http_response_code(404);
    echo json_encode(["message" => "No hay notificaciones disponibles."]);
}
?>
