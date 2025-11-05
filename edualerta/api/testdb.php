<?php
$conn = new mysqli('sql302.infinityfree.com', 'if0_40334384', 'edualerta1', 'if0_40334384_edualerta', 3306);
if ($conn->connect_error) {
    die(json_encode(['error' => 'No conecta: ' . $conn->connect_error]));
}
echo json_encode(['success' => 'Conectado a BD', 'database' => 'edualerta']);
$conn->close();
?>