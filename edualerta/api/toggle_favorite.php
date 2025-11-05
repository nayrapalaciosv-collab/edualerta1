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
$noticeId = isset($data['notice_id']) ? intval($data['notice_id']) : 0;

if ($userId <= 0 || $noticeId <= 0) {
    respond(false, 'IDs inválidos');
}

require_once 'config.php';
$conn = getConnection();

// Verificar si ya existe el favorito
$stmt = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND notice_id = ?");
$stmt->bind_param("ii", $userId, $noticeId);
$stmt->execute();
$result = $stmt->get_result();
$exists = $result->fetch_assoc();
$stmt->close();

if ($exists) {
    // Eliminar favorito
    $stmt = $conn->prepare("DELETE FROM favorites WHERE user_id = ? AND notice_id = ?");
    $stmt->bind_param("ii", $userId, $noticeId);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    respond(true, 'Favorito eliminado', array('action' => 'removed'));
} else {
    // Agregar favorito
    $stmt = $conn->prepare("INSERT INTO favorites (user_id, notice_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $userId, $noticeId);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    respond(true, 'Favorito agregado', array('action' => 'added'));
}
