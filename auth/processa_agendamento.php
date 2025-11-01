<?php
// File: /flexpoint/auth/processa_agendamento.php

require_once '../includes/session_manager.php';
require_once '../includes/db_connection.php';
require_once '../includes/functions.php';

checkUserType('paciente');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $paciente_id = $_SESSION['user_id'];
    $fisioterapeuta_id = $_POST['fisioterapeuta_id'];
    $data_hora = $_POST['data_hora'];

    $sql = "INSERT INTO consultas (paciente_id, fisioterapeuta_id, data_hora, status) VALUES (?, ?, ?, 'pendente')";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("iis", $paciente_id, $fisioterapeuta_id, $data_hora);
        $stmt->execute();
        $stmt->close();
        header("Location: " . url('minhas-consultas?success=1'));
    } else {
        header("Location: " . url('agendar-consulta?error=db'));
    }
    
    exit();
}
?>