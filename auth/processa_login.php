<?php
// File: /flexpoint/auth/processa_login.php (CAMINHO CORRIGIDO)

// O caminho agora é relativo ao index.php (a raiz), não a este ficheiro.
require_once 'includes/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT id, nome_completo, email, senha, tipo_usuario FROM usuarios WHERE email = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($senha, $user['senha'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nome'] = $user['nome_completo'];
                $_SESSION['user_tipo'] = $user['tipo_usuario'];

                header("Location: " . url('dashboard'));
                exit();
            }
        }
    }
    header("Location: " . url('login?error=1'));
    exit();
}

