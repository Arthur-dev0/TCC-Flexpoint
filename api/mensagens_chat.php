<?php
// File: /flexpoint/api/mensagens_chat.php

require_once '../includes/db_connection.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Não autorizado']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $remetente_id = $_POST['remetente_id'];
    $destinatario_id = $_POST['destinatario_id'];
    $conteudo = $_POST['conteudo_mensagem'];

    if ($remetente_id != $_SESSION['user_id']) {
        echo json_encode(['error' => 'Não autorizado a enviar como outro usuário.']);
        exit();
    }

    $sql = "INSERT INTO mensagens_chat (remetente_id, destinatario_id, conteudo_mensagem) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $remetente_id, $destinatario_id, $conteudo);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
    $stmt->close();
} 
else {
    $user1 = intval($_GET['user1']);
    $user2 = intval($_GET['user2']);

    if ($user1 != $_SESSION['user_id'] && $user2 != $_SESSION['user_id']) {
        echo json_encode(['error' => 'Não autorizado a ver esta conversa.']);
        exit();
    }

    $sql_update = "UPDATE mensagens_chat SET status_leitura = 'lida' WHERE remetente_id = ? AND destinatario_id = ? AND status_leitura = 'nao_lida'";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("ii", $user2, $user1);
    $stmt_update->execute();
    $stmt_update->close();

    $sql = "SELECT remetente_id, conteudo_mensagem, timestamp_envio FROM mensagens_chat
            WHERE (remetente_id = ? AND destinatario_id = ?) OR (remetente_id = ? AND destinatario_id = ?)
            ORDER BY timestamp_envio ASC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiii", $user1, $user2, $user2, $user1);
    $stmt->execute();
    $result = $stmt->get_result();
    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
    $stmt->close();
    echo json_encode($messages);
}
?>