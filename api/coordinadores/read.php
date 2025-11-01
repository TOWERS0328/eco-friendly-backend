<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "../../models/Coordinador.php";

$database = new Database();
$db = $database->getConnection();

$coordinador = new Coordinador($db);
$stmt = $coordinador->getAll();
$num = $stmt->rowCount();

if ($num > 0) {
    $coordinadores_arr = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $coordinador_item = [
            "id_coordinador" => $id_coordinador,
            "nombre" => $nombre,
            "correo" => $correo,
            "foto_perfil" => $foto_perfil
        ];
        $coordinadores_arr[] = $coordinador_item;
    }

    echo json_encode($coordinadores_arr);
} else {
    echo json_encode(["message" => "No hay coordinadores registrados."]);
}
?>
