<?php
// File: /flexpoint/minhas_consultas.php (VERSÃO BRANCO E VERDE)

require_once 'includes/session_manager.php';
require_once 'includes/db_connection.php';

checkUserType('paciente');
$paciente_id = $_SESSION['user_id'];
setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf8', 'portuguese');

// Busca todas as consultas do paciente
$consultas = [];
$sql = "SELECT c.data_hora, c.status, u.nome_completo as nome_fisio
        FROM consultas c
        JOIN usuarios u ON c.fisioterapeuta_id = u.id
        WHERE c.paciente_id = ?
        ORDER BY c.data_hora DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $paciente_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $consultas[] = $row;
}
$stmt->close();

// Classes de estilo para os status
$status_classes = [
    'agendada' => 'bg-blue-100 text-blue-800',
    'realizada' => 'bg-emerald-100 text-emerald-800',
    'cancelada' => 'bg-red-100 text-red-800',
    'pendente' => 'bg-amber-100 text-amber-800'
];

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Consultas - FlexPoint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; } </style>
</head>
<body class="bg-slate-50 text-slate-800">
    <div class="flex h-screen">
        <?php include 'includes/sidebar_paciente.php'; ?>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 flex-shrink-0">
                <div class="flex items-center">
                    <button id="menu-toggle" class="md:hidden mr-4 text-slate-600 hover:text-emerald-600"><i data-lucide="menu" class="w-6 h-6"></i></button>
                    <h1 class="text-lg font-semibold hidden sm:block text-slate-800">Minhas Consultas</h1>
                </div>
                
                 <div class="flex items-center space-x-5">
                     <div class="relative"><button id="user-menu-toggle" class="flex items-center space-x-2"><img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_nome']); ?>&background=10b981&color=ffffff&bold=true" alt="Avatar" class="w-9 h-9 rounded-full"></button><div id="user-menu-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl border border-slate-200 z-20 hidden"><div class="p-3 border-b border-slate-200"><p class="text-sm font-semibold text-slate-800"><?php echo htmlspecialchars($_SESSION['user_nome']); ?></p><p class="text-xs text-slate-500"><?php echo htmlspecialchars($_SESSION['user_tipo']); ?></p></div><a href="auth/logout.php" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 border-t border-slate-200">Sair</a></div></div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-slate-50">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800">Histórico de Consultas</h2>
                        <p class="text-slate-500">Veja o status e os detalhes dos seus agendamentos.</p>
                    </div>
                    <a href="agendar_consulta.php" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-emerald-600 hover:bg-emerald-700">
                        <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                        Agendar Nova Consulta
                    </a>
                </div>

                <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-500">
                            <thead class="text-xs text-slate-700 uppercase bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Data e Hora</th>
                                    <th scope="col" class="px-6 py-3">Fisioterapeuta</th>
                                    <th scope="col" class="px-6 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($consultas)): ?>
                                    <tr class="bg-white"><td colspan="3" class="px-6 py-10 text-center text-slate-500">Nenhuma consulta encontrada.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($consultas as $consulta): ?>
                                        <tr class="bg-white border-b hover:bg-slate-50">
                                            <td class="px-6 py-4 font-medium text-slate-900 whitespace-nowrap">
                                                <?php echo ucfirst(strftime('%A, %d de %B de %Y às %H:%M', strtotime($consulta['data_hora']))); ?>
                                            </td>
                                            <td class="px-6 py-4">
                                                <?php echo htmlspecialchars($consulta['nome_fisio']); ?>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="px-2.5 py-0.5 text-xs font-medium rounded-full <?php echo $status_classes[strtolower($consulta['status'])] ?? 'bg-slate-100 text-slate-800'; ?>">
                                                    <?php echo ucfirst(htmlspecialchars($consulta['status'])); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
    const setupDropdown=(t,d)=>{const e=document.getElementById(t),o=document.getElementById(d);e&&o&&e.addEventListener("click",t=>{t.stopPropagation(),document.querySelectorAll('[id$="-dropdown"]').forEach(t=>{t.id!==d&&t.classList.add("hidden")}),o.classList.toggle("hidden")})};setupDropdown("user-menu-toggle","user-menu-dropdown");document.addEventListener("click",()=>{document.querySelectorAll('[id$="-dropdown"]').forEach(t=>t.classList.add("hidden"))});const menuToggle=document.getElementById("menu-toggle"),sidebar=document.getElementById("sidebar");menuToggle&&sidebar&&menuToggle.addEventListener("click",()=>sidebar.classList.toggle("-translate-x-full"));
});
</script>
</body>
</html>
