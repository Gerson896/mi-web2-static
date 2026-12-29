<?php
// Acceso a la tabla usuarios. Todas las consultas con datos externos son preparadas.

class UsuarioModel
{
    public function __construct(private mysqli $db)
    {
    }

    public function crear(string $nombre, string $password): void
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('INSERT INTO usuarios (nombre, password_hash) VALUES (?, ?)');
        $stmt->bind_param('ss', $nombre, $hash);
        $stmt->execute();
    }

    public function listar(string $busqueda = ''): array
    {
        $patron = '%' . addcslashes($busqueda, '%_\\') . '%';
        $stmt = $this->db->prepare('SELECT id, nombre, creado_en FROM usuarios WHERE nombre LIKE ? ORDER BY nombre');
        $stmt->bind_param('s', $patron);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerPorId(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nombre FROM usuarios WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    /** Si la contraseña llega vacía, se conserva la actual. */
    public function actualizar(int $id, string $nombre, string $password = ''): void
    {
        if ($password === '') {
            $stmt = $this->db->prepare('UPDATE usuarios SET nombre = ? WHERE id = ?');
            $stmt->bind_param('si', $nombre, $id);
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare('UPDATE usuarios SET nombre = ?, password_hash = ? WHERE id = ?');
            $stmt->bind_param('ssi', $nombre, $hash, $id);
        }
        $stmt->execute();
    }

    public function eliminar(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM usuarios WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    /** Devuelve el usuario si la contraseña es correcta; null en otro caso. */
    public function verificarCredenciales(string $nombre, string $password): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nombre, password_hash FROM usuarios WHERE nombre = ?');
        $stmt->bind_param('s', $nombre);
        $stmt->execute();
        $usuario = $stmt->get_result()->fetch_assoc();

        return $usuario && password_verify($password, $usuario['password_hash']) ? $usuario : null;
    }
}
