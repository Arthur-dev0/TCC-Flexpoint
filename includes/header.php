<?php
// File: /flexpoint/includes/header.php (VERSÃO CORRIGIDA)
// O link do chat foi corrigido para apontar para a página de pacientes,
// que é o ponto de partida para iniciar uma conversa.

require_once 'db_connection.php';

$active_page = basename($_SERVER['PHP_SELF']);
$fisioterapeuta_id = $_SESSION['user_id'];
$tem_mensagens_nao_lidas = false;

// Verifica se há alguma mensagem não lida para este fisioterapeuta
$sql_check_msg = "SELECT id FROM mensagens_chat WHERE destinatario_id = ? AND status_leitura = 'nao_lida' LIMIT 1";
if ($stmt_check_msg = $conn->prepare($sql_check_msg)) {
    $stmt_check_msg->bind_param("i", $fisioterapeuta_id);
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
        <a href="dashboard_fisioterapeuta.php">Painel</a>
        <a href="meus_pacientes.php" class="nav-link-chat">
            Meus Pacientes
            <?php if ($tem_mensagens_nao_lidas): ?>
                <span class="notification-dot"></span>
            <?php endif; ?>
        </a>
        <a href="minha_agenda.php">Agenda</a>
        <a href="biblioteca_exercicios.php">Exercícios</a>
    </nav>
    <div class="header-user-info">
        <span class="user-name">Olá, <?php echo htmlspecialchars($_SESSION['user_nome']); ?>!</span>
        <a href="auth/logout.php" class="btn-logout">Sair</a>
    </div>
</header>
