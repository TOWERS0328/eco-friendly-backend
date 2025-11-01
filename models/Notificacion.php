<?php
class Notificacion {
    private $conn;
    private $table_name = "notificaciones";

    public $id_notificacion;
    public $id_coordinador;
    public $id_entidad;
    public $mensaje;
    public $fecha_envio;
    public $hora_envio;

    public function __construct($db) {
        $this->conn = $db;
    }

    // ✅ Crear una notificación
    function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET id_coordinador=:id_coordinador,
                      id_entidad=:id_entidad,
                      mensaje=:mensaje,
                      fecha_envio=:fecha_envio,
                      hora_envio=:hora_envio";

        $stmt = $this->conn->prepare($query);

        $this->id_coordinador = htmlspecialchars(strip_tags($this->id_coordinador));
        $this->id_entidad = htmlspecialchars(strip_tags($this->id_entidad));
        $this->mensaje = htmlspecialchars(strip_tags($this->mensaje));
        $this->fecha_envio = htmlspecialchars(strip_tags($this->fecha_envio));
        $this->hora_envio = htmlspecialchars(strip_tags($this->hora_envio));

        $stmt->bindParam(":id_coordinador", $this->id_coordinador);
        $stmt->bindParam(":id_entidad", $this->id_entidad);
        $stmt->bindParam(":mensaje", $this->mensaje);
        $stmt->bindParam(":fecha_envio", $this->fecha_envio);
        $stmt->bindParam(":hora_envio", $this->hora_envio);

        return $stmt->execute();
    }

    //  Leer todas las notificaciones
    function read() {
        $query = "SELECT n.*, c.nombre AS coordinador_nombre, e.nombre AS entidad_nombre
                  FROM " . $this->table_name . " n
                  LEFT JOIN coordinadores c ON n.id_coordinador = c.id_coordinador
                  LEFT JOIN entidades e ON n.id_entidad = e.id_entidad
                  ORDER BY n.fecha_envio DESC, n.hora_envio DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>

