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
$name = isset($data['name']) ? trim($data['name']) : '';
$email = isset($data['email']) ? trim($data['email']) : '';

if ($userId <= 0) {
    respond(false, 'ID de usuario inválido');
}

if (empty($name) && empty($email)) {
    respond(false, 'Debes proporcionar al menos un campo para actualizar');
}

require_once 'config.php';
$conn = getConnection();

// Construir query dinámica
$updates = array();
$params = array();
$types = '';

if (!empty($name)) {
    $updates[] = 'name = ?';
    $params[] = $name;
    $types .= 's';
}

if (!empty($email)) {
    // Validar email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $conn->close();
        respond(false, 'Email inválido');
    }
    
    // Verificar que el email no esté en uso por otro usuario
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->fetch_assoc()) {
        $stmt->close();
        $conn->close();
        respond(false, 'Este email ya está en uso por otro usuario');
    }
    $stmt->close();
    
    $updates[] = 'email = ?';
    $params[] = $email;
    $types .= 's';
}

if (empty($updates)) {
    $conn->close();
    respond(false, 'No hay campos para actualizar');
}

// Agregar user_id al final de los parámetros
$params[] = $userId;
$types .= 'i';

// Ejecutar actualización
$sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    // Obtener datos actualizados
    $stmt->close();
    
    $stmt = $conn->prepare("SELECT id, name, email, role, grade FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    
    respond(true, 'Perfil actualizado exitosamente', array('user' => $user));
} else {
    $stmt->close();
    $conn->close();
    respond(false, 'No se realizaron cambios o el usuario no existe');
}
