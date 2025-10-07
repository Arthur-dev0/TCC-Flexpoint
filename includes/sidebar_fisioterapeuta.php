<?php
$current_route = $_GET['url'] ?? 'dashboard-fisioterapeuta';
?>
<aside id="sidebar" class="w-64 bg-white border-r border-slate-200 flex-col flex-shrink-0 fixed md:relative h-full z-40 -translate-x-full md:translate-x-0 transition-transform duration-300">
    <div class="h-16 flex items-center px-6 border-b border-slate-200">
        <h1 class="text-xl font-bold text-emerald-600">FlexPoint</h1>
    </div>
    <nav class="flex-1 px-4 py-4 space-y-2">
        <a href="<?php echo url('dashboard-fisioterapeuta'); ?>" class="flex items-center px-4 py-2 text-sm font-semibold rounded-lg <?php echo str_contains($current_route, 'dashboard-fisioterapeuta') ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100'; ?>">
            <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3"></i> Painel
        </a>
        <a href="<?php echo url('meus-pacientes'); ?>" class="flex items-center px-4 py-2 text-sm font-semibold rounded-lg <?php echo str_contains($current_route, 'pacientes') || str_contains($current_route, 'perfil-paciente') ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100'; ?>">
            <i data-lucide="users" class="w-5 h-5 mr-3"></i> Pacientes
        </a>
        <a href="<?php echo url('minha-agenda'); ?>" class="flex items-center px-4 py-2 text-sm font-semibold rounded-lg <?php echo str_contains($current_route, 'minha-agenda') ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100'; ?>">
            <i data-lucide="calendar" class="w-5 h-5 mr-3"></i> Agenda
        </a>
        <a href="<?php echo url('biblioteca-exercicios'); ?>" class="flex items-center px-4 py-2 text-sm font-semibold rounded-lg <?php echo str_contains($current_route, 'biblioteca-exercicios') ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100'; ?>">
            <i data-lucide="book-marked" class="w-5 h-5 mr-3"></i> Exercícios
        </a>
    </nav>
</aside>

