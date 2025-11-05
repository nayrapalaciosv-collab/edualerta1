<?php
/**
 * EduAlerta - Configuración de Base de Datos
 * VERSIÓN PARA INFINITYFREE
 */

define('DB_HOST', 'sql302.infinityfree.com');
define('DB_USER', 'if0_40334384');
define('DB_PASS', 'edualerta1');
define('DB_NAME', 'if0_40334384_edualerta');
define('DB_PORT', '3306');

/**
 * Obtener conexión a la base de datos
 */
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    
    if ($conn->connect_error) {
        error_log("Database connection failed: " . $conn->connect_error);
        return null;
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}
?>
