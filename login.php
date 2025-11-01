<?php
// File: /flexpoint/login.php (VERSÃO CORRIGIDA PARA ROUTER)

// A sessão JÁ FOI INICIADA pelo index.php, então a chamada session_start() foi removida daqui.
if (isset($_SESSION['user_id'])) {
    // Redireciona para a rota do dashboard em vez do ficheiro
    header("Location: " . url('dashboard'));
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FlexPoint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; } </style>
</head>
<body class="bg-slate-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="w-full max-w-sm mx-auto">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-emerald-600">FlexPoint</h1>
                <p class="text-slate-500 mt-2">A sua jornada para uma recuperação completa.</p>
            </div>
            
            <div class="bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
                <form action="<?php echo url('processa-login'); ?>" method="POST">
                    <div class="space-y-4">
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700">E-mail</label>
                            <input type="email" id="email" name="email" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label for="senha" class="block text-sm font-medium text-slate-700">Senha</label>
                            <input type="password" id="senha" name="senha" required class="mt-1 block w-full px-3 py-2 bg-white border border-slate-300 rounded-md text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        </div>
                    </div>
                    <?php if (isset($_GET['error'])): ?>
                        <p class="text-xs text-red-600 mt-2">E-mail ou senha incorretos.</p>
                    <?php endif; ?>
                    <button type="submit" class="w-full mt-6 inline-flex justify-center py-2.5 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                        Entrar
                    </button>
                </form>
            </div>
        </div>
    </div>
    <script> lucide.createIcons(); </script>
</body>
</html>

