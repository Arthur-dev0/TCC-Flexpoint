<?php
// File: /flexpoint/index.php (ROUTER COMPLETO E ATUALIZADO)

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. FUNÇÃO AUXILIAR PARA CRIAR URLS
function url(string $path = ''): string {
    // ***** IMPORTANTE: Ajuste esta linha para o caminho da sua pasta de projeto *****
    // Se o seu site está em http://localhost/FLEXPOINT/FLEXPOINT/, use '/FLEXPOINT/FLEXPOINT/'
    // Se está em http://localhost/FLEXPOINT/, use '/FLEXPOINT/'
    $baseUrl = '/FLEXPOINT/FLEXPOINT/'; 
    return $baseUrl . ltrim($path, '/');
}

// 2. LÓGICA DO ROUTER
$request_uri = $_GET['url'] ?? '';
$url_parts = explode('/', rtrim($request_uri, '/'));
$route = $url_parts[0] ?: (isset($_SESSION['user_id']) ? 'dashboard' : 'login');
$params = array_slice($url_parts, 1);

if ($route === 'dashboard') {
    $user_type = $_SESSION['user_tipo'] ?? 'paciente';
    $route = ($user_type == 'fisioterapeuta') ? 'dashboard-fisioterapeuta' : 'dashboard-paciente';
}

// 3. MAPEAMENTO DE ROTAS PARA FICHEIROS
$routes = [
    'login'                     => 'login.php',
    'dashboard-fisioterapeuta'    => 'dashboard_fisioterapeuta.php',
    'dashboard-paciente'        => 'dashboard_paciente.php',
    'meus-pacientes'            => 'meus_pacientes.php',
    'perfil-paciente'           => 'perfil_paciente.php',
    'minha-agenda'              => 'minha_agenda.php',
    'biblioteca-exercicios'     => 'biblioteca_exercicios.php',
    'completar-perfil'          => 'completar_perfil.php',
    'meus-exercicios'           => 'meus_exercicios.php',
    'minhas-consultas'          => 'minhas_consultas.php',
    'agendar-consulta'          => 'agendar_consulta.php',
    'chat'                      => 'chat.php',
    'logout'                    => 'auth/logout.php',
    // --- ROTAS DE PROCESSAMENTO ---
    'processa-login'            => 'auth/processa_login.php',
    'processa-add-paciente'     => 'auth/processa_add_paciente.php',
    'processa-add-medicao'      => 'auth/processa_add_medicao.php',
    'processa-assign-exercicio' => 'auth/processa_assign_exercicio.php',
    // Adicione outras rotas de processamento aqui
];

// 4. CARREGAR O FICHEIRO DA ROTA
if (array_key_exists($route, $routes)) {
    if (isset($params[0])) { $param1 = $params[0]; }
    if (isset($params[1])) { $param2 = $params[1]; }
    
    include $routes[$route];
} else {
    http_response_code(404);
    echo "<h1>Erro 404: Página não encontrada.</h1><p>A rota solicitada '{$route}' não foi encontrada.</p>";
}
?>