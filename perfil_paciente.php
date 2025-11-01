<?php
// File: /flexpoint/perfil_paciente.php (CÓDIGO COMPLETO E FUNCIONAL)

require_once 'includes/session_manager.php';
require_once 'includes/db_connection.php';

checkUserType('fisioterapeuta');

// A variável $param1 é definida pelo router (index.php)
if (!isset($param1) || !is_numeric($param1)) {
    header("Location: " . url('meus-pacientes'));
    exit();
}
$paciente_id = $param1;
$fisioterapeuta_id = $_SESSION['user_id'];

// Verificação de Segurança
$sql_check = "SELECT id FROM fisioterapeuta_paciente_vinculo WHERE fisioterapeuta_id = ? AND paciente_id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("ii", $fisioterapeuta_id, $paciente_id);
$stmt_check->execute();
if ($stmt_check->get_result()->num_rows == 0) { die("Acesso negado."); }
$stmt_check->close();

// --- BUSCA DE DADOS ---
// 1. Dados do Paciente
$sql_paciente = "SELECT u.nome_completo, u.email FROM usuarios u WHERE u.id = ?";
$stmt_paciente = $conn->prepare($sql_paciente);
$stmt_paciente->bind_param("i", $paciente_id);
$stmt_paciente->execute();
$paciente = $stmt_paciente->get_result()->fetch_assoc();
$stmt_paciente->close();

// 2. Medições de ADM para o gráfico
$medicoes = [];
$sql_medicoes = "SELECT m.articulacao, m.grau_maximo, m.timestamp_medicao FROM medicoes_adm m JOIN consultas c ON m.consulta_id = c.id WHERE c.paciente_id = ? ORDER BY m.timestamp_medicao ASC";
$stmt_medicoes = $conn->prepare($sql_medicoes);
$stmt_medicoes->bind_param("i", $paciente_id);
$stmt_medicoes->execute();
$result_medicoes = $stmt_medicoes->get_result();
while ($row = $result_medicoes->fetch_assoc()) { $medicoes[] = $row; }
$stmt_medicoes->close();

$chart_data = ['cotovelo' => ['labels' => [], 'data' => []], 'joelho' => ['labels' => [], 'data' => []]];
foreach ($medicoes as $medicao) {
    $articulacao = $medicao['articulacao'];
    if (isset($chart_data[$articulacao])) {
        $chart_data[$articulacao]['labels'][] = date('d/m/Y', strtotime($medicao['timestamp_medicao']));
        $chart_data[$articulacao]['data'][] = $medicao['grau_maximo'];
    }
}
$chart_data_json = json_encode($chart_data);

// 3. Biblioteca de exercícios do fisioterapeuta
$biblioteca_exercicios = [];
$sql_biblioteca = "SELECT id, titulo_exercicio FROM biblioteca_exercicios WHERE fisioterapeuta_id = ?";
$stmt_biblioteca = $conn->prepare($sql_biblioteca);
$stmt_biblioteca->bind_param("i", $fisioterapeuta_id);
$stmt_biblioteca->execute();
$result_biblioteca = $stmt_biblioteca->get_result();
while ($row = $result_biblioteca->fetch_assoc()) { $biblioteca_exercicios[] = $row; }
$stmt_biblioteca->close();

// 4. Plano de exercícios ATUAL do paciente
$plano_exercicios_atual = [];
$sql_plano = "SELECT be.titulo_exercicio, pep.observacoes_fisioterapeuta, pep.data_atribuicao 
              FROM plano_exercicios_paciente pep 
              JOIN biblioteca_exercicios be ON pep.exercicio_id = be.id 
              WHERE pep.paciente_id = ? ORDER BY pep.data_atribuicao DESC";
$stmt_plano = $conn->prepare($sql_plano);
$stmt_plano->bind_param("i", $paciente_id);
$stmt_plano->execute();
$result_plano = $stmt_plano->get_result();
while ($row = $result_plano->fetch_assoc()) { $plano_exercicios_atual[] = $row; }
$stmt_plano->close();

// 5. Mensagens de status
$status_message = ''; $status_type = '';
if(isset($_GET['status'])) {
    switch ($_GET['status']) {
        case 'medicao_success': $status_message = 'Nova medição salva com sucesso!'; $status_type = 'success'; break;
        case 'medicao_error': $status_message = 'Erro ao salvar a medição.'; $status_type = 'error'; break;
        case 'assign_success': $status_message = 'Exercício atribuído ao paciente com sucesso!'; $status_type = 'success'; break;
        case 'assign_error': $status_message = 'Erro ao atribuir o exercício.'; $status_type = 'error'; break;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de <?= htmlspecialchars($paciente['nome_completo']) ?> - FlexPoint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; } 
        .btn-filter { padding: 0.25rem 0.75rem; border-radius: 0.5rem; font-weight: 500; font-size: 0.875rem; color: #475569; transition: all 0.2s; } 
        .btn-filter.active { background-color: #ffffff; color: #059669; box-shadow: 0 1px 3px 0 rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">
    <div class="flex h-screen">
        <?php include 'includes/sidebar_fisioterapeuta.php'; ?>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 flex-shrink-0">
                <div class="flex items-center">
                    <button id="menu-toggle" class="md:hidden mr-4 text-slate-600 hover:text-emerald-600"><i data-lucide="menu" class="w-6 h-6"></i></button>
                    <h1 class="text-lg font-semibold hidden sm:block text-slate-800">Perfil do Paciente</h1>
                </div>
                
                <div class="flex items-center space-x-5">
                    <div class="relative"><button id="user-menu-toggle" class="flex items-center space-x-2"><img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_nome']); ?>&background=10b981&color=ffffff&bold=true" alt="Avatar" class="w-9 h-9 rounded-full"></button><div id="user-menu-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl border border-slate-200 z-20 hidden"><div class="p-3 border-b border-slate-200"><p class="text-sm font-semibold text-slate-800"><?php echo htmlspecialchars($_SESSION['user_nome']); ?></p><p class="text-xs text-slate-500"><?php echo htmlspecialchars($_SESSION['user_tipo']); ?></p></div><a href="<?php echo url('logout'); ?>" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 border-t border-slate-200">Sair</a></div></div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-slate-50">
                <!-- Cabeçalho do Perfil -->
                <div class="flex items-center space-x-4 mb-6">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($paciente['nome_completo']) ?>&background=10b981&color=ffffff&bold=true&size=64" alt="Avatar" class="w-16 h-16 rounded-full">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800"><?= htmlspecialchars($paciente['nome_completo']) ?></h2>
                        <p class="text-slate-500">Acompanhamento clínico e progresso do paciente.</p>
                    </div>
                </div>

                 <!-- MENSAGEM DE STATUS -->
                <?php if ($status_message): ?>
                <div class="mb-6 p-4 rounded-md <?php echo $status_type == 'success' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800'; ?>">
                    <?php echo htmlspecialchars($status_message); ?>
                </div>
                <?php endif; ?>

                <!-- Seção de Medição e Gráfico -->
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mb-6">
                    <div class="lg:col-span-3 bg-white p-6 rounded-lg border border-slate-200">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-slate-800">Gráfico de Progresso (ADM Máxima)</h3>
                            <div id="chart-filters" class="flex space-x-1 bg-slate-100 p-1 rounded-lg">
                                <button class="btn-filter active" data-articulacao="cotovelo">Cotovelo</button>
                                <button class="btn-filter" data-articulacao="joelho">Joelho</button>
                            </div>
                        </div>
                        <div class="relative h-80"><canvas id="admChart" data-chart-data='<?= htmlspecialchars($chart_data_json, ENT_QUOTES, 'UTF-8') ?>'></canvas></div>
                    </div>
                    <div class="lg:col-span-2 bg-white p-6 rounded-lg border border-slate-200">
                        <h3 class="text-lg font-semibold text-slate-800 mb-4">Medição em Tempo Real</h3>
                        <div class="text-center bg-slate-100 p-6 rounded-lg mb-4">
                            <span id="live-angle-display" class="text-6xl font-bold text-slate-400">--.-°</span>
                            <p id="live-status-text" class="text-sm text-slate-500">Aguardando início da medição</p>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-center mb-4 text-sm">
                            <div><p class="text-slate-500">Mínimo</p><p id="min-angle-stat" class="font-bold text-lg">--°</p></div>
                            <div><p class="text-slate-500">Máximo</p><p id="max-angle-stat" class="font-bold text-lg">--°</p></div>
                        </div>
                        <div class="flex space-x-2">
                            <button id="start-measurement-btn" class="w-full flex items-center justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700"><i data-lucide="play" class="w-4 h-4 mr-2"></i>Iniciar</button>
                            <button id="stop-measurement-btn" class="w-full flex items-center justify-center py-2 px-4 border border-slate-300 shadow-sm text-sm font-medium rounded-md text-slate-700 bg-white hover:bg-slate-50" disabled><i data-lucide="stop-circle" class="w-4 h-4 mr-2"></i>Parar</button>
                        </div>
                    </div>
                </div>

                <!-- Seção de Registro e Plano de Exercícios -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-lg border border-slate-200">
                        <h3 class="text-lg font-semibold text-slate-800 mb-4">Registrar Sessão de Medição</h3>
                        <form action="<?= url('processa-add-medicao') ?>" method="POST" class="space-y-4">
                            <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="sm:col-span-1"><label for="articulacao" class="block text-sm font-medium text-slate-700">Articulação</label><select id="articulacao" name="articulacao" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm"><option value="cotovelo">Cotovelo</option><option value="joelho">Joelho</option></select></div>
                                <div class="sm:col-span-1"><label for="grau_max" class="block text-sm font-medium text-slate-700">Grau Máximo (°)</label><input type="number" step="0.1" id="grau_max" name="grau_maximo" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm"></div>
                                <div class="sm:col-span-1"><label for="grau_min" class="block text-sm font-medium text-slate-700">Grau Mínimo (°)</label><input type="number" step="0.1" id="grau_min" name="grau_minimo" class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm"></div>
                            </div>
                            <div><label for="obs" class="block text-sm font-medium text-slate-700">Observações da Sessão</label><textarea id="obs" name="observacoes" rows="3" class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm"></textarea></div>
                            <button type="submit" class="w-full py-2 px-4 text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700">Salvar Medição</button>
                        </form>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-slate-200">
                        <h3 class="text-lg font-semibold text-slate-800 mb-4">Atribuir Novo Exercício</h3>
                        <form action="<?= url('processa-assign-exercicio') ?>" method="POST" class="space-y-4">
                             <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">
                             <div><label for="exercicio_id" class="block text-sm font-medium text-slate-700">Exercício da Biblioteca</label><select name="exercicio_id" id="exercicio_id" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm"><option value="">-- Escolha um exercício --</option><?php foreach ($biblioteca_exercicios as $ex): ?><option value="<?= $ex['id'] ?>"><?= htmlspecialchars($ex['titulo_exercicio']) ?></option><?php endforeach; ?></select></div>
                             <div><label for="obs_fisio" class="block text-sm font-medium text-slate-700">Instruções Específicas</label><textarea name="observacoes_fisioterapeuta" id="obs_fisio" rows="3" class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm"></textarea></div>
                             <button type="submit" class="w-full py-2 px-4 text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700">Atribuir ao Paciente</button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
    const setupDropdown = (toggleId, dropdownId)=>{const t=document.getElementById(toggleId),d=document.getElementById(dropdownId);if(t&&d){t.addEventListener('click',e=>{e.stopPropagation();document.querySelectorAll('[id$="-dropdown"]').forEach(d=>{if(d.id!==dropdownId)d.classList.add('hidden')});d.classList.toggle('hidden')})}};
    setupDropdown('user-menu-toggle','user-menu-dropdown');
    document.addEventListener('click',()=>document.querySelectorAll('[id$="-dropdown"]').forEach(d=>d.classList.add('hidden')));
    const menuToggle=document.getElementById('menu-toggle'),sidebar=document.getElementById('sidebar');if(menuToggle&&sidebar)menuToggle.addEventListener('click',()=>sidebar.classList.toggle('-translate-x-full'));
    
    // Lógica do Gráfico
    const chartCtx = document.getElementById('admChart');
    if(chartCtx && chartCtx.dataset.chartData) {
        let allChartData = {};
        try { allChartData = JSON.parse(chartCtx.dataset.chartData || '{}'); } catch(e) { console.error(e); }
        const admChart = new Chart(chartCtx.getContext('2d'), {
            type: 'line', data: { labels: [], datasets: [{ label: 'ADM Máxima (°)', data: [], borderColor: '#10b981', backgroundColor: 'rgba(16, 185, 129, 0.1)', fill: true, tension: 0.4 }] },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: false, grid: { color: '#e2e8f0' } }, x: { grid: { display: false } } }, plugins: { legend: { display: false } } }
        });
        const updateChart = (articulacao) => {
            const data = allChartData[articulacao] || { labels: [], data: [] };
            admChart.data.labels = data.labels;
            admChart.data.datasets[0].data = data.data;
            admChart.update();
        };
        document.querySelectorAll('#chart-filters .btn-filter').forEach(button => {
            button.addEventListener('click', function() {
                document.querySelectorAll('#chart-filters .btn-filter').forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                updateChart(this.dataset.articulacao);
            });
        });
        updateChart('cotovelo'); // Inicia com o gráfico de cotovelo
    }

    // Lógica da Medição Automatizada
    const startBtn=document.getElementById('start-measurement-btn'),stopBtn=document.getElementById('stop-measurement-btn'),angleDisplay=document.getElementById('live-angle-display'),statusText=document.getElementById('live-status-text'),minStat=document.getElementById('min-angle-stat'),maxStat=document.getElementById('max-angle-stat'),grauMaxInput=document.getElementById('grau_max'),grauMinInput=document.getElementById('grau_min');
    let isMeasuring=false,interval,minAngle=180,maxAngle=0;
    const resetStats=()=>{minAngle=180;maxAngle=0;angleDisplay.textContent='--.-°';minStat.textContent='--°';maxStat.textContent='--°';grauMaxInput.value='';grauMinInput.value='';statusText.textContent='Aguardando início da medição';angleDisplay.classList.remove('text-emerald-500');angleDisplay.classList.add('text-slate-400');};
    const fetchAngle=async()=>{if(!isMeasuring)return;try{const r=await fetch('http://127.0.0.1:5000/data');if(!r.ok)throw new Error('Falha na conexão');const d=await r.json(),a=d.angle;angleDisplay.textContent=a.toFixed(1)+'°';if(a<minAngle){minAngle=a;minStat.textContent=a.toFixed(1)+'°'}if(a>maxAngle){maxAngle=a;maxStat.textContent=a.toFixed(1)+'°'}}catch(e){console.error(e);stopMeasurement();statusText.textContent='Erro de conexão';alert('Erro: Verifique se o script do simulador (simulator.py) está a correr.')}};
    const startMeasurement=()=>{resetStats();isMeasuring=true;startBtn.disabled=true;stopBtn.disabled=false;statusText.textContent='Medindo...';angleDisplay.classList.add('text-emerald-500');angleDisplay.classList.remove('text-slate-400');interval=setInterval(fetchAngle,100)};
    const stopMeasurement=()=>{isMeasuring=false;clearInterval(interval);startBtn.disabled=false;stopBtn.disabled=true;statusText.textContent='Medição pausada';angleDisplay.classList.remove('text-emerald-500');angleDisplay.classList.add('text-slate-400');if(maxAngle>0)grauMaxInput.value=maxAngle.toFixed(1);if(minAngle<180)grauMinInput.value=minAngle.toFixed(1)};
    startBtn.addEventListener('click',startMeasurement);stopBtn.addEventListener('click',stopMeasurement);
});
</script>
</body>
</html>

