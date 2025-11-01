<?php
// File: /flexpoint/agendar_consulta.php (VERSÃO BRANCO E VERDE COM DIAS INDISPONÍVEIS)

require_once 'includes/session_manager.php';
require_once 'includes/db_connection.php';
require_once 'includes/functions.php';

checkUserType('paciente');
$paciente_id = $_SESSION['user_id'];
setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf8', 'portuguese');

// Descobrir qual é o fisioterapeuta deste paciente
$sql_fisio = "SELECT fisioterapeuta_id FROM fisioterapeuta_paciente_vinculo WHERE paciente_id = ?";
$stmt_fisio = $conn->prepare($sql_fisio);
$stmt_fisio->bind_param("i", $paciente_id);
$stmt_fisio->execute();
$result_fisio = $stmt_fisio->get_result();
if ($result_fisio->num_rows == 0) {
    die("Erro: Você não está vinculado a nenhum fisioterapeuta.");
}
$fisioterapeuta_id = $result_fisio->fetch_assoc()['fisioterapeuta_id'];
$stmt_fisio->close();

// Lógica para o calendário
$mes = isset($_GET['mes']) ? intval($_GET['mes']) : date('m');
$ano = isset($_GET['ano']) ? intval($_GET['ano']) : date('Y');
$primeiro_dia_mes = mktime(0, 0, 0, $mes, 1, $ano);
$dias_no_mes = date('t', $primeiro_dia_mes);
$dia_semana_primeiro_dia = date('N', $primeiro_dia_mes);
$nome_mes = ucfirst(strftime('%B', $primeiro_dia_mes));
$hoje = date('Y-m-d');

// Navegação entre meses
$mes_anterior = $mes - 1; $ano_anterior = $ano;
if ($mes_anterior == 0) { $mes_anterior = 12; $ano_anterior = $ano - 1; }
$mes_seguinte = $mes + 1; $ano_seguinte = $ano;
if ($mes_seguinte == 13) { $mes_seguinte = 1; $ano_seguinte = $ano + 1; }

// --- LÓGICA DE DISPONIBILIDADE ---
// 1. Buscar a disponibilidade semanal do fisioterapeuta
$disponibilidade_semanal = [];
$sql_disp = "SELECT dia_semana, TIME_TO_SEC(hora_inicio) as inicio_sec, TIME_TO_SEC(hora_fim) as fim_sec FROM disponibilidade WHERE fisioterapeuta_id = ?";
$stmt_disp = $conn->prepare($sql_disp);
$stmt_disp->bind_param("i", $fisioterapeuta_id);
$stmt_disp->execute();
$result_disp = $stmt_disp->get_result();
while ($row_disp = $result_disp->fetch_assoc()) {
    $total_slots = floor(($row_disp['fim_sec'] - $row_disp['inicio_sec']) / 3600); // Assumindo slots de 1h
    $disponibilidade_semanal[$row_disp['dia_semana']] = ['total_slots' => $total_slots];
}
$stmt_disp->close();

// 2. Buscar todas as consultas já agendadas para o mês atual
$consultas_agendadas = [];
$primeiro_dia_str = "$ano-$mes-01";
$ultimo_dia_str = "$ano-$mes-$dias_no_mes";
$sql_consultas = "SELECT DATE(data_hora) as dia, COUNT(id) as count FROM consultas WHERE fisioterapeuta_id = ? AND status IN ('agendada', 'pendente') AND DATE(data_hora) BETWEEN ? AND ? GROUP BY dia";
$stmt_consultas = $conn->prepare($sql_consultas);
$stmt_consultas->bind_param("iss", $fisioterapeuta_id, $primeiro_dia_str, $ultimo_dia_str);
$stmt_consultas->execute();
$result_consultas = $stmt_consultas->get_result();
while($row_consulta = $result_consultas->fetch_assoc()) {
    $consultas_agendadas[$row_consulta['dia']] = $row_consulta['count'];
}
$stmt_consultas->close();

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Consulta - FlexPoint</title>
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
                    <h1 class="text-lg font-semibold hidden sm:block text-slate-800">Agendar Consulta</h1>
                </div>
                
                 <div class="flex items-center space-x-5">
                     <div class="relative"><button id="user-menu-toggle" class="flex items-center space-x-2"><img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_nome']); ?>&background=10b981&color=ffffff&bold=true" alt="Avatar" class="w-9 h-9 rounded-full"></button><div id="user-menu-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl border border-slate-200 z-20 hidden"><div class="p-3 border-b border-slate-200"><p class="text-sm font-semibold text-slate-800"><?php echo htmlspecialchars($_SESSION['user_nome']); ?></p><p class="text-xs text-slate-500"><?php echo htmlspecialchars($_SESSION['user_tipo']); ?></p></div><a href="auth/logout.php" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 border-t border-slate-200">Sair</a></div></div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-slate-50">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-slate-800">Agendar Nova Consulta</h2>
                    <p class="text-slate-500">Selecione um dia e um horário disponíveis para sua próxima consulta.</p>
                </div>

                <div class="bg-white rounded-lg border border-slate-200 p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Calendário -->
                        <div class="lg:col-span-2">
                            <div class="flex items-center justify-between mb-4">
                                <a href="?mes=<?php echo $mes_anterior; ?>&ano=<?php echo $ano_anterior; ?>" class="p-2 rounded-full hover:bg-slate-100"><i data-lucide="chevron-left" class="w-5 h-5"></i></a>
                                <h3 class="text-lg font-semibold text-slate-800"><?php echo $nome_mes . ' ' . $ano; ?></h3>
                                <a href="?mes=<?php echo $mes_seguinte; ?>&ano=<?php echo $ano_seguinte; ?>" class="p-2 rounded-full hover:bg-slate-100"><i data-lucide="chevron-right" class="w-5 h-5"></i></a>
                            </div>
                            <div class="grid grid-cols-7 gap-1 text-center text-sm text-slate-500 mb-2">
                                <div>Seg</div><div>Ter</div><div>Qua</div><div>Qui</div><div>Sex</div><div>Sáb</div><div>Dom</div>
                            </div>
                            <div class="grid grid-cols-7 gap-1">
                                <?php for ($i = 1; $i < $dia_semana_primeiro_dia; $i++): ?><div class="day-cell-empty"></div><?php endfor; ?>
                                <?php for ($dia = 1; $dia <= $dias_no_mes; $dia++): ?>
                                    <?php
                                        $data_atual_loop = date('Y-m-d', mktime(0, 0, 0, $mes, $dia, $ano));
                                        $dia_semana_loop = date('N', mktime(0, 0, 0, $mes, $dia, $ano));
                                        if ($dia_semana_loop == 7) $dia_semana_loop = 0;

                                        $is_disabled = false;
                                        $classes = 'day-cell h-12 w-full rounded-lg transition-colors';
                                        $tooltip = '';

                                        if ($data_atual_loop < $hoje) {
                                            $is_disabled = true;
                                            $classes .= ' bg-slate-100 text-slate-400 cursor-not-allowed';
                                            $tooltip = 'Este dia já passou.';
                                        } else {
                                            $trabalha_no_dia = isset($disponibilidade_semanal[$dia_semana_loop]);
                                            if (!$trabalha_no_dia) {
                                                $is_disabled = true;
                                                $classes .= ' text-slate-400 cursor-not-allowed line-through';
                                                $tooltip = 'Sem horários neste dia.';
                                            } else {
                                                $total_slots_dia = $disponibilidade_semanal[$dia_semana_loop]['total_slots'];
                                                $slots_ocupados = $consultas_agendadas[$data_atual_loop] ?? 0;
                                                if ($slots_ocupados >= $total_slots_dia) {
                                                     $is_disabled = true;
                                                     $classes .= ' text-slate-400 cursor-not-allowed line-through';
                                                     $tooltip = 'Todos os horários preenchidos.';
                                                } else {
                                                     $classes .= ' text-slate-700 hover:bg-emerald-100 hover:text-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-400';
                                                }
                                            }
                                        }
                                    ?>
                                    <button class="<?php echo $classes; ?>" 
                                            data-date="<?php echo $data_atual_loop; ?>" 
                                            title="<?php echo $tooltip; ?>"
                                            <?php echo $is_disabled ? 'disabled' : ''; ?>>
                                        <?php echo $dia; ?>
                                    </button>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <!-- Horários Disponíveis -->
                        <div class="lg:col-span-1 border-l-0 md:border-l md:pl-6 border-slate-200">
                            <h3 class="font-semibold text-slate-800 mb-2">Horários para:</h3>
                            <p class="text-lg font-bold text-emerald-600 mb-4" id="selected-date-display">Selecione um dia</p>
                            <div id="available-slots" class="grid grid-cols-2 gap-2">
                                <p class="col-span-2 text-sm text-slate-500">Aguardando seleção de data...</p>
                            </div>
                            
                            <form action="auth/processa_agendamento.php" method="POST" id="booking-form" class="hidden mt-6">
                                <input type="hidden" name="fisioterapeuta_id" value="<?php echo $fisioterapeuta_id; ?>">
                                <input type="hidden" name="data_hora" id="form-data-hora">
                                <div class="bg-emerald-50 p-3 rounded-md text-center">
                                    <p class="text-sm text-emerald-800 font-medium" id="confirmation-text"></p>
                                </div>
                                <button type="submit" class="w-full mt-4 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700">Confirmar Agendamento</button>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
    const setupDropdown=(t,d)=>{const e=document.getElementById(t),o=document.getElementById(d);e&&o&&e.addEventListener("click",t=>{t.stopPropagation(),document.querySelectorAll('[id$="-dropdown"]').forEach(t=>{t.id!==d&&t.classList.add("hidden")}),o.classList.toggle("hidden")})};setupDropdown("user-menu-toggle","user-menu-dropdown");document.addEventListener("click",()=>{document.querySelectorAll('[id$="-dropdown"]').forEach(t=>t.classList.add("hidden"))});const menuToggle=document.getElementById("menu-toggle"),sidebar=document.getElementById("sidebar");menuToggle&&sidebar&&menuToggle.addEventListener("click",()=>sidebar.classList.toggle("-translate-x-full"));

    const dayCells = document.querySelectorAll('.day-cell');
    const slotsContainer = document.getElementById('available-slots');
    const selectedDateDisplay = document.getElementById('selected-date-display');
    const bookingForm = document.getElementById('booking-form');
    const formDataHora = document.getElementById('form-data-hora');
    const confirmationText = document.getElementById('confirmation-text');
    const fisioterapeutaId = <?php echo $fisioterapeuta_id; ?>;
    let selectedSlotButton = null;

    dayCells.forEach(cell => {
        if(cell.disabled) return;
        cell.addEventListener('click', function() {
            const selectedDate = this.dataset.date;
            
            dayCells.forEach(c => {
                if(!c.disabled) c.classList.remove('bg-emerald-600', 'text-white');
            });
            this.classList.add('bg-emerald-600', 'text-white');
            
            const [year, month, day] = selectedDate.split('-');
            const dateObj = new Date(year, month - 1, day);
            const formattedDate = dateObj.toLocaleDateString('pt-BR', { weekday: 'long', day: '2-digit', month: 'long' });
            selectedDateDisplay.textContent = formattedDate;

            slotsContainer.innerHTML = '<p class="col-span-2 text-sm text-slate-500">Verificando horários...</p>';
            bookingForm.classList.add('hidden');
            if(selectedSlotButton) selectedSlotButton.classList.remove('bg-emerald-600', 'text-white');
            selectedSlotButton = null;

            fetch(`api/horarios_disponiveis.php?date=${selectedDate}&fisio_id=${fisioterapeutaId}`)
                .then(response => response.json())
                .then(data => {
                    slotsContainer.innerHTML = '';
                    if (data.available_slots && data.available_slots.length > 0) {
                        data.available_slots.forEach(slot => {
                            const slotButton = document.createElement('button');
                            slotButton.type = 'button';
                            slotButton.className = 'slot-button p-2 border border-slate-300 rounded-md text-sm font-medium hover:bg-emerald-100 hover:border-emerald-400 transition-colors';
                            slotButton.textContent = slot;
                            slotButton.addEventListener('click', function() {
                                if (selectedSlotButton) {
                                    selectedSlotButton.classList.remove('bg-emerald-600', 'text-white', 'border-emerald-600');
                                }
                                this.classList.add('bg-emerald-600', 'text-white', 'border-emerald-600');
                                selectedSlotButton = this;

                                const fullDateTime = `${selectedDate} ${slot}`;
                                formDataHora.value = fullDateTime;
                                confirmationText.textContent = `Confirmar para ${day}/${month} às ${slot}?`;
                                bookingForm.classList.remove('hidden');
                            });
                            slotsContainer.appendChild(slotButton);
                        });
                    } else {
                        slotsContainer.innerHTML = '<p class="col-span-2 text-sm text-slate-500">Nenhum horário disponível para este dia.</p>';
                    }
                });
        });
    });
});
</script>
</body>
</html>

