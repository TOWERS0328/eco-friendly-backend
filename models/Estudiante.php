<?php
class Estudiante {
    private $conn;
    private $table_name = "estudiantes";

    public $id_estudiantil;
    public $nombre;
    public $apellido;
    public $cedula;
    public $genero;
    public $correo;
    public $carrera;
    public $contrasena;
    public $puntos_acumulados;
    public $foto_perfil;

    public function __construct($db) {
        $this->conn = $db;
    }

    //  Obtener todos los estudiantes
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    //  Obtener estudiante por ID
    public function getById() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_estudiantil = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_estudiantil);
        $stmt->execute();
        return $stmt;
    }

    //  Crear nuevo estudiante
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
            (nombre, apellido, cedula, genero, correo, carrera, contrasena, puntos_acumulados, foto_perfil)
            VALUES (:nombre, :apellido, :cedula, :genero, :correo, :carrera, :contrasena, :puntos_acumulados, :foto_perfil)";
        
        $stmt = $this->conn->prepare($query);

        // Sanitizar datos
        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->apellido = htmlspecialchars(strip_tags($this->apellido));
        $this->cedula = htmlspecialchars(strip_tags($this->cedula));
        $this->genero = htmlspecialchars(strip_tags($this->genero));
        $this->correo = htmlspecialchars(strip_tags($this->correo));
        $this->carrera = htmlspecialchars(strip_tags($this->carrera));
        $this->contrasena = htmlspecialchars(strip_tags($this->contrasena));
        $this->puntos_acumulados = htmlspecialchars(strip_tags($this->puntos_acumulados));
        $this->foto_perfil = htmlspecialchars(strip_tags($this->foto_perfil));

        // Asignar valores
        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":apellido", $this->apellido);
        $stmt->bindParam(":cedula", $this->cedula);
        $stmt->bindParam(":genero", $this->genero);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->bindParam(":carrera", $this->carrera);
        $stmt->bindParam(":contrasena", $this->contrasena);
        $stmt->bindParam(":puntos_acumulados", $this->puntos_acumulados);
        $stmt->bindParam(":foto_perfil", $this->foto_perfil);

        return $stmt->execute();
    }

    //  Actualizar estudiante
    public function update() {
        $query = "UPDATE " . $this->table_name . "
            SET
                nombre = :nombre,
                apellido = :apellido,
                cedula = :cedula,
                genero = :genero,
                correo = :correo,
                carrera = :carrera,
                contrasena = :contrasena,
                puntos_acumulados = :puntos_acumulados,
                foto_perfil = :foto_perfil
            WHERE id_estudiantil = :id_estudiantil";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":apellido", $this->apellido);
        $stmt->bindParam(":cedula", $this->cedula);
        $stmt->bindParam(":genero", $this->genero);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->bindParam(":carrera", $this->carrera);
        $stmt->bindParam(":contrasena", $this->contrasena);
        $stmt->bindParam(":puntos_acumulados", $this->puntos_acumulados);
        $stmt->bindParam(":foto_perfil", $this->foto_perfil);
        $stmt->bindParam(":id_estudiantil", $this->id_estudiantil);

        return $stmt->execute();
    }

    //  Eliminar estudiante
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_estudiantil = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_estudiantil);
        return $stmt->execute();
    }
}
?>
