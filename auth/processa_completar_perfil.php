<?php
// File: /flexpoint/auth/processa_completar_perfil.php

require_once '../includes/session_manager.php';
require_once '../includes/db_connection.php';

checkUserType('paciente');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $paciente_id = $_SESSION['user_id'];
    $cpf = $_POST['cpf'];
    $telefone = $_POST['telefone'];
    $nova_senha = $_POST['nova_senha'];
    $confirma_senha = $_POST['confirma_senha'];
    $cep = $_POST['cep'];
    $endereco = $_POST['endereco'];
    $bairro = $_POST['bairro'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];

    if ($nova_senha !== $confirma_senha) {
        header("Location: ../completar_perfil.php?error=senhas_nao_conferem");
        exit();
    }

    $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
    $conn->begin_transaction();
    try {
        $sql_senha = "UPDATE usuarios SET senha = ? WHERE id = ?";
        $stmt_senha = $conn->prepare($sql_senha);
        $stmt_senha->bind_param("si", $senha_hash, $paciente_id);
        $stmt_senha->execute();
        $stmt_senha->close();

        $sql_dados = "INSERT INTO dados_pacientes (usuario_id, cpf, telefone, cidade, cep, endereco, bairro, estado) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                      ON DUPLICATE KEY UPDATE 
                      cpf = VALUES(cpf), telefone = VALUES(telefone), cidade = VALUES(cidade), 
                      cep = VALUES(cep), endereco = VALUES(endereco), bairro = VALUES(bairro), estado = VALUES(estado)";
        $stmt_dados = $conn->prepare($sql_dados);
        $stmt_dados->bind_param("isssssss", $paciente_id, $cpf, $telefone, $cidade, $cep, $endereco, $bairro, $estado);
        $stmt_dados->execute();
        $stmt_dados->close();

        $conn->commit();
        header("Location: ../dashboard_paciente.php");
    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        header("Location: ../completar_perfil.php?error=db_error");
    }
    exit();
}
?>