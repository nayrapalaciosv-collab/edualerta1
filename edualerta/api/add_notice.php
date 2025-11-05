<?php
// ⭐ NO DEBE HABER NINGÚN ESPACIO O LÍNEA ANTES DE ESTE <?php

error_reporting(0);
ini_set('display_errors', 0);

ob_start();

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    ob_end_clean();
    exit;
}

function respond($success, $message, $data = null) {
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    $response = array('success' => $success, 'message' => $message);
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Solo se permite POST');
}

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    respond(false, 'JSON inválido');
}

$userId = isset($data['user_id']) ? intval($data['user_id']) : 0;
$title = isset($data['title']) ? trim($data['title']) : '';
$text = isset($data['text']) ? trim($data['text']) : '';
$target = isset($data['target']) ? trim($data['target']) : 'Toda la Institucion';

if ($userId <= 0) {
    respond(false, 'ID de usuario inválido');
}

if (empty($text)) {
    respond(false, 'El texto del anuncio es obligatorio');
}

if (empty($title)) {
    $title = substr($text, 0, 50);
}

require_once 'config.php';
$conn = getConnection();

// Verificar que el usuario existe y es personal de la institución
$stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    $conn->close();
    respond(false, 'Usuario no encontrado');
}

if ($user['role'] !== 'Personal de la Institución') {
    $conn->close();
    respond(false, 'Solo el personal de la institución puede publicar anuncios');
}

// Insertar el anuncio
$stmt = $conn->prepare("INSERT INTO notices (user_id, title, text, target) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $userId, $title, $text, $target);

if ($stmt->execute()) {
    $noticeId = $stmt->insert_id;
    $stmt->close();
    $conn->close();
    respond(true, 'Anuncio publicado exitosamente', array('notice_id' => $noticeId));
} else {
    $error = $stmt->error;
    $stmt->close();
    $conn->close();
    respond(false, 'Error al publicar el anuncio: ' . $error);
}
