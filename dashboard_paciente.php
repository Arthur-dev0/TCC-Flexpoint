<?php
// File: /flexpoint/dashboard_paciente.php (VERSÃO BRANCO E VERDE)

require_once 'includes/session_manager.php';
require_once 'includes/db_connection.php';

checkUserType('paciente');
$paciente_id = $_SESSION['user_id'];
setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf8', 'portuguese');

// VERIFICAÇÃO DE PERFIL COMPLETO
$sql_check = "SELECT id FROM dados_pacientes WHERE usuario_id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("i", $paciente_id);
$stmt_check->execute();
if ($stmt_check->get_result()->num_rows == 0) {
    header("Location: completar_perfil.php");
    exit();
}
$stmt_check->close();

// Buscar a próxima consulta agendada
$proxima_consulta = null;
$sql_consulta = "SELECT data_hora FROM consultas WHERE paciente_id = ? AND data_hora >= NOW() AND status = 'agendada' ORDER BY data_hora ASC LIMIT 1";
$stmt_consulta = $conn->prepare($sql_consulta);
$stmt_consulta->bind_param("i", $paciente_id);
$stmt_consulta->execute();
$result_consulta = $stmt_consulta->get_result();
if ($result_consulta->num_rows > 0) {
    $proxima_consulta = $result_consulta->fetch_assoc();
}
$stmt_consulta->close();

// Buscar as últimas 5 medições para o mini-gráfico
$medicoes_recentes = [];
$sql_medicoes = "SELECT grau_maximo, timestamp_medicao FROM medicoes_adm m JOIN consultas c ON m.consulta_id = c.id WHERE c.paciente_id = ? ORDER BY m.timestamp_medicao ASC LIMIT 5";
$stmt_medicoes = $conn->prepare($sql_medicoes);
$stmt_medicoes->bind_param("i", $paciente_id);
$stmt_medicoes->execute();
$result_medicoes = $stmt_medicoes->get_result();
while ($row = $result_medicoes->fetch_assoc()) {
    $medicoes_recentes[] = $row;
}
$stmt_medicoes->close();

$mini_chart_data = ['labels' => [], 'data' => []];
foreach ($medicoes_recentes as $medicao) {
    $mini_chart_data['labels'][] = date('d/m', strtotime($medicao['timestamp_medicao']));
    $mini_chart_data['data'][] = $medicao['grau_maximo'];
}

// Buscar os 2 últimos exercícios atribuídos
$exercicios_recentes = [];
$sql_exercicios = "SELECT be.titulo_exercicio FROM plano_exercicios_paciente pep JOIN biblioteca_exercicios be ON pep.exercicio_id = be.id WHERE pep.paciente_id = ? ORDER BY pep.data_atribuicao DESC LIMIT 2";
$stmt_exercicios = $conn->prepare($sql_exercicios);
$stmt_exercicios->bind_param("i", $paciente_id);
$stmt_exercicios->execute();
$result_exercicios = $stmt_exercicios->get_result();
while ($row = $result_exercicios->fetch_assoc()) {
    $exercicios_recentes[] = $row;
}
$stmt_exercicios->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Painel - FlexPoint</title>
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
                    <h1 class="text-lg font-semibold hidden sm:block text-slate-800">Meu Painel</h1>
                </div>
                
                <div class="flex items-center space-x-5">
                     <div class="relative"><button id="user-menu-toggle" class="flex items-center space-x-2"><img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_nome']); ?>&background=10b981&color=ffffff&bold=true" alt="Avatar" class="w-9 h-9 rounded-full"></button><div id="user-menu-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl border border-slate-200 z-20 hidden"><div class="p-3 border-b border-slate-200"><p class="text-sm font-semibold text-slate-800"><?php echo htmlspecialchars($_SESSION['user_nome']); ?></p><p class="text-xs text-slate-500"><?php echo htmlspecialchars($_SESSION['user_tipo']); ?></p></div><a href="auth/logout.php" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 border-t border-slate-200">Sair</a></div></div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-slate-50">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-slate-800">Bem-vindo(a) de volta, <?php echo htmlspecialchars(explode(' ', $_SESSION['user_nome'])[0]); ?>!</h2>
                    <p class="text-slate-500">Acompanhe a sua jornada de recuperação.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Widget: Próxima Consulta -->
                    <div class="bg-white p-5 rounded-lg border border-slate-200 flex items-center space-x-4">
                        <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center flex-shrink-0"><i data-lucide="calendar-check"></i></div>
                        <div>
                            <p class="text-sm text-slate-500">Próxima Consulta</p>
                            <?php if ($proxima_consulta): ?>
                                <p class="text-lg font-bold text-slate-800"><?php echo strftime('%a, %d/%m', strtotime($proxima_consulta['data_hora'])); ?> às <?php echo date('H:i', strtotime($proxima_consulta['data_hora'])); ?></p>
                            <?php else: ?>
                                <p class="text-md font-semibold text-slate-600">Nenhuma agendada</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Widget: Últimos Exercícios -->
                     <div class="bg-white p-5 rounded-lg border border-slate-200">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center flex-shrink-0"><i data-lucide="weight"></i></div>
                            <div>
                                <p class="text-sm text-slate-500">Últimos Exercícios</p>
                                <?php if (empty($exercicios_recentes)): ?>
                                    <p class="text-md font-semibold text-slate-600">Nenhum no seu plano</p>
                                <?php else: ?>
                                    <p class="text-lg font-bold text-slate-800 truncate"><?= htmlspecialchars($exercicios_recentes[0]['titulo_exercicio']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <a href="meus_exercicios.php" class="text-sm font-medium text-emerald-600 hover:underline mt-2 inline-block">Ver plano completo &rarr;</a>
                    </div>
                    
                    <!-- Widget: Progresso Recente -->
                    <div class="md:col-span-2 lg:col-span-1 bg-white p-5 rounded-lg border border-slate-200">
                         <h3 class="text-md font-semibold text-slate-800 mb-2">Progresso Recente (ADM)</h3>
                         <?php if (empty($medicoes_recentes)): ?>
                            <div class="flex items-center justify-center h-full"><p class="text-slate-500 text-sm">Sem dados de medição.</p></div>
                         <?php else: ?>
                            <div class="h-32">
                                <canvas id="miniAdmChart" data-chart-data='<?= json_encode($mini_chart_data) ?>'></canvas>
                            </div>
                         <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
    const setupDropdown=(t,d)=>{const e=document.getElementById(t),o=document.getElementById(d);e&&o&&e.addEventListener("click",t=>{t.stopPropagation(),document.querySelectorAll('[id$="-dropdown"]').forEach(t=>{t.id!==d&&t.classList.add("hidden")}),o.classList.toggle("hidden")})};setupDropdown("user-menu-toggle","user-menu-dropdown");document.addEventListener("click",()=>{document.querySelectorAll('[id$="-dropdown"]').forEach(t=>t.classList.add("hidden"))});const menuToggle=document.getElementById("menu-toggle"),sidebar=document.getElementById("sidebar");menuToggle&&sidebar&&menuToggle.addEventListener("click",()=>sidebar.classList.toggle("-translate-x-full"));
    
    const chartCanvas = document.getElementById('miniAdmChart');
    if (chartCanvas && chartCanvas.dataset.chartData) {
        try {
            const chartData = JSON.parse(chartCanvas.dataset.chartData);
            if (chartData.labels.length > 0) {
                const ctx = chartCanvas.getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: chartData.labels,
                        datasets: [{
                            label: 'ADM Máxima (°)',
                            data: chartData.data,
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            fill: true,
                            tension: 0.3,
                            pointRadius: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { display: false }, x: { display: false } },
                        plugins: { legend: { display: false }, tooltip: { enabled: true } }
                    }
                });
            }
        } catch(e) { console.error("Erro ao processar dados do gráfico:", e); }
    }
});
</script>
</body>
</html>
