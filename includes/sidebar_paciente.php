<?php
$current_route = $_GET['url'] ?? 'dashboard-paciente';
?>
<aside id="sidebar" class="w-64 bg-white border-r border-slate-200 flex-col flex-shrink-0 fixed md:relative h-full z-40 -translate-x-full md:translate-x-0 transition-transform duration-300">
    <div class="h-16 flex items-center px-6 border-b border-slate-200">
        <h1 class="text-xl font-bold text-emerald-600">FlexPoint</h1>
    </div>
    <nav class="flex-1 px-4 py-4 space-y-2">
        <a href="<?php echo url('dashboard-paciente'); ?>" class="flex items-center px-4 py-2 text-sm font-semibold rounded-lg <?php echo str_contains($current_route, 'dashboard-paciente') ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100'; ?>">
            <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3"></i> Meu Painel
        </a>
        <a href="<?php echo url('meus-exercicios'); ?>" class="flex items-center px-4 py-2 text-sm font-semibold rounded-lg <?php echo str_contains($current_route, 'meus-exercicios') ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100'; ?>">
            <i data-lucide="weight" class="w-5 h-5 mr-3"></i> Meus Exercícios
        </a>
        <a href="<?php echo url('minhas-consultas'); ?>" class="flex items-center px-4 py-2 text-sm font-semibold rounded-lg <?php echo str_contains($current_route, 'minhas-consultas') || str_contains($current_route, 'agendar-consulta') ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100'; ?>">
            <i data-lucide="calendar-check" class="w-5 h-5 mr-3"></i> Minhas Consultas
        </a>
        <a href="<?php echo url('meu-progresso'); ?>" class="flex items-center px-4 py-2 text-sm font-semibold rounded-lg <?php echo str_contains($current_route, 'meu-progresso') ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100'; ?>">
            <i data-lucide="line-chart" class="w-5 h-5 mr-3"></i> Meu Progresso
        </a>
        <a href="<?php echo url('chat'); ?>" class="flex items-center px-4 py-2 text-sm font-semibold rounded-lg <?php echo str_contains($current_route, 'chat') ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100'; ?>">
            <i data-lucide="message-square" class="w-5 h-5 mr-3"></i> Mensagens
        </a>
    </nav>
</aside>