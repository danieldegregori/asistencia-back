<?php
require_once '../config/database.php';
require_once '../models/usuario.php';
require_once '../utils/response.php';

function login($pdo) {
    $data = json_decode(file_get_contents("php://input"), true);
    $usuario = $data['usuario'] ?? '';
    $password = $data['password'] ?? '';

    if (empty($usuario) || empty($password)) {
        return jsonResponse(['error' => 'Campos incompletos'], 400);
    }

    $usuarioModel = new Usuario($pdo);
    $datos = $usuarioModel->validarCredenciales($usuario, $password);

    if ($datos) {
        unset($datos['password']); // Seguridad
        return jsonResponse([
            'success' => true,
            'usuario' => $datos
        ]);
    } else {
        return jsonResponse(['error' => 'Credenciales inválidas'], 401);
    }
}