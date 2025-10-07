<?php
// File: /flexpoint/auth/processa_assign_exercicio.php (ROUTER-FRIENDLY)

require_once 'includes/session_manager.php';
require_once 'includes/db_connection.php';

checkUserType('fisioterapeuta');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $paciente_id = $_POST['paciente_id'];
    $exercicio_id = $_POST['exercicio_id'];
    $observacoes = $_POST['observacoes_fisioterapeuta'];

    $sql = "INSERT INTO plano_exercicios_paciente (paciente_id, exercicio_id, observacoes_fisioterapeuta) VALUES (?, ?, ?)";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("iis", $paciente_id, $exercicio_id, $observacoes);
        if ($stmt->execute()) {
             header("Location: " . url('perfil-paciente/' . $paciente_id . '?status=assign_success'));
        } else {
             header("Location: " . url('perfil-paciente/' . $paciente_id . '?status=assign_error'));
        }
        $stmt->close();
    } else {
        header("Location: " . url('perfil-paciente/' . $paciente_id . '?status=assign_error'));
    }
    
    exit();
}
?>