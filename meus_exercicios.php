<?php
// File: /flexpoint/meus_exercicios.php (VERSÃO BRANCO E VERDE)

require_once 'includes/session_manager.php';
require_once 'includes/db_connection.php';

checkUserType('paciente');
$paciente_id = $_SESSION['user_id'];

function getYouTubeEmbedUrl($url) {
    if (!$url) return null;
    $video_id = null;
    preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match);
    if (isset($match[1])) { $video_id = $match[1]; }
    if ($video_id) { return 'https://www.youtube.com/embed/' . htmlspecialchars($video_id); }
    return null;
}

function isImageUrl($url) {
    if (!$url) return false;
    $ext = strtolower(pathinfo($url, PATHINFO_EXTENSION));
    return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
}

$plano_exercicios = [];
$sql = "SELECT be.titulo_exercicio, be.descricao, be.url_midia, pep.observacoes_fisioterapeuta
        FROM plano_exercicios_paciente pep
        JOIN biblioteca_exercicios be ON pep.exercicio_id = be.id
        WHERE pep.paciente_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $paciente_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $plano_exercicios[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Exercícios - FlexPoint</title>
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
                    <h1 class="text-lg font-semibold hidden sm:block text-slate-800">Meu Plano de Exercícios</h1>
                </div>
                
                 <div class="flex items-center space-x-5">
                     <div class="relative"><button id="user-menu-toggle" class="flex items-center space-x-2"><img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_nome']); ?>&background=10b981&color=ffffff&bold=true" alt="Avatar" class="w-9 h-9 rounded-full"></button><div id="user-menu-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl border border-slate-200 z-20 hidden"><div class="p-3 border-b border-slate-200"><p class="text-sm font-semibold text-slate-800"><?php echo htmlspecialchars($_SESSION['user_nome']); ?></p><p class="text-xs text-slate-500"><?php echo htmlspecialchars($_SESSION['user_tipo']); ?></p></div><a href="auth/logout.php" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 border-t border-slate-200">Sair</a></div></div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-slate-50">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-slate-800">Meu Plano de Exercícios</h2>
                    <p class="text-slate-500">Siga as recomendações do seu fisioterapeuta para uma recuperação mais eficaz.</p>
                </div>

                <div class="space-y-6">
                    <?php if (empty($plano_exercicios)): ?>
                        <div class="bg-white p-10 rounded-lg border border-slate-200 text-center">
                            <p class="text-slate-500">O seu fisioterapeuta ainda não lhe atribuiu exercícios.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($plano_exercicios as $plano): ?>
                            <div class="bg-white p-6 rounded-lg border border-slate-200">
                                <h3 class="text-lg font-semibold text-slate-800"><?php echo htmlspecialchars($plano['titulo_exercicio']); ?></h3>
                                
                                <?php if(!empty($plano['observacoes_fisioterapeuta'])): ?>
                                    <div class="mt-3 p-3 rounded-md bg-emerald-50 border border-emerald-200">
                                        <p class="text-sm text-emerald-800"><strong class="font-semibold">Instruções do Fisioterapeuta:</strong> <?php echo htmlspecialchars($plano['observacoes_fisioterapeuta']); ?></p>
                                    </div>
                                <?php endif; ?>

                                <p class="text-slate-600 mt-4"><?php echo nl2br(htmlspecialchars($plano['descricao'])); ?></p>
                                
                                <?php
                                $embed_url = getYouTubeEmbedUrl($plano['url_midia']);
                                $is_image = isImageUrl($plano['url_midia']);

                                if ($embed_url || $is_image):
                                ?>
                                    <div class="mt-4">
                                        <h4 class="text-sm font-semibold text-slate-700 mb-2">Demonstração Visual</h4>
                                        <div class="aspect-w-16 aspect-h-9">
                                            <?php if ($embed_url): ?>
                                                <iframe src="<?php echo $embed_url; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="w-full h-full rounded-md"></iframe>
                                            <?php elseif ($is_image): ?>
                                                <img src="<?php echo htmlspecialchars($plano['url_midia']); ?>" alt="Demonstração do exercício" class="w-full h-full object-cover rounded-md">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
    const setupDropdown=(t,d)=>{const e=document.getElementById(t),o=document.getElementById(d);e&&o&&e.addEventListener("click",t=>{t.stopPropagation(),document.querySelectorAll('[id$="-dropdown"]').forEach(t=>{t.id!==d&&t.classList.add("hidden")}),o.classList.toggle("hidden")})};setupDropdown("user-menu-toggle","user-menu-dropdown");document.addEventListener("click",()=>{document.querySelectorAll('[id$="-dropdown"]').forEach(t=>t.classList.add("hidden"))});const menuToggle=document.getElementById("menu-toggle"),sidebar=document.getElementById("sidebar");menuToggle&&sidebar&&menuToggle.addEventListener("click",()=>sidebar.classList.toggle("-translate-x-full"));
});
</script>
</body>
</html>
