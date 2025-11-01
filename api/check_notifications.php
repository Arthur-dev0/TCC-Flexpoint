<?php
// File: /flexpoint/api/check_notifications.php

require_once '../includes/db_connection.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Não autorizado']);
    exit();
}

$user_id = $_SESSION['user_id'];

// 1. Contar mensagens não lidas
$sql_count = "SELECT COUNT(id) as unread_count FROM mensagens_chat WHERE destinatario_id = ? AND status_leitura = 'nao_lida'";
$stmt_count = $conn->prepare($sql_count);
$stmt_count->bind_param("i", $user_id);
$stmt_count->execute();
$result_count = $stmt_count->get_result();
$unread_count = $result_count->fetch_assoc()['unread_count'];
$stmt_count->close();

// 2. Obter as notificações mais recentes (ex: últimas 5 mensagens não lidas)
$sql_notifications = "SELECT mc.id, mc.conteudo_mensagem, u.nome_completo as remetente_nome, mc.timestamp_envio
                      FROM mensagens_chat mc
                      JOIN usuarios u ON mc.remetente_id = u.id
                      WHERE mc.destinatario_id = ? AND mc.status_leitura = 'nao_lida'
                      ORDER BY mc.timestamp_envio DESC
                      LIMIT 5";
$stmt_notifications = $conn->prepare($sql_notifications);
$stmt_notifications->bind_param("i", $user_id);
$stmt_notifications->execute();
$result_notifications = $stmt_notifications->get_result();
$notifications = [];
while ($row = $result_notifications->fetch_assoc()) {
    $notifications[] = $row;
}
$stmt_notifications->close();

// Retornar os dados como JSON
echo json_encode([
    'unread_count' => $unread_count,
    'notifications' => $notifications
]);

?>