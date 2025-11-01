<?php
// File: /flexpoint/auth/processa_add_paciente.php (ROUTER-FRIENDLY)

// Os caminhos agora são relativos à raiz do projeto (index.php)
require_once 'includes/session_manager.php';
require_once 'includes/db_connection.php';

checkUserType('fisioterapeuta');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_completo = $_POST['nome_completo'];
    $email = $_POST['email'];
    $fisioterapeuta_id = $_SESSION['user_id'];
    $senha_padrao = "flexpoint123";
    $senha_hash = password_hash($senha_padrao, PASSWORD_DEFAULT);

    $conn->begin_transaction();
    try {
        // Inserir o novo usuário paciente
        $sql_usuario = "INSERT INTO usuarios (nome_completo, email, senha, tipo_usuario) VALUES (?, ?, ?, 'paciente')";
        $stmt_usuario = $conn->prepare($sql_usuario);
        $stmt_usuario->bind_param("sss", $nome_completo, $email, $senha_hash);
        $stmt_usuario->execute();
        $paciente_id = $conn->insert_id;
        $stmt_usuario->close();

        // Vincular o paciente ao fisioterapeuta
        $sql_vinculo = "INSERT INTO fisioterapeuta_paciente_vinculo (fisioterapeuta_id, paciente_id) VALUES (?, ?)";
        $stmt_vinculo = $conn->prepare($sql_vinculo);
        $stmt_vinculo->bind_param("ii", $fisioterapeuta_id, $paciente_id);
        $stmt_vinculo->execute();
        $stmt_vinculo->close();

        $conn->commit();
        // Redireciona para a rota 'meus-pacientes' com um status de sucesso
        header("Location: " . url('meus-pacientes?status=add_success'));

    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        // Redireciona para a rota 'meus-pacientes' com um status de erro
        header("Location: " . url('meus-pacientes?status=add_error'));
    }
    exit();
}
?>
