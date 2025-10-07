<?php
// ---------------------------------------------------
// --- PASTA: /flexpoint/api/
// ---------------------------------------------------

// File: /flexpoint/api/horarios_disponiveis.php

header('Content-Type: application/json');
require_once '../includes/db_connection.php';

if (!isset($_GET['date']) || !isset($_GET['fisio_id'])) {
    echo json_encode(['error' => 'Parâmetros em falta.']);
    exit();
}

$date = $_GET['date'];
$fisio_id = intval($_GET['fisio_id']);
$dia_semana = date('N', strtotime($date));
if ($dia_semana == 7) $dia_semana = 0;

$available_slots = [];

$sql_disp = "SELECT hora_inicio, hora_fim FROM disponibilidade WHERE fisioterapeuta_id = ? AND dia_semana = ?";
$stmt_disp = $conn->prepare($sql_disp);
$stmt_disp->bind_param("ii", $fisio_id, $dia_semana);
$stmt_disp->execute();
$result_disp = $stmt_disp->get_result();

if ($result_disp->num_rows > 0) {
    $row_disp = $result_disp->fetch_assoc();
    $hora_inicio = strtotime($row_disp['hora_inicio']);
    $hora_fim = strtotime($row_disp['hora_fim']);
    
    $sql_consultas = "SELECT TIME(data_hora) as hora_marcada FROM consultas WHERE fisioterapeuta_id = ? AND DATE(data_hora) = ?";
    $stmt_consultas = $conn->prepare($sql_consultas);
    $stmt_consultas->bind_param("is", $fisio_id, $date);
    $stmt_consultas->execute();
    $result_consultas = $stmt_consultas->get_result();
    $horarios_ocupados = [];
    while ($row_consulta = $result_consultas->fetch_assoc()) {
        $horarios_ocupados[] = $row_consulta['hora_marcada'];
    }

    for ($time = $hora_inicio; $time < $hora_fim; $time += 3600) {
        $slot = date('H:i:s', $time);
        if (!in_array($slot, $horarios_ocupados)) {
            $available_slots[] = date('H:i', $time);
        }
    }
}

echo json_encode(['available_slots' => $available_slots]);
?>