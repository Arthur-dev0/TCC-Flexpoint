<?php
// File: /flexpoint/auth/processa_add_medicao.php (ROUTER-FRIENDLY)

require_once 'includes/session_manager.php';
require_once 'includes/db_connection.php';

checkUserType('fisioterapeuta');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validação básica dos dados recebidos
    if (!isset($_POST['paciente_id'], $_POST['articulacao'], $_POST['grau_maximo'])) {
        die("Dados do formulário em falta.");
    }

    $paciente_id = $_POST['paciente_id'];
    $fisioterapeuta_id = $_SESSION['user_id'];
    $articulacao = $_POST['articulacao'];
    $grau_maximo = $_POST['grau_maximo'];
    $grau_minimo = !empty($_POST['grau_minimo']) ? $_POST['grau_minimo'] : null;
    $observacoes = $_POST['observacoes'] ?? '';
    $data_hoje = date('Y-m-d');

    $conn->begin_transaction();
    try {
        // Passo 1: Verifica se já existe uma consulta para este paciente no dia de hoje.
        $sql_find_consulta = "SELECT id FROM consultas WHERE paciente_id = ? AND DATE(data_hora) = ?";
        $stmt_find = $conn->prepare($sql_find_consulta);
        $stmt_find->bind_param("is", $paciente_id, $data_hoje);
        $stmt_find->execute();
        $result_consulta = $stmt_find->get_result();
        
        $consulta_id = null;
        if ($result_consulta->num_rows > 0) {
            // Se existe, usa o ID da consulta existente.
            $consulta_id = $result_consulta->fetch_assoc()['id'];
        } else {
            // Se não existe, cria uma nova consulta para hoje com o status 'realizada'.
            $sql_new_consulta = "INSERT INTO consultas (paciente_id, fisioterapeuta_id, data_hora, status, observacoes_consulta) 
                                 VALUES (?, ?, NOW(), 'realizada', ?)";
            $stmt_new = $conn->prepare($sql_new_consulta);
            $stmt_new->bind_param("iis", $paciente_id, $fisioterapeuta_id, $observacoes);
            $stmt_new->execute();
            $consulta_id = $conn->insert_id; // Pega o ID da consulta que acabamos de criar.
            $stmt_new->close();
        }
        $stmt_find->close();

        // Passo 2: Insere a nova medição, associando-a à consulta.
        $sql_medicao = "INSERT INTO medicoes_adm (consulta_id, articulacao, grau_maximo, grau_minimo) VALUES (?, ?, ?, ?)";
        $stmt_medicao = $conn->prepare($sql_medicao);
        $stmt_medicao->bind_param("isdd", $consulta_id, $articulacao, $grau_maximo, $grau_minimo);
        $stmt_medicao->execute();
        $stmt_medicao->close();

        // Se tudo correu bem, confirma as alterações na base de dados.
        $conn->commit();
        header("Location: " . url('perfil-paciente/' . $paciente_id . '?status=medicao_success'));

    } catch (mysqli_sql_exception $exception) {
        // Se algo deu errado, desfaz todas as alterações.
        $conn->rollback();
        header("Location: " . url('perfil-paciente/' . $paciente_id . '?status=medicao_error'));
    }
    
    exit();
}
?>