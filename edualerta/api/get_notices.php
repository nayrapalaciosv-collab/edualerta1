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
        $response = array_merge($response, $data);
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
$userRole = isset($data['role']) ? trim($data['role']) : '';
$userGrade = isset($data['grade']) ? trim($data['grade']) : '';

if ($userId <= 0) {
    respond(false, 'ID de usuario inválido');
}

require_once 'config.php';
$conn = getConnection();

// Obtener anuncios relevantes para el usuario
$query = "SELECT n.id, n.title, n.text, n.target, n.created_at,
          CASE WHEN f.id IS NOT NULL THEN 1 ELSE 0 END as is_favorite
          FROM notices n
          LEFT JOIN favorites f ON n.id = f.notice_id AND f.user_id = ?
          WHERE n.target = 'Toda la Institucion'
          OR n.target = ?";

$params = array($userId, $userRole);
$types = "is";

// Si es estudiante, también mostrar anuncios de su grado
if ($userRole === 'Estudiante' && !empty($userGrade)) {
    $query .= " OR n.target = ?";
    $params[] = $userGrade;
    $types .= "s";
}

$query .= " ORDER BY n.created_at DESC LIMIT 50";

$stmt = $conn->prepare($query);
if (!$stmt) {
    $conn->close();
    respond(false, 'Error preparando consulta');
}

$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$notices = array();
while ($row = $result->fetch_assoc()) {
    $notices[] = array(
        'id' => $row['id'],
        'title' => $row['title'],
        'text' => $row['text'],
        'target' => $row['target'],
        'created_at' => $row['created_at'],
        'is_favorite' => (bool)$row['is_favorite']
    );
}

$stmt->close();
$conn->close();

respond(true, 'Anuncios obtenidos exitosamente', array('notices' => $notices));
