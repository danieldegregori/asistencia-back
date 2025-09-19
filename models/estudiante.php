<?php
class Estudiante {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listarTodos() {
        $stmt = $this->pdo->query("SELECT id, codigo, nombre, apellido, activo FROM estudiantes ORDER BY apellido");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorCodigo($codigo) {
        $stmt = $this->pdo->prepare("SELECT * FROM estudiantes WHERE codigo = ?");
        $stmt->execute([$codigo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function estaActivo($codigo) {
        $stmt = $this->pdo->prepare("SELECT activo FROM estudiantes WHERE codigo = ?");
        $stmt->execute([$codigo]);
        return $stmt->fetchColumn() == 1;
    }
}