<?php
// File: /flexpoint/dashboard_fisioterapeuta.php (COMPLETO E FUNCIONAL)
require_once 'includes/session_manager.php';
require_once 'includes/db_connection.php';
checkUserType('fisioterapeuta');
$fisioterapeuta_id = $_SESSION['user_id'];
setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf8', 'portuguese');

// --- DADOS PARA OS CARDS ---
$proximas_consultas = [];
$sql_consultas = "SELECT c.data_hora, u.nome_completo as nome_paciente FROM consultas c JOIN usuarios u ON c.paciente_id = u.id WHERE c.fisioterapeuta_id = ? AND c.data_hora >= NOW() AND c.status = 'agendada' ORDER BY c.data_hora ASC LIMIT 3";
$stmt_consultas = $conn->prepare($sql_consultas);
$stmt_consultas->bind_param("i", $fisioterapeuta_id);
$stmt_consultas->execute();
$result_consultas = $stmt_consultas->get_result();
while ($row = $result_consultas->fetch_assoc()) { $proximas_consultas[] = $row; }
$stmt_consultas->close();

$pacientes_recentes = [];
$sql_pacientes = "SELECT u.id, u.nome_completo, u.email, u.data_cadastro FROM usuarios u JOIN fisioterapeuta_paciente_vinculo v ON u.id = v.paciente_id WHERE v.fisioterapeuta_id = ? ORDER BY u.data_cadastro DESC LIMIT 5";
$stmt_pacientes = $conn->prepare($sql_pacientes);
$stmt_pacientes->bind_param("i", $fisioterapeuta_id);
$stmt_pacientes->execute();
$result_pacientes = $stmt_pacientes->get_result();
while ($row = $result_pacientes->fetch_assoc()) { $pacientes_recentes[] = $row; }
$stmt_pacientes->close();

// --- DADOS PARA O GRÁFICO DE ATIVIDADE MENSAL ---
$sql_atividade = "SELECT MONTH(data_hora) as mes, COUNT(id) as total 
                  FROM consultas 
                  WHERE fisioterapeuta_id = ? AND YEAR(data_hora) = YEAR(CURDATE()) AND status = 'realizada'
                  GROUP BY MONTH(data_hora) ORDER BY mes ASC";
$stmt_atividade = $conn->prepare($sql_atividade);
$stmt_atividade->bind_param("i", $fisioterapeuta_id);
$stmt_atividade->execute();
$result_atividade = $stmt_atividade->get_result();
$atividade_raw = [];
while ($row = $result_atividade->fetch_assoc()) {
    $atividade_raw[$row['mes']] = $row['total'];
}
$stmt_atividade->close();

$meses_chart = [];
$dados_atividade = [];
for ($i = 1; $i <= 12; $i++) {
    $meses_chart[] = ucfirst(strftime('%b', mktime(0, 0, 0, $i, 1)));
    $dados_atividade[] = $atividade_raw[$i] ?? 0;
}
$chart_data_json = json_encode(['labels' => $meses_chart, 'data' => $dados_atividade]);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FlexPoint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                    <h1 class="text-lg font-semibold hidden sm:block text-slate-800">Dashboard</h1>
                </div>
                
                <div class="flex items-center space-x-5">
                    <div class="relative">
                        <button id="notifications-toggle" class="p-2 bg-slate-100 rounded-full hover:bg-slate-200 relative"><i data-lucide="bell" class="w-5 h-5 text-slate-600"></i><span class="absolute top-0 right-0 block h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white"></span></button>
                        <div id="notifications-dropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-slate-200 z-20 hidden">
                            <div class="p-3 font-semibold text-sm border-b border-slate-200 text-slate-800">Notificações</div>
                            <a href="#" class="flex items-start px-4 py-3 hover:bg-slate-50"><i data-lucide="user-plus" class="w-4 h-4 mr-3 mt-1 text-green-500"></i><span class="text-sm text-slate-600"><strong>Novo agendamento</strong> de Ana Clara.</span></a>
                        </div>
                    </div>
                    <div class="relative">
                        <button id="user-menu-toggle" class="flex items-center space-x-2"><img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_nome']); ?>&background=10b981&color=ffffff&bold=true" alt="Avatar" class="w-9 h-9 rounded-full"></button>
                        <div id="user-menu-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl border border-slate-200 z-20 hidden">
                            <div class="p-3 border-b border-slate-200"><p class="text-sm font-semibold text-slate-800"><?php echo htmlspecialchars($_SESSION['user_nome']); ?></p><p class="text-xs text-slate-500"><?php echo htmlspecialchars($_SESSION['user_tipo']); ?></p></div>
                            <a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">Meu Perfil</a>
                            <a href="<?php echo url('logout'); ?>" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 border-t border-slate-200">Sair</a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-slate-50">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Coluna Principal -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Gráfico de Atividade -->
                        <div class="bg-white p-5 rounded-lg border border-slate-200">
                             <h3 class="text-lg font-semibold text-slate-800 mb-4">Atividade Anual (Consultas Realizadas)</h3>
                             <div class="relative h-72">
                                <canvas id="activityChart" data-chart-data='<?php echo htmlspecialchars($chart_data_json, ENT_QUOTES, 'UTF-8'); ?>'></canvas>
                             </div>
                        </div>
                        <!-- Tabela de Pacientes Recentes -->
                        <div class="bg-white p-5 rounded-lg border border-slate-200">
                             <h3 class="text-lg font-semibold text-slate-800 mb-4">Pacientes Recentes</h3>
                             <div class="overflow-x-auto">
                                <table class="w-full text-sm text-left">
                                    <thead class="text-xs text-slate-500 uppercase bg-slate-100">
                                        <tr>
                                            <th class="px-6 py-3">Nome</th>
                                            <th class="px-6 py-3">Email</th>
                                            <th class="px-6 py-3">Data de Cadastro</th>
                                            <th class="px-6 py-3 text-center">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200">
                                        <?php if (empty($pacientes_recentes)): ?>
                                            <tr><td colspan="4" class="text-center py-10 text-slate-500">Nenhum paciente encontrado.</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($pacientes_recentes as $p): ?>
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-6 py-4 font-medium text-slate-900"><?= htmlspecialchars($p['nome_completo']) ?></td>
                                                <td class="px-6 py-4 text-slate-600"><?= htmlspecialchars($p['email']) ?></td>
                                                <td class="px-6 py-4 text-slate-600"><?= date('d/m/Y', strtotime($p['data_cadastro'])) ?></td>
                                                <td class="px-6 py-4 text-center">
                                                    <a href="<?= url('perfil-paciente/' . $p['id']) ?>" class="text-emerald-600 hover:text-emerald-800" title="Ver Perfil"><i data-lucide="eye"></i></a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                             </div>
                        </div>
                    </div>
                    <!-- Coluna Lateral -->
                    <div class="lg:col-span-1 space-y-6">
                        <div class="bg-white p-5 rounded-lg border border-slate-200">
                            <div class="flex items-center space-x-4 mb-4"><div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center"><i data-lucide="calendar" class="text-emerald-600"></i></div><div><p class="text-lg font-semibold">Próximas Consultas</p></div></div>
                            <?php if(empty($proximas_consultas)): ?><p class="text-sm text-slate-500 mt-2">Nenhuma consulta futura.</p><?php else: ?><ul class="space-y-3"><?php foreach ($proximas_consultas as $c): ?><li class="text-sm"><p class="font-medium text-slate-700"><?= htmlspecialchars($c['nome_paciente']) ?></p><p class="text-slate-500"><?= ucfirst(strftime('%A, %d/%m às %H:%M', strtotime($c['data_hora']))) ?></p></li><?php endforeach; ?></ul><?php endif; ?>
                            <a href="<?= url('minha-agenda') ?>" class="mt-4 inline-block text-sm font-semibold text-emerald-600 hover:underline">Ver agenda completa &rarr;</a>
                        </div>
                        <div class="bg-white p-5 rounded-lg border border-slate-200">
                            <div class="flex items-center space-x-4 mb-4"><div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center"><i data-lucide="bell-ring" class="text-amber-600"></i></div><div><p class="text-lg font-semibold">Alertas</p></div></div>
                            <div class="text-center text-slate-500 py-6"><p class="text-sm">Nenhuma notificação nova.</p></div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
        const setupDropdown = (toggleId, dropdownId) => {
            const toggle = document.getElementById(toggleId), dropdown = document.getElementById(dropdownId);
            if(toggle && dropdown) {
                toggle.addEventListener('click', e => {
                    e.stopPropagation();
                    document.querySelectorAll('[id$="-dropdown"]').forEach(d => { if (d.id !== dropdownId) d.classList.add('hidden') });
                    dropdown.classList.toggle('hidden');
                });
            }
        };
        setupDropdown('notifications-toggle', 'notifications-dropdown');
        setupDropdown('user-menu-toggle', 'user-menu-dropdown');
        document.addEventListener('click', () => document.querySelectorAll('[id$="-dropdown"]').forEach(d => d.classList.add('hidden')));

        const menuToggle = document.getElementById('menu-toggle'), sidebar = document.getElementById('sidebar');
        if (menuToggle && sidebar) menuToggle.addEventListener('click', () => sidebar.classList.toggle('-translate-x-full'));

        const activityChartCtx = document.getElementById('activityChart');
        if (activityChartCtx && activityChartCtx.dataset.chartData) {
            let chartData = { labels: [], data: [] };
            try {
                chartData = JSON.parse(activityChartCtx.dataset.chartData);
            } catch (e) { console.error("Erro ao processar dados do gráfico:", e); }
            
            const myChart = new Chart(activityChartCtx, {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Consultas Realizadas',
                        data: chartData.data,
                        backgroundColor: 'rgba(16, 185, 129, 0.6)',
                        borderColor: 'rgba(5, 150, 105, 1)',
                        borderWidth: 2,
                        borderRadius: 4,
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { color: '#475569', precision: 0 } }, x: { grid: { display: false }, ticks: { color: '#475569' } } }
                }
            });
        }
    });
    </script>
</body>
</html>