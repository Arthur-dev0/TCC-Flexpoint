<?php
// File: /flexpoint/biblioteca_exercicios.php (VERSÃO BRANCO E VERDE)

require_once 'includes/session_manager.php';
require_once 'includes/db_connection.php';

checkUserType('fisioterapeuta');
$fisioterapeuta_id = $_SESSION['user_id'];

// Lógica para buscar os exercícios da biblioteca deste fisioterapeuta
$exercicios = [];
$sql = "SELECT id, titulo_exercicio, descricao, url_midia FROM biblioteca_exercicios WHERE fisioterapeuta_id = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $fisioterapeuta_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $exercicios[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca de Exercícios - FlexPoint</title>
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
                    <h1 class="text-lg font-semibold hidden sm:block text-slate-800">Biblioteca de Exercícios</h1>
                </div>
                
                <div class="flex items-center space-x-5">
                    <div class="relative"><button id="notifications-toggle" class="p-2 bg-slate-100 rounded-full hover:bg-slate-200 relative"><i data-lucide="bell" class="w-5 h-5 text-slate-600"></i><span class="absolute top-0 right-0 block h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white"></span></button><div id="notifications-dropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-slate-200 z-20 hidden"><div class="p-3 font-semibold text-sm border-b border-slate-200 text-slate-800">Notificações</div><a href="#" class="flex items-start px-4 py-3 hover:bg-slate-50"><i data-lucide="user-plus" class="w-4 h-4 mr-3 mt-1 text-green-500"></i><span class="text-sm text-slate-600"><strong>Novo agendamento</strong> de Ana Clara.</span></a></div></div>
                    <div class="relative"><button id="user-menu-toggle" class="flex items-center space-x-2"><img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_nome']); ?>&background=10b981&color=ffffff&bold=true" alt="Avatar" class="w-9 h-9 rounded-full"></button><div id="user-menu-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl border border-slate-200 z-20 hidden"><div class="p-3 border-b border-slate-200"><p class="text-sm font-semibold text-slate-800"><?php echo htmlspecialchars($_SESSION['user_nome']); ?></p><p class="text-xs text-slate-500"><?php echo htmlspecialchars($_SESSION['user_tipo']); ?></p></div><a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">Meu Perfil</a><a href="auth/logout.php" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 border-t border-slate-200">Sair</a></div></div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-slate-50">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-slate-800">Gerenciar Exercícios</h2>
                    <p class="text-slate-500">Crie e organize os exercícios para atribuir aos seus pacientes.</p>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Coluna para Adicionar Exercício -->
                    <div class="lg:col-span-1">
                        <div class="bg-white p-6 rounded-lg border border-slate-200">
                            <h3 class="text-lg font-semibold text-slate-800 mb-4">Adicionar Novo Exercício</h3>
                            <form action="auth/processa_add_exercicio.php" method="POST" class="space-y-4">
                                <div>
                                    <label for="titulo" class="block text-sm font-medium text-slate-700">Título do Exercício</label>
                                    <input type="text" id="titulo" name="titulo_exercicio" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                                </div>
                                <div>
                                    <label for="descricao" class="block text-sm font-medium text-slate-700">Descrição / Instruções</label>
                                    <textarea id="descricao" name="descricao" rows="5" class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"></textarea>
                                </div>
                                <div>
                                    <label for="url_midia" class="block text-sm font-medium text-slate-700">Link de Mídia (YouTube, etc.)</label>
                                    <input type="url" id="url_midia" name="url_midia" class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                                </div>
                                <button type="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                                    Adicionar à Biblioteca
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Coluna para Lista de Exercícios -->
                    <div class="lg:col-span-2">
                        <div class="bg-white p-6 rounded-lg border border-slate-200">
                            <h3 class="text-lg font-semibold text-slate-800 mb-4">Meus Exercícios Salvos</h3>
                            <div class="space-y-4">
                                <?php if (empty($exercicios)): ?>
                                    <p class="text-center py-10 text-slate-500">A sua biblioteca de exercícios está vazia.</p>
                                <?php else: ?>
                                    <?php foreach ($exercicios as $exercicio): ?>
                                        <div class="p-4 rounded-lg border border-slate-200">
                                            <h4 class="font-semibold text-slate-800"><?php echo htmlspecialchars($exercicio['titulo_exercicio']); ?></h4>
                                            <p class="text-sm text-slate-600 mt-1 mb-3"><?php echo nl2br(htmlspecialchars($exercicio['descricao'])); ?></p>
                                            <?php if (!empty($exercicio['url_midia'])): ?>
                                                <a href="<?php echo htmlspecialchars($exercicio['url_midia']); ?>" target="_blank" class="inline-flex items-center space-x-1 text-sm font-medium text-emerald-600 hover:text-emerald-800">
                                                    <i data-lucide="video" class="w-4 h-4"></i>
                                                    <span>Ver Mídia</span>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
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
        const setupDropdown=(t,d)=>{const e=document.getElementById(t),o=document.getElementById(d);e&&o&&e.addEventListener("click",t=>{t.stopPropagation(),document.querySelectorAll('[id$="-dropdown"]').forEach(t=>{t.id!==d&&t.classList.add("hidden")}),o.classList.toggle("hidden")})};setupDropdown("notifications-toggle","notifications-dropdown"),setupDropdown("user-menu-toggle","user-menu-dropdown"),document.addEventListener("click",()=>{document.querySelectorAll('[id$="-dropdown"]').forEach(t=>t.classList.add("hidden"))});const menuToggle=document.getElementById("menu-toggle"),sidebar=document.getElementById("sidebar");menuToggle&&sidebar&&menuToggle.addEventListener("click",()=>sidebar.classList.toggle("-translate-x-full"));
    });
    </script>
</body>
</html>
