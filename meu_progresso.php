<?php
require_once 'includes/session_manager.php';
require_once 'includes/db_connection.php';
require_once 'includes/functions.php';

checkUserType('paciente');
$paciente_id = $_SESSION['user_id'];
setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf8', 'portuguese');

// Get available articulations for the patient
$sql_articulacoes = "SELECT DISTINCT articulacao FROM medicoes_adm m JOIN consultas c ON m.consulta_id = c.id WHERE c.paciente_id = ? ORDER BY articulacao ASC";
$stmt_articulacoes = $conn->prepare($sql_articulacoes);
$stmt_articulacoes->bind_param("i", $paciente_id);
$stmt_articulacoes->execute();
$result_articulacoes = $stmt_articulacoes->get_result();
$articulacoes = [];
while ($row = $result_articulacoes->fetch_assoc()) {
    $articulacoes[] = $row['articulacao'];
}
$stmt_articulacoes->close();

// Get selected articulation
$selected_articulacao = isset($_GET['articulacao']) && in_array($_GET['articulacao'], $articulacoes) ? $_GET['articulacao'] : ($articulacoes[0] ?? null);

// Get data for the chart
$chart_data = ['labels' => [], 'max_data' => [], 'min_data' => []];
if ($selected_articulacao) {
    $sql_medicoes = "SELECT grau_maximo, grau_minimo, timestamp_medicao FROM medicoes_adm m JOIN consultas c ON m.consulta_id = c.id WHERE c.paciente_id = ? AND m.articulacao = ? ORDER BY m.timestamp_medicao ASC";
    $stmt_medicoes = $conn->prepare($sql_medicoes);
    $stmt_medicoes->bind_param("is", $paciente_id, $selected_articulacao);
    $stmt_medicoes->execute();
    $result_medicoes = $stmt_medicoes->get_result();
    while ($row = $result_medicoes->fetch_assoc()) {
        $chart_data['labels'][] = date('d/m/Y', strtotime($row['timestamp_medicao']));
        $chart_data['max_data'][] = $row['grau_maximo'];
        $chart_data['min_data'][] = $row['grau_minimo'];
    }
    $stmt_medicoes->close();
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Progresso - FlexPoint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                    <h1 class="text-lg font-semibold hidden sm:block text-slate-800">Meu Progresso</h1>
                </div>
                
                 <div class="flex items-center space-x-5">
                     <div class="relative"><button id="user-menu-toggle" class="flex items-center space-x-2"><img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_nome']); ?>&background=10b981&color=ffffff&bold=true" alt="Avatar" class="w-9 h-9 rounded-full"></button><div id="user-menu-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl border border-slate-200 z-20 hidden"><div class="p-3 border-b border-slate-200"><p class="text-sm font-semibold text-slate-800"><?php echo htmlspecialchars($_SESSION['user_nome']); ?></p><p class="text-xs text-slate-500"><?php echo htmlspecialchars($_SESSION['user_tipo']); ?></p></div><a href="auth/logout.php" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 border-t border-slate-200">Sair</a></div></div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-slate-50">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-slate-800">Evolução da Amplitude de Movimento (ADM)</h2>
                    <p class="text-slate-500">Acompanhe a evolução das suas medições ao longo do tempo.</p>
                </div>

                <div class="bg-white rounded-lg border border-slate-200 p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-slate-800">Gráfico de Progresso</h3>
                        <form action="meu_progresso.php" method="GET">
                            <select name="articulacao" onchange="this.form.submit()" class="rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                <?php if (empty($articulacoes)): ?>
                                    <option>Nenhuma medição encontrada</option>
                                <?php else: ?>
                                    <?php foreach ($articulacoes as $articulacao): ?>
                                        <option value="<?php echo $articulacao; ?>" <?php echo $selected_articulacao == $articulacao ? 'selected' : ''; ?>><?php echo ucfirst($articulacao); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </form>
                    </div>

                    <?php if ($selected_articulacao && !empty($chart_data['labels'])): ?>
                        <div class="h-96">
                            <canvas id="progressChart"></canvas>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-16">
                            <p class="text-slate-500">Não há dados de medição suficientes para exibir um gráfico para a articulação selecionada.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
    const setupDropdown=(t,d)=>{const e=document.getElementById(t),o=document.getElementById(d);e&&o&&e.addEventListener("click",t=>{t.stopPropagation(),document.querySelectorAll('[id$="-dropdown"]').forEach(t=>{t.id!==d&&t.classList.add("hidden")}),o.classList.toggle("hidden")})};setupDropdown("user-menu-toggle","user-menu-dropdown");document.addEventListener("click",()=>{document.querySelectorAll('[id$="-dropdown"]').forEach(t=>t.classList.add("hidden"))});const menuToggle=document.getElementById("menu-toggle"),sidebar=document.getElementById("sidebar");menuToggle&&sidebar&&menuToggle.addEventListener("click",()=>sidebar.classList.toggle("-translate-x-full"));

    const chartCanvas = document.getElementById('progressChart');
    if (chartCanvas) {
        const chartData = <?php echo json_encode($chart_data); ?>;
        const ctx = chartCanvas.getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'ADM Máxima (°)',
                        data: chartData.max_data,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: 'ADM Mínima (°)',
                        data: chartData.min_data,
                        borderColor: '#f43f5e',
                        backgroundColor: 'rgba(244, 63, 94, 0.1)',
                        fill: true,
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Graus (°)' }
                    }
                },
                plugins: {
                    legend: { position: 'top' },
                    tooltip: { mode: 'index', intersect: false }
                }
            }
        });
    }
});
</script>
</body>
</html>
