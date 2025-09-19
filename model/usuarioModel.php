<?php
// model/usuarioModel.php
require_once __DIR__ . "/conexion.php";

class UsuarioModel {
    private $db;
    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function crear($nombre) {
        $stmt = $this->db->prepare("INSERT INTO usuarios (nombre) VALUES (?)");
        $stmt->bind_param("s", $nombre);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function listar() {
        $result = $this->db->query("SELECT * FROM usuarios");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $res;
    }

    public function actualizar($id, $nombre) {
        $stmt = $this->db->prepare("UPDATE usuarios SET nombre = ? WHERE id = ?");
        $stmt->bind_param("si", $nombre, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function eliminar($id) {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function verificarCredenciales($usuario, $password) {
        // Ejemplo simple: tabla usuarios no tiene password; aquí deberías integrar usuarios/roles reales.
        // Devuelve true si existe un usuario con ese nombre (solo demo).
        $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE nombre = ? LIMIT 1");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $res ? $res['id'] : false;
    }
}
?>
