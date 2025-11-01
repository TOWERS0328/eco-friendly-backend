<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "../../models/Premio.php";

$database = new Database();
$db = $database->getConnection();

$premio = new Premio($db);
$stmt = $premio->getAll();
$num = $stmt->rowCount();

if ($num > 0) {
    $premios_arr = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $premio_item = [
            "id_premio" => $id_premio,
            "nombre" => $nombre,
            "descripcion" => $descripcion,
            "puntos_requeridos" => $puntos_requeridos,
            "imagen" => $imagen,
            "nit_empresa1" => $nit_empresa1
        ];
        $premios_arr[] = $premio_item;
    }

    echo json_encode($premios_arr);
} else {
    echo json_encode(["message" => "No hay premios registrados."]);
}
?>
