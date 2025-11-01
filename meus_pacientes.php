<?php
// File: /flexpoint/meus_pacientes.php (COM MENSAGENS DE FEEDBACK)

require_once 'includes/session_manager.php';
require_once 'includes/db_connection.php';
checkUserType('fisioterapeuta');
$fisioterapeuta_id = $_SESSION['user_id'];

// Lógica para buscar os pacientes
$pacientes = [];
$sql = "SELECT u.id, u.nome_completo, u.email, u.data_cadastro 
        FROM usuarios u
        JOIN fisioterapeuta_paciente_vinculo v ON u.id = v.paciente_id
        WHERE v.fisioterapeuta_id = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $fisioterapeuta_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $pacientes[] = $row;
    }
    $stmt->close();
}

// Lógica para as mensagens de status
$status_message = '';
$status_type = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'add_success') {
        $status_message = 'Novo paciente adicionado com sucesso!';
        $status_type = 'success';
    } elseif ($_GET['status'] == 'add_error') {
        $status_message = 'Erro ao adicionar paciente. O e-mail pode já estar em uso.';
        $status_type = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Pacientes - FlexPoint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; } </style>
</head>
<body class="bg-slate-50 text-slate-800">
    <div class="flex h-screen">
        <?php include 'includes/sidebar_fisioterapeuta.php'; ?>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 flex-shrink-0">
                <div class="flex items-center">
                    <button id="menu-toggle" class="md:hidden mr-4 text-slate-600 hover:text-emerald-600"><i data-lucide="menu" class="w-6 h-6"></i></button>
                    <h1 class="text-lg font-semibold hidden sm:block text-slate-800">Meus Pacientes</h1>
                </div>
                
                <div class="flex items-center space-x-5">
                    <div class="relative"><button id="notifications-toggle" class="p-2 bg-slate-100 rounded-full hover:bg-slate-200 relative"><i data-lucide="bell" class="w-5 h-5 text-slate-600"></i><span class="absolute top-0 right-0 block h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white"></span></button><div id="notifications-dropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-slate-200 z-20 hidden"><div class="p-3 font-semibold text-sm border-b border-slate-200 text-slate-800">Notificações</div><a href="#" class="flex items-start px-4 py-3 hover:bg-slate-50"><i data-lucide="user-plus" class="w-4 h-4 mr-3 mt-1 text-green-500"></i><span class="text-sm text-slate-600"><strong>Novo agendamento</strong> de Ana Clara.</span></a></div></div>
                    <div class="relative"><button id="user-menu-toggle" class="flex items-center space-x-2"><img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_nome']); ?>&background=10b981&color=ffffff&bold=true" alt="Avatar" class="w-9 h-9 rounded-full"></button><div id="user-menu-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl border border-slate-200 z-20 hidden"><div class="p-3 border-b border-slate-200"><p class="text-sm font-semibold text-slate-800"><?php echo htmlspecialchars($_SESSION['user_nome']); ?></p><p class="text-xs text-slate-500"><?php echo htmlspecialchars($_SESSION['user_tipo']); ?></p></div><a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">Meu Perfil</a><a href="<?php echo url('logout'); ?>" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 border-t border-slate-200">Sair</a></div></div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-slate-50">
                <!-- ÁREA DE MENSAGEM DE STATUS -->
                <?php if ($status_message): ?>
                <div class="mb-6 p-4 rounded-md <?php echo $status_type == 'success' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800'; ?>">
                    <?php echo htmlspecialchars($status_message); ?>
                </div>
                <?php endif; ?>

                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-slate-800">Gerenciar Pacientes</h2>
                    <p class="text-slate-500">Adicione novos pacientes e visualize os perfis existentes.</p>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Coluna para Adicionar Paciente -->
                    <div class="lg:col-span-1">
                        <div class="bg-white p-6 rounded-lg border border-slate-200">
                            <h3 class="text-lg font-semibold text-slate-800 mb-4">Adicionar Novo Paciente</h3>
                            <form action="<?php echo url('processa-add-paciente'); ?>" method="POST" class="space-y-4">
                                <div><label for="nome_completo" class="block text-sm font-medium text-slate-700">Nome Completo</label><input type="text" id="nome_completo" name="nome_completo" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"></div>
                                <div><label for="email" class="block text-sm font-medium text-slate-700">E-mail</label><input type="email" id="email" name="email" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"></div>
                                <p class="text-xs text-slate-500">Uma senha padrão <strong>(flexpoint123)</strong> será criada. O paciente deverá alterá-la no primeiro acesso.</p>
                                <button type="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700">Adicionar Paciente</button>
                            </form>
                        </div>
                    </div>

                    <!-- Coluna para Lista de Pacientes -->
                    <div class="lg:col-span-2">
                        <div class="bg-white p-6 rounded-lg border border-slate-200">
                            <h3 class="text-lg font-semibold text-slate-800 mb-4">Lista de Pacientes</h3>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm text-left"><thead class="text-xs text-slate-500 uppercase bg-slate-100"><tr><th class="px-6 py-3">Nome</th><th class="px-6 py-3">Email</th><th class="px-6 py-3">Membro Desde</th><th class="px-6 py-3 text-center">Ações</th></tr></thead>
                                    <tbody class="divide-y divide-slate-200">
                                        <?php if (empty($pacientes)): ?>
                                            <tr><td colspan="4" class="text-center py-10 text-slate-500">Você ainda não tem pacientes cadastrados.</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($pacientes as $paciente): ?>
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-6 py-4 font-medium text-slate-900"><?php echo htmlspecialchars($paciente['nome_completo']); ?></td>
                                                <td class="px-6 py-4 text-slate-600"><?php echo htmlspecialchars($paciente['email']); ?></td>
                                                <td class="px-6 py-4 text-slate-600"><?php echo date('d/m/Y', strtotime($paciente['data_cadastro'])); ?></td>
                                                <td class="px-6 py-4 text-center">
                                                    <div class="flex items-center justify-center space-x-4">
                                                        <a href="<?php echo url('perfil-paciente/' . $paciente['id']); ?>" class="text-emerald-600 hover:text-emerald-800 flex items-center space-x-1 text-xs font-semibold" title="Ver Perfil"><i data-lucide="eye" class="w-4 h-4"></i><span>Perfil</span></a>
                                                        <a href="<?php echo url('chat/' . $paciente['id']); ?>" class="text-sky-600 hover:text-sky-800 flex items-center space-x-1 text-xs font-semibold" title="Iniciar Chat"><i data-lucide="message-square" class="w-4 h-4"></i><span>Chat</span></a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
        const setupDropdown=(t,d)=>{const e=document.getElementById(t),o=document.getElementById(d);e&&o&&e.addEventListener("click",t=>{t.stopPropagation(),document.querySelectorAll('[id$="-dropdown"]').forEach(t=>{t.id!==d&&t.classList.add("hidden")}),o.classList.toggle("hidden")})};setupDropdown("notifications-toggle","notifications-dropdown"),setupDropdown("user-menu-toggle","user-menu-dropdown"),document.addEventListener("click",()=>document.querySelectorAll('[id$="-dropdown"]').forEach(t=>t.classList.add("hidden")));const menuToggle=document.getElementById("menu-toggle"),sidebar=document.getElementById("sidebar");menuToggle&&sidebar&&menuToggle.addEventListener("click",()=>sidebar.classList.toggle("-translate-x-full"));
    });
    </script>
</body>
</html>

