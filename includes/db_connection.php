<?php
// ---------------------------------------------------
// --- PASTA: /flexpoint/includes/
// ---------------------------------------------------

// File: /flexpoint/includes/db_connection.php

// Configurações do banco de dados LOCAL (XAMPP)
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "flexpoint_2025";

// Cria a conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
  die("Falha na conexão com o banco de dados: " . $conn->connect_error);
}

// Define o charset para utf8 para evitar problemas com acentuação
$conn->set_charset("utf8");
?>