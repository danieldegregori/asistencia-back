<?php
require_once '../config/database.php';
require_once '../utils/response.php';

function registrarAsistenciaOCR($pdo) {
    // Validar imagen recibida
    if (!isset($_FILES['imagen'])) {
        return jsonResponse(['error' => 'No se recibió imagen'], 400);
    }

    // Guardar imagen temporalmente
    $rutaImagen = '../ocr/input.jpg';
    move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaImagen);

    // Ejecutar script Python
    $output = shell_exec("python3 ../ocr/lector.py 2>&1");
    $codigos = json_decode($output, true);

    if (!is_array($codigos)) {
        return jsonResponse(['error' => 'OCR falló o no se detectaron códigos'], 500);
    }

    $fecha = date('Y-m-d');
    $registrado_por = $_POST['usuario_id'] ?? null;
    $registradas = [];

    foreach ($codigos as $codigo) {
        // Buscar matrícula activa
        $stmt = $pdo->prepare("
            SELECT m.id FROM matriculas m
            JOIN estudiantes e ON m.id_estudiante = e.id
            WHERE e.codigo = ? LIMIT 1
        ");
        $stmt->execute([$codigo]);
        $matricula = $stmt->fetchColumn();

        if ($matricula) {
            // Registrar asistencia
            $insert = $pdo->prepare("
                INSERT INTO asistencias (fecha, id_matricula, presente, tipo_registro, registrado_por)
                VALUES (?, ?, 1, 'ocr', ?)
            ");
            $insert->execute([$fecha, $matricula, $registrado_por]);
            $registradas[] = $codigo;
        }
    }

    return jsonResponse([
        'success' => true,
        'total_registradas' => count($registradas),
        'codigos_registrados' => $registradas
    ]);
}