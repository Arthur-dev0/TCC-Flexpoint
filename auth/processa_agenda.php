<?php
// File: /flexpoint/auth/processa_agenda.php

require_once '../includes/session_manager.php';
require_once '../includes/db_connection.php';
require_once '../includes/functions.php';

checkUserType('fisioterapeuta');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fisioterapeuta_id = $_SESSION['user_id'];
    $dias = $_POST['dias'];

    $conn->begin_transaction();
    try {
        $sql_delete = "DELETE FROM disponibilidade WHERE fisioterapeuta_id = ?";
        $stmt_delete = $conn->prepare($sql_delete);
        $stmt_delete->bind_param("i", $fisioterapeuta_id);
        $stmt_delete->execute();
        $stmt_delete->close();

        $sql_insert = "INSERT INTO disponibilidade (fisioterapeuta_id, dia_semana, hora_inicio, hora_fim) VALUES (?, ?, ?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);

        foreach ($dias as $num_dia => $dados) {
            if (isset($dados['ativo']) && $dados['ativo'] == '1') {
                $stmt_insert->bind_param("isss", $fisioterapeuta_id, $num_dia, $dados['inicio'], $dados['fim']);
                $stmt_insert->execute();
            }
        }
        $stmt_insert->close();

        $conn->commit();
        header("Location: " . url('minha-agenda?success=1'));

    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        header("Location: " . url('minha-agenda?error=db'));
    }
    
    exit();
}
?>
