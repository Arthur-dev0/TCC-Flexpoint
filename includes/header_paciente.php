<?php
// File: /flexpoint/includes/header_paciente.php

require_once 'db_connection.php';

$active_page = basename($_SERVER['PHP_SELF']);
$paciente_id = $_SESSION['user_id'];
$tem_mensagens_nao_lidas = false;

// Verifica se há alguma mensagem não lida para este paciente
$sql_check_msg = "SELECT id FROM mensagens_chat WHERE destinatario_id = ? AND status_leitura = 'nao_lida' LIMIT 1";
if ($stmt_check_msg = $conn->prepare($sql_check_msg)) {
    $stmt_check_msg->bind_param("i", $paciente_id);
    $stmt_check_msg->execute();
    if ($stmt_check_msg->get_result()->num_rows > 0) {
        $tem_mensagens_nao_lidas = true;
    }
    $stmt_check_msg->close();
}
?>
<header class="dashboard-header">
    <a href="index.php" class="header-logo">FlexPoint</a>
    <nav class="dashboard-nav">
        <a href="dashboard_paciente.php">Meu Progresso</a>
        <a href="meus_exercicios.php">Meus Exercícios</a>
        <a href="minhas_consultas.php">Minhas Consultas</a>
        <a href="chat.php" class="nav-link-chat">
            Mensagens
            <?php if ($tem_mensagens_nao_lidas): ?>
                <span class="notification-dot"></span>
            <?php endif; ?>
        </a>
    </nav>
    <div class="header-user-info">
        <span class="user-name">Olá, <?php echo htmlspecialchars($_SESSION['user_nome']); ?>!</span>
        <a href="auth/logout.php" class="btn-logout">Sair</a>
    </div>
</header>