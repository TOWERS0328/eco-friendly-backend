<?php
class EntidadRecicladora {
    private $conn;
    private $table_name = "entidades_recicladoras";

    public $id_entidad;
    public $nombre;
    public $contacto;
    public $direccion;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtener todas las entidades
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY nombre ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Crear entidad
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (nombre, contacto, direccion)
                  VALUES (:nombre, :contacto, :direccion)";
        $stmt = $this->conn->prepare($query);

        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->contacto = htmlspecialchars(strip_tags($this->contacto));
        $this->direccion = htmlspecialchars(strip_tags($this->direccion));

        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":contacto", $this->contacto);
        $stmt->bindParam(":direccion", $this->direccion);

        return $stmt->execute();
    }

    // Actualizar entidad
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET nombre = :nombre, contacto = :contacto, direccion = :direccion
                  WHERE id_entidad = :id_entidad";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":contacto", $this->contacto);
        $stmt->bindParam(":direccion", $this->direccion);
        $stmt->bindParam(":id_entidad", $this->id_entidad);

        return $stmt->execute();
    }

    // Eliminar entidad
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_entidad = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_entidad);
        return $stmt->execute();
    }
}
?>
