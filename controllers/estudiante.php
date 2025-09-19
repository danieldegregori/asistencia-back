<?php
require_once '../models/estudiante.php';
require_once '../utils/response.php';

function listarEstudiantes($pdo) {
    $estudiante = new Estudiante($pdo);
    $lista = $estudiante->listarTodos();
    return jsonResponse($lista);
}

function buscarEstudiantePorCodigo($pdo) {
    $codigo = $_GET['codigo'] ?? '';
    if (empty($codigo)) {
        return jsonResponse(['error' => 'Código requerido'], 400);
    }

    $estudiante = new Estudiante($pdo);
    $datos = $estudiante->buscarPorCodigo($codigo);

    if ($datos) {
        return jsonResponse($datos);
    } else {
        return jsonResponse(['error' => 'Estudiante no encontrado'], 404);
    }
}
?>