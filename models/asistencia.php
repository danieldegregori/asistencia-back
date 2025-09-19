<?php
class Asistencia {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Registrar asistencia manual
    public function registrarManual($idMatricula, $fecha, $usuarioId, $tipo = 'manual') {
        $stmt = $this->pdo->prepare("
            INSERT INTO asistencias (fecha, id_matricula, presente, tipo_registro, registrado_por)
            VALUES (?, ?, 1, ?, ?)
        ");
        return $stmt->execute([$fecha, $idMatricula, $tipo, $usuarioId]);
    }

    // Registrar asistencia por OCR
    public function registrarOCR($idMatricula, $fecha, $usuarioId) {
        return $this->registrarManual($idMatricula, $fecha, $usuarioId, 'ocr');
    }

    // Consultar asistencias por estudiante
    public function obtenerPorEstudiante($codigo) {
        $stmt = $this->pdo->prepare("
            SELECT a.fecha, a.presente, a.tipo_registro, c.nombre AS curso
            FROM asistencias a
            JOIN matriculas m ON a.id_matricula = m.id
            JOIN estudiantes e ON m.id_estudiante = e.id
            JOIN cursos c ON m.id_curso = c.id
            WHERE e.codigo = ?
            ORDER BY a.fecha DESC
        ");
        $stmt->execute([$codigo]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Consultar asistencias por fecha
    public function obtenerPorFecha($fecha) {
        $stmt = $this->pdo->prepare("
            SELECT a.id, e.codigo, e.nombre, e.apellido, c.nombre AS curso, a.presente, a.tipo_registro
            FROM asistencias a
            JOIN matriculas m ON a.id_matricula = m.id
            JOIN estudiantes e ON m.id_estudiante = e.id
            JOIN cursos c ON m.id_curso = c.id
            WHERE a.fecha = ?
        ");
        $stmt->execute([$fecha]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>