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
$email = isset($data['email']) ? trim($data['email']) : '';
$currentPassword = isset($data['current_password']) ? $data['current_password'] : '';
$newPassword = isset($data['new_password']) ? $data['new_password'] : '';

if ($userId <= 0 || empty($email) || empty($currentPassword) || empty($newPassword)) {
    respond(false, 'Datos incompletos');
}

if (strlen($newPassword) < 6) {
    respond(false, 'La nueva contraseña debe tener al menos 6 caracteres');
}

require_once 'config.php';
$conn = getConnection();

// Verificar usuario y contraseña actual
$stmt = $conn->prepare("SELECT password FROM users WHERE id = ? AND email = ?");
$stmt->bind_param("is", $userId, $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    $conn->close();
    respond(false, 'Usuario no encontrado');
}

// Verificar contraseña actual
if (!password_verify($currentPassword, $user['password'])) {
    $conn->close();
    respond(false, 'La contraseña actual es incorrecta');
}

// Hashear nueva contraseña
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

// Actualizar contraseña
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
$stmt->bind_param("si", $hashedPassword, $userId);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    respond(true, 'Contraseña actualizada exitosamente');
} else {
    $error = $stmt->error;
    $stmt->close();
    $conn->close();
    respond(false, 'Error al actualizar la contraseña: ' . $error);
}
