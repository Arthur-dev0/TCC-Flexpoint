<?php
// File: /flexpoint/auth/processa_confirmacao.php

require_once '../includes/session_manager.php';
require_once '../includes/db_connection.php';
require_once '../includes/functions.php';

checkUserType('fisioterapeuta');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['consulta_id'])) {
    $consulta_id = $_POST['consulta_id'];
    $fisioterapeuta_id = $_SESSION['user_id'];

    $sql = "UPDATE consultas SET status = 'agendada' WHERE id = ? AND fisioterapeuta_id = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ii", $consulta_id, $fisioterapeuta_id);
        $stmt->execute();
        $stmt->close();
    }
    
    header("Location: " . url('minha-agenda?confirmed=1'));
    exit();
}
?>