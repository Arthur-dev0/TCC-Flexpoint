<?php
// File: /flexpoint/auth/processa_add_exercicio.php

require_once '../includes/session_manager.php';
require_once '../includes/db_connection.php';

checkUserType('fisioterapeuta');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fisioterapeuta_id = $_SESSION['user_id'];
    $titulo = $_POST['titulo_exercicio'];
    $descricao = $_POST['descricao'];
    $url_midia = !empty($_POST['url_midia']) ? $_POST['url_midia'] : null;

    $sql = "INSERT INTO biblioteca_exercicios (fisioterapeuta_id, titulo_exercicio, descricao, url_midia) VALUES (?, ?, ?, ?)";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("isss", $fisioterapeuta_id, $titulo, $descricao, $url_midia);
        
        if ($stmt->execute()) {
            header("Location: ../biblioteca_exercicios.php?success=1");
        } else {
            header("Location: ../biblioteca_exercicios.php?error=db");
        }
        $stmt->close();
    }
    exit();
}
?>