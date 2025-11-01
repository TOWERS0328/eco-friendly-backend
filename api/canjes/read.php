<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "../../models/Canje.php";

$database = new Database();
$db = $database->getConnection();

$canje = new Canje($db);
$stmt = $canje->getAll();
$num = $stmt->rowCount();

if ($num > 0) {
    $canjes_arr = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $canje_item = [
            "id_canje" => $id_canje,
            "id_estudiante" => $id_estudiante,
            "nombre_estudiante" => $nombre_estudiante,
            "id_premio" => $id_premio,
            "nombre_premio" => $nombre_premio,
            "fecha_canje" => $fecha_canje,
            "estado" => $estado
        ];
        $canjes_arr[] = $canje_item;
    }

    echo json_encode($canjes_arr);
} else {
    echo json_encode(["message" => "No hay canjes registrados."]);
}
?>
