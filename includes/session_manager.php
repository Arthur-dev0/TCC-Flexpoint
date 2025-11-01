<?php
// File: /flexpoint/includes/session_manager.php (CAMINHO CORRIGIDO)

// A sessão já é iniciada pelo index.php, então não precisamos de iniciar aqui.
// Esta verificação garante que não haja erros se o ficheiro for chamado noutro contexto.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verifica se a variável de sessão 'user_id' NÃO está definida.
if (!isset($_SESSION['user_id'])) {
    // Usa a função url() para o redirecionamento
    header("Location: " . url('login'));
    exit();
}

// Função para verificar o tipo de usuário.
function checkUserType($required_type) {
    if ($_SESSION['user_tipo'] !== $required_type) {
        // Redireciona para o dashboard ou exibe um erro
        header("Location: " . url('dashboard?error=access_denied'));
        // Ou: die("Acesso negado. Você não tem permissão para ver esta página.");
        exit();
    }
}
