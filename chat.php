<?php
// File: /flexpoint/chat.php (VERSÃO BRANCO E VERDE - ADAPTADA PARA O ROUTER)

require_once 'includes/session_manager.php';
require_once 'includes/db_connection.php';

$base_url = '/FLEXPOINT/FLEXPOINT/';

$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_tipo'];
$contato_id = null;
$contato_nome = "Nenhum contato selecionado";
$avatar_contato = "https://ui-avatars.com/api/?name=?&background=slate&color=ffffff";

// Se o usuário é um paciente, o contato é o seu fisioterapeuta.
if ($user_type == 'paciente') {
    $sql = "SELECT f.fisioterapeuta_id, u.nome_completo FROM fisioterapeuta_paciente_vinculo f JOIN usuarios u ON f.fisioterapeuta_id = u.id WHERE f.paciente_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $contato_id = $row['fisioterapeuta_id'];
        $contato_nome = $row['nome_completo'];
        $avatar_contato = "https://ui-avatars.com/api/?name=" . urlencode($contato_nome) . "&background=10b981&color=ffffff&bold=true";
    }
    $stmt->close();
}
// Se o usuário é um fisioterapeuta, ele precisa de selecionar um paciente.
else if ($user_type == 'fisioterapeuta') {
    
    // A variável $param1 é definida pelo router (index.php) quando acedido via /chat/{id}
    // Mantemos a verificação de $_GET por retrocompatibilidade ou acessos diretos válidos
    if (isset($param1) && is_numeric($param1)) {
        $paciente_id_para_chat = $param1;
    } elseif (isset($_GET['paciente_id']) && is_numeric($_GET['paciente_id'])) {
        $paciente_id_para_chat = $_GET['paciente_id'];
    } else {
        // Se nenhum ID de paciente for fornecido, redireciona para a lista de pacientes.
        // Utiliza a função url() para garantir que o URL de redirecionamento está correto.
        header("Location: meus_pacientes.php?info=select_patient_for_chat");
        exit();
    }

    $contato_id = $paciente_id_para_chat;
    // Verificação de segurança: garantir que este paciente está vinculado a este fisioterapeuta
    $sql_check = "SELECT u.nome_completo FROM usuarios u JOIN fisioterapeuta_paciente_vinculo v ON u.id = v.paciente_id WHERE v.paciente_id = ? AND v.fisioterapeuta_id = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("ii", $contato_id, $user_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    if ($row_check = $result_check->fetch_assoc()) {
        $contato_nome = $row_check['nome_completo'];
        $avatar_contato = "https://ui-avatars.com/api/?name=" . urlencode($contato_nome) . "&background=10b981&color=ffffff&bold=true";
    } else {
        // Se não estiver vinculado, nega o acesso
        die("Acesso negado. Paciente não encontrado ou não vinculado a você.");
    }
    $stmt_check->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat com <?php echo htmlspecialchars($contato_nome); ?> - FlexPoint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; } 
        /* Scrollbar personalizada para o chat */
        #chat-messages::-webkit-scrollbar { width: 6px; }
        #chat-messages::-webkit-scrollbar-track { background: #f1f5f9; }
        #chat-messages::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        #chat-messages::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">
    <div class="flex h-screen">
        <?php 
            if ($user_type == 'fisioterapeuta') {
                include 'includes/sidebar_fisioterapeuta.php';
            } else {
                include 'includes/sidebar_paciente.php';
            }
        ?>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 flex-shrink-0">
                <div class="flex items-center">
                    <button id="menu-toggle" class="md:hidden mr-4 text-slate-600 hover:text-emerald-600"><i data-lucide="menu" class="w-6 h-6"></i></button>
                    <!-- Cabeçalho específico do chat -->
                    <div class="flex items-center space-x-3">
                        <img src="<?php echo $avatar_contato; ?>" alt="Avatar de <?php echo htmlspecialchars($contato_nome); ?>" class="w-9 h-9 rounded-full">
                        <div>
                             <h1 class="text-lg font-semibold text-slate-800">Chat com <?php echo htmlspecialchars($contato_nome); ?></h1>
                        </div>
                    </div>
                </div>
                
                 <div class="flex items-center space-x-5">
                     <div class="relative"><button id="user-menu-toggle" class="flex items-center space-x-2"><img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_nome']); ?>&background=10b981&color=ffffff&bold=true" alt="Avatar" class="w-9 h-9 rounded-full"></button><div id="user-menu-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl border border-slate-200 z-20 hidden"><div class="p-3 border-b border-slate-200"><p class="text-sm font-semibold text-slate-800"><?php echo htmlspecialchars($_SESSION['user_nome']); ?></p><p class="text-xs text-slate-500"><?php echo htmlspecialchars($_SESSION['user_tipo']); ?></p></div><a href="auth/logout.php" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 border-t border-slate-200">Sair</a></div></div>
                </div>
            </header>

            <main class="flex-1 flex flex-col overflow-y-auto p-6 bg-slate-50">
                 <div class="flex-1 flex flex-col bg-white rounded-lg border border-slate-200 overflow-hidden">
                    <!-- Área de Mensagens -->
                    <div id="chat-messages" class="flex-1 p-6 space-y-4 overflow-y-auto">
                        <!-- As mensagens serão carregadas aqui pelo JavaScript -->
                         <div class="flex justify-center items-center h-full">
                            <p class="text-slate-400">Carregando mensagens...</p>
                        </div>
                    </div>

                    <!-- Área de Input -->
                    <?php if ($contato_id): ?>
                    <div class="p-4 bg-slate-50 border-t border-slate-200">
                        <form id="chat-form" class="flex items-center space-x-3">
                            <input type="hidden" name="remetente_id" value="<?php echo $user_id; ?>">
                            <input type="hidden" name="destinatario_id" value="<?php echo $contato_id; ?>">
                            <input type="text" name="conteudo_mensagem" id="message-input" placeholder="Digite sua mensagem..." autocomplete="off" required class="flex-1 block w-full px-4 py-2 bg-white border border-slate-300 rounded-full text-sm shadow-sm placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                            <button type="submit" class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-emerald-600 text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 flex-shrink-0">
                                <i data-lucide="send" class="w-5 h-5"></i>
                            </button>
                        </form>
                    </div>
                    <?php endif; ?>
                 </div>
            </main>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
    // JS padrão para dropdowns e sidebar
    const setupDropdown=(t,d)=>{const e=document.getElementById(t),o=document.getElementById(d);e&&o&&e.addEventListener("click",t=>{t.stopPropagation(),document.querySelectorAll('[id$="-dropdown"]').forEach(t=>{t.id!==d&&t.classList.add("hidden")}),o.classList.toggle("hidden")})};setupDropdown("user-menu-toggle","user-menu-dropdown");document.addEventListener("click",()=>{document.querySelectorAll('[id$="-dropdown"]').forEach(t=>t.classList.add("hidden"))});const menuToggle=document.getElementById("menu-toggle"),sidebar=document.getElementById("sidebar");menuToggle&&sidebar&&menuToggle.addEventListener("click",()=>sidebar.classList.toggle("-translate-x-full"));

    // JS específico do Chat
    const chatMessages = document.getElementById('chat-messages');
    const chatForm = document.getElementById('chat-form');
    const messageInput = document.getElementById('message-input');
    const remetenteId = "<?php echo $user_id; ?>";
    const destinatarioId = "<?php echo $contato_id; ?>";
    let chatInterval;

    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function fetchMessages() {
        if (!destinatarioId) {
            chatMessages.innerHTML = '<div class="flex justify-center items-center h-full"><p class="text-slate-400">Selecione um paciente para iniciar uma conversa.</p></div>';
            return;
        };

        fetch(`<?php echo $base_url; ?>api/mensagens_chat.php?user1=${remetenteId}&user2=${destinatarioId}`)
            .then(response => response.json())
            .then(messages => {
                chatMessages.innerHTML = '';
                if (messages.length === 0) {
                    chatMessages.innerHTML = '<div class="flex justify-center items-center h-full"><p class="text-slate-400">Nenhuma mensagem ainda. Comece a conversa!</p></div>';
                } else {
                    messages.forEach(msg => {
                        const messageWrapper = document.createElement('div');
                        const messageBubble = document.createElement('div');
                        
                        messageBubble.textContent = msg.conteudo_mensagem;
                        messageBubble.className = 'px-4 py-2 rounded-lg max-w-xs lg:max-w-md';

                        if (msg.remetente_id == remetenteId) {
                            messageWrapper.className = 'flex justify-end';
                            messageBubble.classList.add('bg-emerald-600', 'text-white');
                        } else {
                            messageWrapper.className = 'flex justify-start';
                            messageBubble.classList.add('bg-slate-200', 'text-slate-800');
                        }
                        
                        messageWrapper.appendChild(messageBubble);
                        chatMessages.appendChild(messageWrapper);
                    });
                }
                scrollToBottom();
            });
    }

    if (chatForm) {
        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(chatForm);
            if (formData.get('conteudo_mensagem').trim() === '') return;

            fetch('<?php echo $base_url; ?>api/mensagens_chat.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    messageInput.value = '';
                    fetchMessages(); // Atualiza as mensagens imediatamente após o envio
                }
            });
        });
    }

    // Carrega as mensagens ao entrar na página e depois a cada 5 segundos
    if (destinatarioId) {
        fetchMessages();
        chatInterval = setInterval(fetchMessages, 5000);
    }

    // Limpa o intervalo quando o usuário sai da página para evitar memory leaks
    window.addEventListener('beforeunload', () => {
        if(chatInterval) clearInterval(chatInterval);
    });

});
</script>
</body>
</html>
