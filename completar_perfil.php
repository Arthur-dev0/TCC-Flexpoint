<?php
// File: /flexpoint/completar_perfil.php (VERSÃO BRANCO E VERDE)

require_once 'includes/session_manager.php';
checkUserType('paciente');

// Lógica para buscar os dados existentes, caso o usuário volte a esta página
require_once 'includes/db_connection.php';
$paciente_id = $_SESSION['user_id'];
$dados_atuais = [];
$sql = "SELECT cpf, telefone, cep, endereco, bairro, cidade, estado FROM dados_pacientes WHERE usuario_id = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $paciente_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $dados_atuais = $result->fetch_assoc();
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete seu Perfil - FlexPoint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/imask"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; } </style>
</head>
<body class="bg-slate-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="w-full max-w-lg bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-emerald-600">FlexPoint</h1>
                <p class="text-slate-500 mt-2">Falta pouco! Complete seu cadastro para continuar.</p>
            </div>

            <form action="auth/processa_completar_perfil.php" method="POST" class="space-y-4">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="cpf" class="block text-sm font-medium text-slate-700">CPF</label>
                        <input type="text" id="cpf" name="cpf" value="<?= htmlspecialchars($dados_atuais['cpf'] ?? '') ?>" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label for="telefone" class="block text-sm font-medium text-slate-700">Celular</label>
                        <input type="text" id="telefone" name="telefone" value="<?= htmlspecialchars($dados_atuais['telefone'] ?? '') ?>" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                </div>

                <div>
                    <label for="cep" class="block text-sm font-medium text-slate-700">CEP</label>
                    <input type="text" id="cep" name="cep" value="<?= htmlspecialchars($dados_atuais['cep'] ?? '') ?>" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                </div>
                
                <div>
                    <label for="endereco" class="block text-sm font-medium text-slate-700">Endereço</label>
                    <input type="text" id="endereco" name="endereco" value="<?= htmlspecialchars($dados_atuais['endereco'] ?? '') ?>" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-1">
                        <label for="bairro" class="block text-sm font-medium text-slate-700">Bairro</label>
                        <input type="text" id="bairro" name="bairro" value="<?= htmlspecialchars($dados_atuais['bairro'] ?? '') ?>" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div class="sm:col-span-1">
                        <label for="cidade" class="block text-sm font-medium text-slate-700">Cidade</label>
                        <input type="text" id="cidade" name="cidade" value="<?= htmlspecialchars($dados_atuais['cidade'] ?? '') ?>" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                     <div class="sm:col-span-1">
                        <label for="estado" class="block text-sm font-medium text-slate-700">Estado</label>
                        <input type="text" id="estado" name="estado" value="<?= htmlspecialchars($dados_atuais['estado'] ?? '') ?>" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-200">
                    <div>
                        <label for="nova_senha" class="block text-sm font-medium text-slate-700">Crie uma Nova Senha</label>
                        <input type="password" id="nova_senha" name="nova_senha" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label for="confirma_senha" class="block text-sm font-medium text-slate-700">Confirme a Senha</label>
                        <input type="password" id="confirma_senha" name="confirma_senha" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                </div>

                <button type="submit" class="w-full inline-flex justify-center py-2.5 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                    Salvar e Continuar
                </button>
            </form>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
    const maskOptions = {
        cpf: { mask: '000.000.000-00' },
        telefone: { mask: '(00) 00000-0000' },
        cep: { mask: '00000-000' }
    };
    const cpfInput = document.getElementById('cpf');
    const telefoneInput = document.getElementById('telefone');
    const cepInput = document.getElementById('cep');

    if (cpfInput) IMask(cpfInput, maskOptions.cpf);
    if (telefoneInput) IMask(telefoneInput, maskOptions.telefone);
    const cepMask = cepInput ? IMask(cepInput, maskOptions.cep) : null;

    if (cepMask) {
        cepInput.addEventListener('blur', function() {
            const cep = cepMask.unmaskedValue;
            if (cep.length === 8) {
                fetch(`https://viacep.com.br/ws/${cep}/json/`)
                    .then(response => response.json())
                    .then(data => {
                        if (!data.erro) {
                            document.getElementById('endereco').value = data.logradouro;
                            document.getElementById('bairro').value = data.bairro;
                            document.getElementById('cidade').value = data.localidade;
                            document.getElementById('estado').value = data.uf;
                        } else {
                            alert('CEP não encontrado.');
                        }
                    })
                    .catch(error => console.error('Erro ao buscar CEP:', error));
            }
        });
    }
});
</script>
</body>
</html>
