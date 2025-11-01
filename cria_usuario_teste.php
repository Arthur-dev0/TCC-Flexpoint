<?php
// File: /flexpoint/cria_usuario_teste.php
// ATENÇÃO: Este é um script temporário apenas para desenvolvimento.
// Execute-o uma vez para criar os usuários e depois pode deletá-lo se quiser.

// Inclui nossa conexão com o banco de dados
require_once 'includes/db_connection.php';

echo '<pre>'; // Usado para formatar a saída e facilitar a leitura

// --- DADOS DO FISIOTERAPEUTA DE TESTE ---
$fisioterapeuta_email = "jose.fisio@flexpoint.com";
$fisioterapeuta_senha_plana = "senhaforte123"; // Senha que vamos usar para logar
$fisioterapeuta_nome = "Dr. José Almeida";

// --- DADOS DO PACIENTE DE TESTE ---
$paciente_email = "ana.silva@email.com";
$paciente_senha_plana = "paciente123"; // Senha que vamos usar para logar
$paciente_nome = "Ana Silva";

// --- LÓGICA DE CRIAÇÃO ---

// Criptografa as senhas usando o algoritmo padrão e seguro do PHP
$senha_hash_fisio = password_hash($fisioterapeuta_senha_plana, PASSWORD_DEFAULT);
$senha_hash_paciente = password_hash($paciente_senha_plana, PASSWORD_DEFAULT);

// SQL para inserir o fisioterapeuta (usando prepared statements para segurança)
$sql_fisio = "INSERT INTO usuarios (email, senha, nome_completo, tipo_usuario) VALUES (?, ?, ?, 'fisioterapeuta')";
$stmt_fisio = $conn->prepare($sql_fisio);
$stmt_fisio->bind_param("sss", $fisioterapeuta_email, $senha_hash_fisio, $fisioterapeuta_nome);

if ($stmt_fisio->execute()) {
    echo "Usuário Fisioterapeuta criado com sucesso!\n";
    echo "Email: " . $fisioterapeuta_email . "\n";
    echo "Senha: " . $fisioterapeuta_senha_plana . "\n";
    echo "----------------------------------------\n";
} else {
    echo "Erro ao criar fisioterapeuta: " . $stmt_fisio->error . "\n";
}

// SQL para inserir o paciente
$sql_paciente = "INSERT INTO usuarios (email, senha, nome_completo, tipo_usuario) VALUES (?, ?, ?, 'paciente')";
$stmt_paciente = $conn->prepare($sql_paciente);
$stmt_paciente->bind_param("sss", $paciente_email, $senha_hash_paciente, $paciente_nome);

if ($stmt_paciente->execute()) {
    echo "Usuário Paciente criado com sucesso!\n";
    echo "Email: " . $paciente_email . "\n";
    echo "Senha: " . $paciente_senha_plana . "\n";
} else {
    echo "Erro ao criar paciente: " . $stmt_paciente->error . "\n";
}

echo '</pre>';

// Fecha as conexões
$stmt_fisio->close();
$stmt_paciente->close();
$conn->close();
?>