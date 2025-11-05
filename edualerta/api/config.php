<?php
/**
 * EduAlerta - Archivo de Configuración
 * VERSIÓN PARA INFINITYFREE
 * Este archivo está en /api/config.php
 */

// ============================================
// DESACTIVAR ERRORES EN PRODUCCIÓN
// ============================================
error_reporting(0);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// ============================================
// INCLUIR DB.PHP DESDE LA RAÍZ
// ============================================
// Si necesitas usar las constantes de db.php, inclúyelo:
// require_once '../db.php';

// O define las constantes aquí directamente:
define('DB_HOST', 'sql302.infinityfree.com');
define('DB_USER', 'if0_40334384');
define('DB_PASS', 'edualerta1');
define('DB_NAME', 'if0_40334384_edualerta');
define('DB_PORT', '3306');

/**
 * Obtener conexión a la base de datos
 */
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    
    if ($conn->connect_error) {
        // Limpiar cualquier output previo
        while (ob_get_level()) {
            ob_end_clean();
        }
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'Error de conexión a la base de datos'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}

/**
 * Enviar respuesta JSON
 */
function sendResponse($success, $message, $data = null) {
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
    }
    
    $response = ['success' => $success, 'message' => $message];
    if ($data !== null) {
        $response['data'] = $data;
    }
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Validar email institucional
 */
function validateInstitutionalEmail($email) {
    if (strpos($email, '@iesanjuanboscocampovaldes.edu.co') !== false) {
        return true;
    }
    if (strpos($email, '@gmail.com') !== false || strpos($email, '@escuela.com') !== false) {
        return true;
    }
    return false;
}

/**
 * Establecer zona horaria
 */
date_default_timezone_set('America/Bogota');

/**
 * Headers CORS
 */
if (!headers_sent()) {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
}

/**
 * Manejar OPTIONS requests
 */
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

/**
 * Registrar actividad
 */
function logActivity($conn, $user_email, $action, $details = '', $ip_address = '') {
    try {
        $stmt = $conn->prepare("INSERT INTO activity_logs (user_email, action, details, ip_address) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssss", $user_email, $action, $details, $ip_address);
            $stmt->execute();
            $stmt->close();
        }
    } catch (Exception $e) {
        error_log("Activity log error: " . $e->getMessage());
    }
}
?>
