<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST");
header("Content-Type: application/json");

require_once '../config/database.php';
require_once '../utils/response.php';
require_once '../controllers/asistencia.php';

// Controladores
require_once '../controllers/login.php';
require_once '../controllers/estudiantes.php';
require_once '../controllers/asistencia_ocr.php';

// Acción recibida
$action = $_GET['action'] ?? '';

// Enrutamiento
switch ($action) {
    case 'login':
        login($pdo);
        break;

    case 'listar_estudiantes':
        listarEstudiantes($pdo);
        break;

    case 'registrar_asistencia_ocr':
        registrarAsistenciaOCR($pdo);
        break;

    case 'registrar_asistencia':
         registrarAsistencia($pdo);
         break;

    default:
        jsonResponse(['error' => 'Acción no válida'], 404);
}