<?php
// File: /flexpoint/minha_agenda.php (VERSÃO BRANCO E VERDE)

require_once 'includes/session_manager.php';
require_once 'includes/db_connection.php';

setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf8', 'portuguese');
checkUserType('fisioterapeuta');
$fisioterapeuta_id = $_SESSION['user_id'];

// Busca a disponibilidade atual do fisioterapeuta
$disponibilidade_atual = [];
$sql_disp = "SELECT dia_semana, hora_inicio, hora_fim FROM disponibilidade WHERE fisioterapeuta_id = ?";
$stmt_disp = $conn->prepare($sql_disp);
$stmt_disp->bind_param("i", $fisioterapeuta_id);
$stmt_disp->execute();
$result_disp = $stmt_disp->get_result();
while ($row_disp = $result_disp->fetch_assoc()) {
    $disponibilidade_atual[$row_disp['dia_semana']] = $row_disp;
}
$stmt_disp->close();

// Busca TODAS as consultas futuras (agendadas e pendentes)
$consultas_futuras = [];
$sql_consultas = "SELECT c.id, c.data_hora, c.status, u.nome_completo as nome_paciente
                  FROM consultas c JOIN usuarios u ON c.paciente_id = u.id
                  WHERE c.fisioterapeuta_id = ? AND c.data_hora >= NOW() AND c.status IN ('agendada', 'pendente')
                  ORDER BY c.data_hora ASC";
$stmt_consultas = $conn->prepare($sql_consultas);
$stmt_consultas->bind_param("i", $fisioterapeuta_id);
$stmt_consultas->execute();
$result_consultas = $stmt_consultas->get_result();
while ($row_consulta = $result_consultas->fetch_assoc()) {
    $consultas_futuras[] = $row_consulta;
}
$stmt_consultas->close();

$dias_semana = [
    1 => 'Segunda-feira', 2 => 'Terça-feira', 3 => 'Quarta-feira',
    4 => 'Quinta-feira', 5 => 'Sexta-feira', 6 => 'Sábado', 0 => 'Domingo'
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Agenda - FlexPoint</title>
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
                    <h1 class="text-lg font-semibold hidden sm:block text-slate-800">Minha Agenda</h1>
                </div>
                
                <div class="flex items-center space-x-5">
                    <div class="relative"><button id="notifications-toggle" class="p-2 bg-slate-100 rounded-full hover:bg-slate-200 relative"><i data-lucide="bell" class="w-5 h-5 text-slate-600"></i><span class="absolute top-0 right-0 block h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white"></span></button><div id="notifications-dropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-slate-200 z-20 hidden"><div class="p-3 font-semibold text-sm border-b border-slate-200 text-slate-800">Notificações</div><a href="#" class="flex items-start px-4 py-3 hover:bg-slate-50"><i data-lucide="user-plus" class="w-4 h-4 mr-3 mt-1 text-green-500"></i><span class="text-sm text-slate-600"><strong>Novo agendamento</strong> de Ana Clara.</span></a></div></div>
                    <div class="relative"><button id="user-menu-toggle" class="flex items-center space-x-2"><img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_nome']); ?>&background=10b981&color=ffffff&bold=true" alt="Avatar" class="w-9 h-9 rounded-full"></button><div id="user-menu-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl border border-slate-200 z-20 hidden"><div class="p-3 border-b border-slate-200"><p class="text-sm font-semibold text-slate-800"><?php echo htmlspecialchars($_SESSION['user_nome']); ?></p><p class="text-xs text-slate-500"><?php echo htmlspecialchars($_SESSION['user_tipo']); ?></p></div><a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">Meu Perfil</a><a href="auth/logout.php" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 border-t border-slate-200">Sair</a></div></div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-slate-50">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-slate-800">Gerenciar Agenda</h2>
                    <p class="text-slate-500">Visualize seus compromissos e defina sua disponibilidade.</p>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Coluna de Próximas Consultas -->
                    <div class="bg-white p-6 rounded-lg border border-slate-200">
                        <h3 class="text-lg font-semibold text-slate-800 mb-4">Próximas Consultas</h3>
                        <div class="space-y-4">
                            <?php if (empty($consultas_futuras)): ?>
                                <p class="text-center py-10 text-slate-500">Nenhuma consulta futura agendada.</p>
                            <?php else: ?>
                                <?php foreach ($consultas_futuras as $consulta): ?>
                                    <div class="flex items-center space-x-4 p-4 rounded-lg border border-slate-200">
                                        <div class="text-center w-16 flex-shrink-0">
                                            <p class="text-sm font-semibold text-emerald-600 uppercase"><?php echo strftime('%b', strtotime($consulta['data_hora'])); ?></p>
                                            <p class="text-2xl font-bold text-slate-800"><?php echo date('d', strtotime($consulta['data_hora'])); ?></p>
                                        </div>
                                        <div class="flex-grow">
                                            <p class="font-semibold text-slate-900"><?php echo htmlspecialchars($consulta['nome_paciente']); ?></p>
                                            <p class="text-sm text-slate-500"><?php echo strftime('%A, %H:%M', strtotime($consulta['data_hora'])); ?></p>
                                        </div>
                                        <?php if ($consulta['status'] == 'pendente'): ?>
                                            <form action="auth/processa_confirmacao.php" method="POST">
                                                <input type="hidden" name="consulta_id" value="<?php echo $consulta['id']; ?>">
                                                <button type="submit" class="px-3 py-1.5 text-xs font-semibold text-white bg-amber-500 rounded-full hover:bg-amber-600 flex items-center space-x-1">
                                                    <i data-lucide="check" class="w-3 h-3"></i>
                                                    <span>Confirmar</span>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                             <span class="px-3 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-800">Agendada</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Coluna para Definir Disponibilidade -->
                    <div class="bg-white p-6 rounded-lg border border-slate-200">
                        <h3 class="text-lg font-semibold text-slate-800 mb-4">Definir Disponibilidade Semanal</h3>
                        <form action="auth/processa_agenda.php" method="POST">
                            <div class="space-y-4">
                                <?php foreach ($dias_semana as $num_dia => $nome_dia): ?>
                                    <?php
                                        $checked = isset($disponibilidade_atual[$num_dia]);
                                        $hora_inicio = $disponibilidade_atual[$num_dia]['hora_inicio'] ?? '09:00';
                                        $hora_fim = $disponibilidade_atual[$num_dia]['hora_fim'] ?? '18:00';
                                    ?>
                                    <div class="flex items-center justify-between p-3 rounded-lg border border-slate-200">
                                        <div class="flex items-center">
                                            <input type="checkbox" id="dia_<?php echo $num_dia; ?>" name="dias[<?php echo $num_dia; ?>][ativo]" value="1" <?php echo $checked ? 'checked' : ''; ?> class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                            <label for="dia_<?php echo $num_dia; ?>" class="ml-3 block text-sm font-medium text-slate-700"><?php echo $nome_dia; ?></label>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <input type="time" name="dias[<?php echo $num_dia; ?>][inicio]" value="<?php echo $hora_inicio; ?>" class="w-28 text-sm border-slate-300 rounded-md shadow-sm">
                                            <span class="text-slate-400">-</span>
                                            <input type="time" name="dias[<?php echo $num_dia; ?>][fim]" value="<?php echo $hora_fim; ?>" class="w-28 text-sm border-slate-300 rounded-md shadow-sm">
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="submit" class="w-full mt-6 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700">
                                Salvar Disponibilidade
                            </button>
                        </form>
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
