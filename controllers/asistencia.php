<?php
require_once '../config/database.php';
require_once '../models/asistencia.php';
require_once '../utils/response.php';

function registrarAsistencia($pdo) {
    $codigo = $_POST['codigo'] ?? '';
    $usuario_id = $_POST['usuario_id'] ?? null;

    if (empty($codigo)) {
        return jsonResponse(['error' => 'Código de estudiante requerido'], 400);
    }

    // Buscar matrícula activa
    $stmt = $pdo->prepare("
        SELECT m.id FROM matriculas m
        JOIN estudiantes e ON m.id_estudiante = e.id
        WHERE e.codigo = ? LIMIT 1
    ");
    $stmt->execute([$codigo]);
    $matricula = $stmt->fetchColumn();

    if (!$matricula) {
        return jsonResponse(['error' => 'Estudiante no matriculado'], 404);
    }

    $asistencia = new Asistencia($pdo);
    $fecha = date('Y-m-d');
    $registrado = $asistencia->registrarManual($matricula, $fecha, $usuario_id, 'barcode');

    if ($registrado) {
        return jsonResponse([
            'success' => true,
            'codigo_registrado' => $codigo,
            'fecha' => $fecha,
            'tipo_registro' => 'barcode'
        ]);
    } else {
        return jsonResponse(['error' => 'Error al registrar asistencia'], 500);
    }
}
?>