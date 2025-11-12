<script src="https://cdn.tailwindcss.com"></script>
<?php
// Inicia a sessão com segurança
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "?page=login");
    exit();
}

// Conexão direta com o banco
require_once __DIR__ . '/../../database/Database.php';
$db = new Database();

// Busca usuário - MODIFICADO PARA INCLUIR FOTO
$sql_user = "SELECT cd_usuario, nm_usuario, ds_email, dt_criacao, ds_foto FROM tb_usuarios WHERE cd_usuario = ? LIMIT 1";
$stmt_user = $db->conn->prepare($sql_user);
$stmt_user->bind_param("i", $_SESSION['user_id']);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$usuario_data = $result_user->fetch_assoc();

if (!$usuario_data) {
    header("Location: " . BASE_URL . "?page=logout");
    exit();
}

// Busca estatísticas
$sql_stats = "SELECT 
    COUNT(*) as total_provas,
    COALESCE(AVG(tmp_gasto), 0) as tempo_medio,
    COALESCE(SUM(nr_acertos), 0) as total_acertos,
    COALESCE(SUM(nr_erros), 0) as total_erros
FROM tb_desempenho_provas WHERE cd_usuario = ?";
$stmt_stats = $db->conn->prepare($sql_stats);
$stmt_stats->bind_param("i", $_SESSION['user_id']);
$stmt_stats->execute();
$result_stats = $stmt_stats->get_result();
$estatisticas = $result_stats->fetch_assoc();

// Busca provas
$sql_provas = "SELECT 
    ds_prova as prova,
    dt_execucao as data_execucao,
    nr_acertos as acertos,
    nr_erros as erros,
    tmp_gasto as tempo_gasto,
    nr_pontuacao as pontuacao
FROM tb_desempenho_provas WHERE cd_usuario = ? ORDER BY dt_execucao DESC";
$stmt_provas = $db->conn->prepare($sql_provas);
$stmt_provas->bind_param("i", $_SESSION['user_id']);
$stmt_provas->execute();
$result_provas = $stmt_provas->get_result();
$provas = [];
while ($row = $result_provas->fetch_assoc()) {
    $provas[] = $row;
}

// Cálculos
$totalAcertos = $estatisticas['total_acertos'] ?? 0;
$totalErros = $estatisticas['total_erros'] ?? 0;
$totalQuestoes = $totalAcertos + $totalErros;
$taxaAcertos = $totalQuestoes > 0 ? round(($totalAcertos / $totalQuestoes) * 100) : 0;
$taxaErros = $totalQuestoes > 0 ? round(($totalErros / $totalQuestoes) * 100) : 0;

$nomeUsuario = $usuario_data['nm_usuario'];
$emailUsuario = $usuario_data['ds_email'];
$dataCriacao = $usuario_data['dt_criacao'];
$fotoUsuario = $usuario_data['ds_foto'];

// Define o caminho da foto
if ($fotoUsuario && file_exists(__DIR__ . '/../../public/assets/imgs/usuarios/' . $fotoUsuario)) {
    $fotoPath = ASSETS_URL . 'imgs/usuarios/' . $fotoUsuario;
} else {
    $fotoPath = ASSETS_URL . 'imgs/avatar-default.png';
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - SimulaEtec</title>

    <link rel="preload" href="css/style.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="css/style.css">
    </noscript>

    <style>
        @font-face {
            font-family: 'Poppins';
            src: url('<?= HOME_ASSETS ?>fonts/Poppins.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .css-loaded body {
            opacity: 1;
        }

        /* Layout Principal */
        .profile-layout {
            display: flex;
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Sidebar de Provas */
        .provas-sidebar {
            width: 350px;
            flex-shrink: 0;
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
            height: fit-content;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .provas-header {
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .provas-header h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin: 0 0 0.5rem 0;
        }

        .provas-subtitle {
            color: #6b7280;
            font-size: 0.875rem;
            margin: 0;
        }

        .provas-list-container {
            max-height: 600px;
            overflow-y: auto;
            padding-right: 0.5rem;
        }

        /* Scrollbar personalizada */
        .provas-list-container::-webkit-scrollbar {
            width: 6px;
        }

        .provas-list-container::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }

        .provas-list-container::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .provas-list-container::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Conteúdo Principal */
        .profile-main-content {
            flex: 1;
            min-width: 0;
        }

        /* Itens de Prova */
        .prova-item {
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }

        .prova-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px -3px rgba(0, 0, 0, 0.1);
            border-color: #c7d2fe;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s;
            overflow: auto;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 20px auto;
            padding: 0;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            max-height: 85vh;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            animation: slideIn 0.3s;
            display: flex;
            flex-direction: column;
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }

        .modal-header h2 {
            margin: 0;
            flex: 1;
        }

        .close {
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            line-height: 1;
            background: none;
            border: none;
            padding: 0;
        }

        .close:hover {
            opacity: 0.8;
        }

        .modal-body {
            padding: 0;
            overflow-y: auto;
            flex: 1;
        }

        .form-group {
            padding: 15px 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #374151;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-group small {
            color: #6b7280;
            font-size: 12px;
        }

        .form-buttons {
            padding: 15px 20px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            border-top: 1px solid #e5e7eb;
            flex-shrink: 0;
        }

        .btn-cancelar {
            padding: 10px 20px;
            background-color: #6b7280;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-cancelar:hover {
            background-color: #4b5563;
        }

        .btn-salvar {
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-salvar:hover {
            opacity: 0.9;
        }

        .login-container {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-left: auto;
            position: relative;
        }

        .btn-editar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-left: 0px;
            margin-right: 10px;
            margin-top: 5px;
            margin-bottom: 5px;
        }

        .btn-sair {
            background: #f8f9fa;
            color: #6c757d;
            border: 1px solid #dee2e6;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-left: 10px;
            margin-right: 20px;
            margin-top: 0px;
            margin-bottom: 0px;
        }

        /* Estilos para a foto de perfil */
        .profile-picture-container {
            position: relative;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .profile-picture-container:hover {
            border-color: #667eea;
        }

        .profile-picture-container:hover .change-photo-overlay {
            opacity: 1;
        }

        .profile-picture {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .change-photo-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            opacity: 0;
            transition: opacity 0.3s ease;
            font-size: 12px;
            text-align: center;
            padding: 10px;
        }

        /* Modal de upload de foto */
        .photo-upload-container {
            text-align: center;
            padding: 20px;
        }

        .photo-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 20px;
            border: 3px solid #e2e8f0;
        }

        .btn-alterar-foto {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 10px;
        }

        .btn-alterar-foto:hover {
            opacity: 0.9;
        }

        .file-input {
            display: none;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        #mensagem-erro, #mensagem-sucesso {
            padding: 10px 20px;
            margin: 10px 20px;
            border-radius: 6px;
            text-align: center;
        }

        #mensagem-erro {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        #mensagem-sucesso {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        /* Estatísticas */
        .profile-stats {
            margin: 2rem 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .stat-card {
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #667eea;
        }

        .stat-info h3 {
            margin: 0 0 0.5rem 0;
            font-size: 0.875rem;
            color: #6b7280;
            text-transform: uppercase;
            font-weight: 600;
        }

        .stat-value {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
        }

        /* Tabela de desempenho */
        .exams-performance {
            margin-top: 2rem;
        }

        .exams-performance h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 1rem;
        }

        .table-responsive {
            overflow-x: auto;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .performance-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .performance-table th,
        .performance-table td {
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .performance-table th {
            background: #f8fafc;
            font-weight: 600;
            color: #374151;
            font-size: 0.875rem;
            text-transform: uppercase;
        }

        .performance-table tr:hover {
            background: #f9fafb;
        }

        /* Cabeçalho do perfil */
        .profile-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            padding: 1.5rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .profile-name-container {
            flex: 1;
        }

        .profile-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin: 0 0 0.25rem 0;
        }

        .profile-member-since {
            color: #6b7280;
            margin: 0 0 1rem 0;
            font-size: 0.875rem;
        }

        /* Responsividade */
        @media (max-height: 600px) {
            .modal-content {
                margin: 10px auto;
                max-height: 95vh;
            }
        }

        @media (max-width: 1024px) {
            .profile-layout {
                flex-direction: column;
            }
            
            .provas-sidebar {
                width: 100%;
                order: 2;
            }
            
            .profile-main-content {
                order: 1;
            }
        }

        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .login-container {
                margin-left: 0;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .modal-content {
                width: 95%;
                margin: 10px auto;
            }
            
            .form-buttons {
                flex-direction: column;
            }
            
            .btn-cancelar, .btn-salvar {
                width: 100%;
            }
            
            .profile-header {
                padding: 1rem;
            }
        }

        /* Botão voltar */
        .btnvoltar {
            position: absolute;
            top: 2rem;
            left: 2rem;
            z-index: 10;
        }

        .back-icon {
            transition: transform 0.2s ease;
        }

        .btnvoltar:hover .back-icon {
            transform: translateX(-2px);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                document.documentElement.classList.add('css-loaded');
            }, 100);

            setTimeout(function() {
                if (!document.documentElement.classList.contains('css-loaded')) {
                    document.documentElement.classList.add('css-loaded');
                }
            }, 1000);

            // Configuração dos menus dropdown
            document.querySelectorAll('.menuBtn').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const dropdown = this.nextElementSibling;
                    const isVisible = dropdown.style.display === 'block';
                    
                    // Fecha todos os outros dropdowns
                    document.querySelectorAll('.dropdownMenu').forEach(menu => {
                        menu.style.display = 'none';
                    });
                    
                    // Abre/fecha o dropdown atual
                    dropdown.style.display = isVisible ? 'none' : 'block';
                });
            });

            // Fecha dropdowns ao clicar fora
            document.addEventListener('click', function() {
                document.querySelectorAll('.dropdownMenu').forEach(menu => {
                    menu.style.display = 'none';
                });
            });
        });
    </script>
</head>

<body>
    <!-- Ícone de voltar -->
    <a href="javascript:void(0);" onclick="history.back()" style="cursor: pointer;" class="btnvoltar"> 
        <svg width="40" height="40" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-label="Voltar para a página anterior" role="img" class="back-icon">
            <path d="M15 18l-6-6 6-6" stroke="#5f58e7" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </a>

    <div class="mx-auto max-w-2xl lg:text-center mb-8">
        <h2 class="text-base/7 font-semibold text-indigo-600">SIMULAETEC</h2>
        <p class="mt-2 text-4xl font-semibold tracking-tight text-pretty text-gray-900 sm:text-5xl lg:text-balance">Estatísticas</p>
    </div>
    
    <div class="profile-layout">
        <!-- Coluna lateral esquerda com as provas -->
        <div class="provas-sidebar">
            <div class="provas-header">
                <h3>Provas Disponíveis</h3>
                <p class="provas-subtitle">Selecione uma prova para iniciar</p>
            </div>
            
            <div class="provas-list-container">
                <!-- ITEM 2025 -->
                <a href="<?= BASE_URL ?>?page=prova1" class="flex items-center bg-white rounded-lg shadow-md w-full mb-4 prova-item hover:shadow-lg transition-all duration-300" style="height: 4.25rem; text-decoration: none; color: inherit;">
    <div class="bg-[#7541FA] flex items-center justify-center w-12 h-12 text-white font-bold text-lg rounded mr-4 ml-2">
        <img src="<?= BLOQMENUPROVAS_ASSETS ?>/imgs/Today.svg" class="w-14 h-13 invert" style="transform: scale(0.7);">
    </div>
    <div class="flex-1 px-4 py-2 text-left">
        <p class="text-gray-900 font-semibold">2025</p>
        <p class="text-gray-500 text-sm">1º Semestre</p>
    </div>
    <div class="relative px-2">
        <button type="button" class="menuBtn text-black hover:text-gray-600 focus:outline-none" onclick="event.preventDefault(); event.stopPropagation();">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6h.01M12 12h.01M12 18h.01" />
            </svg>
        </button>
        <div class="dropdownMenu hidden absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-10">
            <button onclick="window.location.href='https://fatweb.s3.amazonaws.com/vestibulinhoetec/gabarito/20251468190/Gabarito.pdf'" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Ver Gabarito</button>
            <button onclick="window.location.href='https://fatweb.s3.amazonaws.com/vestibulinhoetec/gabarito/20251468190/Prova.pdf'" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Ver Prova</button>
        </div>
    </div>
</a>

                <!-- ITEM 2024 -->
                <div class="flex items-center bg-white rounded-lg shadow-md w-full mb-4 prova-item" style="height: 4.25rem;">
                    <div class="bg-[#e60076] flex items-center justify-center w-12 h-12 text-white font-bold text-lg rounded mr-4 ml-2">
                        <img src="<?= BLOQMENUPROVAS_ASSETS ?>/imgs/Today.svg" class="w-10 h-10 invert">
                    </div>
                    <div class="flex-1 px-4 py-2 text-left">
                        <p class="text-gray-900 font-semibold">2024</p>
                        <p class="text-gray-500 text-sm">1º Semestre</p>
                    </div>
                    <div class="relative px-2">
                        <button class="menuBtn text-black hover:text-gray-600 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6h.01M12 12h.01M12 18h.01" />
                            </svg>
                        </button>
                        <div class="dropdownMenu hidden absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-10">
                            <button onclick="window.location.href='https://fatweb.s3.amazonaws.com/vestibulinhoetec/gabarito/20242918930/Gabarito-retificado.pdf'" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Ver Gabarito</button>
                            <button onclick="window.location.href='https://fatweb.s3.amazonaws.com/vestibulinhoetec/gabarito/20242918930/Prova.pdf'" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Ver Prova</button>
                        </div>
                    </div>
                </div>

                <!-- ITEM 2023 -->
                <div class="flex items-center bg-white rounded-lg shadow-md w-full mb-4 prova-item" style="height: 4.25rem;">
                    <div class="bg-[#f0b100] flex items-center justify-center w-12 h-12 text-white font-bold text-lg rounded mr-4 ml-2">
                        <img src="<?= BLOQMENUPROVAS_ASSETS ?>/imgs/Today.svg" class="w-10 h-10 invert">
                    </div>
                    <div class="flex-1 px-4 py-2 text-left">
                        <p class="text-gray-900 font-semibold">2023</p>
                        <p class="text-gray-500 text-sm">2º Semestre</p>
                    </div>
                    <div class="relative px-2">
                        <button class="menuBtn text-black hover:text-gray-600 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6h.01M12 12h.01M12 18h.01" />
                            </svg>
                        </button>
                        <div class="dropdownMenu hidden absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-10">
                            <button onclick="window.location.href='https://fatweb.s3.amazonaws.com/vestibulinhoetec/gabarito/202323718/Gabarito.pdf'" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Ver Gabarito</button>
                            <button onclick="window.location.href='https://fatweb.s3.amazonaws.com/vestibulinhoetec/gabarito/202323718/Prova.pdf'" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Ver Prova</button>
                        </div>
                    </div>
                </div>

                <!-- ITEM 2022 -->
                <div class="flex items-center bg-white rounded-lg shadow-md w-full mb-4 prova-item" style="height: 4.25rem;">
                    <div class="bg-[#F9705E] flex items-center justify-center w-12 h-12 text-white font-bold text-lg rounded mr-4 ml-2">
                        <img src="<?= BLOQMENUPROVAS_ASSETS ?>/imgs/Today.svg" class="w-10 h-10 invert">
                    </div>
                    <div class="flex-1 px-4 py-2 text-left">
                        <p class="text-gray-900 font-semibold">2022</p>
                        <p class="text-gray-500 text-sm">2º Semestre</p>
                    </div>
                    <div class="relative px-2">
                        <button class="menuBtn text-black hover:text-gray-600 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6h.01M12 12h.01M12 18h.01" />
                            </svg>
                        </button>
                        <div class="dropdownMenu hidden absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-10">
                            <button onclick="window.location.href='https://fatweb.s3.amazonaws.com/vestibulinhoetec/gabarito/2022027483/Gabarito.pdf'" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Ver Gabarito</button>
                            <button onclick="window.location.href='https://fatweb.s3.amazonaws.com/vestibulinhoetec/gabarito/2022027483/Prova.pdf'" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Ver Prova</button>
                        </div>
                    </div>
                </div>

                <!-- ITEM 2021 -->
                <div class="flex items-center bg-white rounded-lg shadow-md w-full mb-4 prova-item" style="height: 4.25rem;">
                    <div class="bg-[#2898ee] flex items-center justify-center w-12 h-12 text-white font-bold text-lg rounded mr-4 ml-2">
                        <img src="<?= BLOQMENUPROVAS_ASSETS ?>/imgs/Today.svg" class="w-10 h-10 invert">
                    </div>
                    <div class="flex-1 px-4 py-2 text-left">
                        <p class="text-gray-900 font-semibold">2020</p>
                        <p class="text-gray-500 text-sm">1º Semestre</p>
                    </div>
                    <div class="relative px-2">
                        <button class="menuBtn text-black hover:text-gray-600 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6h.01M12 12h.01M12 18h.01" />
                            </svg>
                        </button>
                        <div class="dropdownMenu hidden absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-10">
                            <button onclick="window.location.href='https://fatweb.s3.amazonaws.com/vestibulinhoetec/gabarito/202017430/Gabarito_1modulo-retificado.pdf'" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Ver Gabarito</button>
                            <button onclick="window.location.href='https://fatweb.s3.amazonaws.com/vestibulinhoetec/gabarito/202017430/Prova_1modulo.pdf'" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Ver Prova</button>
                        </div>
                    </div>
                </div>

                <!-- ITEM 2020 -->
                <div class="flex items-center bg-white rounded-lg shadow-md w-full mb-4 prova-item" style="height: 4.25rem;">
                    <div class="bg-[#7178df] flex items-center justify-center w-12 h-12 text-white font-bold text-lg rounded mr-4 ml-2">
                        <img src="<?= BLOQMENUPROVAS_ASSETS ?>/imgs/Today.svg" class="w-10 h-10 invert">
                    </div>
                    <div class="flex-1 px-4 py-2 text-left">
                        <p class="text-gray-900 font-semibold">2019</p>
                        <p class="text-gray-500 text-sm">2º Semestre</p>
                    </div>
                    <div class="relative px-2">
                        <button class="menuBtn text-black hover:text-gray-600 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6h.01M12 12h.01M12 18h.01" />
                            </svg>
                        </button>
                        <div class="dropdownMenu hidden absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-10">
                            <button onclick="window.location.href='https://fatweb.s3.amazonaws.com/vestibulinhoetec/gabarito/201927134/Gabarito_1modulo.pdf'" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Ver Gabarito</button>
                            <button onclick="window.location.href='https://fatweb.s3.amazonaws.com/vestibulinhoetec/gabarito/201927134/Prova_1modulo.pdf'" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Ver Prova</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Conteúdo principal do perfil -->
        <div class="profile-main-content">
            <div class="profile-header">
                <div class="profile-picture-container" onclick="abrirModalFoto()">
                    <img id="user-photo" src="<?= $fotoPath ?>" alt="Foto do usuário" class="profile-picture">
                    <div class="change-photo-overlay">
                        Alterar Foto
                    </div>
                </div>
                <div class="profile-name-container">
                    <h1 id="user-name" class="profile-name">
                        <?= htmlspecialchars($nomeUsuario) ?>
                    </h1>
                    <p class="profile-member-since">
                        Membro desde: <?= date('d/m/Y', strtotime($dataCriacao)) ?>
                    </p>
                    <button onclick="abrirModalEditar()" class="btn-editar">Editar Perfil</button>
                </div>

                <div class="login-container">
                    <a href="<?= BASE_URL ?>?page=logout" class="btn-sair">Sair</a>
                </div>
            </div>

            <!-- Estatísticas do usuário -->
            <div class="profile-stats">
                <div class="stats-grid">
                    <!-- Card 1 - Provas realizadas -->
                    <div class="stat-card shadow-md rounded-md bg-white p-4">
                        <div class="stat-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Provas Feitas</h3>
                            <p class="stat-value"><?= $estatisticas['total_provas'] ?? 0 ?></p>
                        </div>
                    </div>

                    <!-- Card 2 - Tempo médio -->
                    <div class="stat-card shadow-md rounded-md bg-white p-4">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Tempo Médio</h3>
                            <p class="stat-value">
                                <?= isset($estatisticas['tempo_medio']) && $estatisticas['tempo_medio'] > 0 ? 
                                    round($estatisticas['tempo_medio'] / 60) . ' min' : '0 min' ?>
                            </p>
                        </div>
                    </div>

                    <!-- Card 3 - Acertos -->
                    <div class="stat-card shadow-md rounded-md bg-white p-4">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Taxa de Acertos</h3>
                            <p class="stat-value"><?= $taxaAcertos ?>%</p>
                        </div>
                    </div>

                    <!-- Card 4 - Erros -->
                    <div class="stat-card shadow-md rounded-md bg-white p-4">
                        <div class="stat-icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Taxa de Erros</h3>
                            <p class="stat-value"><?= $taxaErros ?>%</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabela de desempenho por prova -->
            <div class="exams-performance">
                <h2>Desempenho por Prova</h2>
                <div class="table-responsive">
                    <table class="performance-table">
                        <thead>
                            <tr>
                                <th>Prova</th>
                                <th>Data</th>
                                <th>Acertos</th>
                                <th>Erros</th>
                                <th>Tempo</th>
                                <th>Pontuação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($provas)): ?>
                                <tr>
                                    <td colspan="6">Nenhuma prova realizada ainda.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($provas as $prova): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($prova['prova']) ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($prova['data_execucao'])) ?></td>
                                        <td><?= $prova['acertos'] ?></td>
                                        <td><?= $prova['erros'] ?></td>
                                        <td><?= formatarTempoInteligente($prova['tempo_gasto']) ?></td>
                                        <td><?= $prova['pontuacao'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Edição de Perfil -->
    <div id="modalEditar" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Editar Perfil</h2>
                <span class="close" onclick="fecharModalEditar()">&times;</span>
            </div>
            
            <div class="modal-body">
                <form id="formEditarPerfil">
                    <div class="form-group">
                        <label for="nome">Nome:</label>
                        <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($nomeUsuario) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($emailUsuario) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="senha_atual">Senha Atual (para confirmar alterações):</label>
                        <input type="password" id="senha_atual" name="senha_atual" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="nova_senha">Nova Senha (deixe em branco para manter a atual):</label>
                        <input type="password" id="nova_senha" name="nova_senha" placeholder="Mínimo 6 caracteres">
                        <small>Deixe em branco se não quiser alterar a senha</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmar_senha">Confirmar Nova Senha:</label>
                        <input type="password" id="confirmar_senha" name="confirmar_senha">
                    </div>
                    
                    <div id="mensagem-erro" style="display: none;"></div>
                    <div id="mensagem-sucesso" style="display: none;"></div>
                </form>
            </div>
            
            <div class="form-buttons">
                <button type="button" onclick="fecharModalEditar()" class="btn-cancelar">Cancelar</button>
                <button type="submit" form="formEditarPerfil" class="btn-salvar">Salvar Alterações</button>
            </div>
        </div>
    </div>

    <!-- Modal de Upload de Foto -->
    <div id="modalFoto" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Alterar Foto do Perfil</h2>
                <span class="close" onclick="fecharModalFoto()">&times;</span>
            </div>
            
            <div class="modal-body">
                <div class="photo-upload-container">
                    <img id="photo-preview" src="<?= $fotoPath ?>" alt="Preview" class="photo-preview">
                    
                    <input type="file" id="foto-input" class="file-input" accept="image/*">
                    
                    <button type="button" onclick="document.getElementById('foto-input').click()" class="btn-alterar-foto">
                        Escolher Foto
                    </button>
                    
                    <div style="margin-top: 15px;">
                        <small>Formatos suportados: JPG, PNG, GIF (Máx. 2MB)</small>
                    </div>
                    
                    <div id="mensagem-foto-erro" style="display: none; margin-top: 15px;"></div>
                    <div id="mensagem-foto-sucesso" style="display: none; margin-top: 15px;"></div>
                </div>
            </div>
            
            <div class="form-buttons">
                <button type="button" onclick="fecharModalFoto()" class="btn-cancelar">Cancelar</button>
                <button type="button" onclick="enviarFoto()" class="btn-salvar">Salvar Foto</button>
            </div>
        </div>
    </div>

    <script>
        // ========== MODAL FUNCTIONS ==========
        function abrirModalEditar() {
            document.getElementById('modalEditar').style.display = 'block';
            document.getElementById('mensagem-erro').style.display = 'none';
            document.getElementById('mensagem-sucesso').style.display = 'none';
            document.body.style.overflow = 'hidden';
        }

        function fecharModalEditar() {
            document.getElementById('modalEditar').style.display = 'none';
            document.body.style.overflow = 'auto';
            document.getElementById('senha_atual').value = '';
            document.getElementById('nova_senha').value = '';
            document.getElementById('confirmar_senha').value = '';
        }

        // ========== FUNÇÕES PARA FOTO DE PERFIL ==========
        let fotoSelecionada = null;

        function abrirModalFoto() {
            document.getElementById('modalFoto').style.display = 'block';
            document.getElementById('mensagem-foto-erro').style.display = 'none';
            document.getElementById('mensagem-foto-sucesso').style.display = 'none';
            document.body.style.overflow = 'hidden';
            
            // Configura o preview da foto atual
            const fotoAtual = document.getElementById('user-photo').src;
            document.getElementById('photo-preview').src = fotoAtual;
            fotoSelecionada = null;
        }

        function fecharModalFoto() {
            document.getElementById('modalFoto').style.display = 'none';
            document.body.style.overflow = 'auto';
            fotoSelecionada = null;
        }

        // Configura o input de arquivo
        document.getElementById('foto-input').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Verifica o tipo do arquivo
                if (!file.type.match('image.*')) {
                    alert('Por favor, selecione apenas imagens.');
                    return;
                }
                
                // Verifica o tamanho do arquivo (2MB máximo)
                if (file.size > 2 * 1024 * 1024) {
                    alert('A imagem deve ter no máximo 2MB.');
                    return;
                }
                
                fotoSelecionada = file;
                
                // Mostra preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('photo-preview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

        function enviarFoto() {
            if (!fotoSelecionada) {
                alert('Por favor, selecione uma foto.');
                return;
            }
            
            const formData = new FormData();
            formData.append('foto', fotoSelecionada);
            formData.append('user_id', <?= $_SESSION['user_id'] ?>);
            formData.append('action', 'upload_foto');
            
            const mensagemErro = document.getElementById('mensagem-foto-erro');
            const mensagemSucesso = document.getElementById('mensagem-foto-sucesso');
            
            mensagemErro.style.display = 'none';
            mensagemSucesso.style.display = 'none';
            
            console.log('Enviando foto para PerfilController...');
            
            const url = window.location.href;
            console.log('URL:', url);
            
            fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Status:', response.status);
                console.log('Content-Type:', response.headers.get('content-type'));
                
                // Primeiro veja o que está voltando como texto
                return response.text().then(text => {
                    console.log('Resposta completa:', text);
                    
                    // Tenta parsear como JSON
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('Não é JSON válido:', e);
                        throw new Error('Resposta não é JSON: ' + text.substring(0, 100));
                    }
                });
            })
            .then(data => {
                console.log('Resposta JSON:', data);
                if (data.success) {
                    mensagemSucesso.textContent = data.message || 'Foto atualizada com sucesso!';
                    mensagemSucesso.style.display = 'block';
                    
                    if (data.foto_url) {
                        const novaUrl = data.foto_url + '?t=' + new Date().getTime();
                        document.getElementById('user-photo').src = novaUrl;
                        document.getElementById('photo-preview').src = novaUrl;
                        console.log('Foto atualizada para:', novaUrl);
                    }
                    
                    setTimeout(() => {
                        fecharModalFoto();
                    }, 2000);
                } else {
                    mensagemErro.textContent = data.message || 'Erro ao atualizar foto.';
                    mensagemErro.style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Erro completo:', error);
                mensagemErro.textContent = 'Erro: ' + error.message;
                mensagemErro.style.display = 'block';
            });
        }

        // Fechar modais clicando fora
        window.onclick = function(event) {
            const modalEditar = document.getElementById('modalEditar');
            const modalFoto = document.getElementById('modalFoto');
            
            if (event.target === modalEditar) {
                fecharModalEditar();
            }
            if (event.target === modalFoto) {
                fecharModalFoto();
            }
        }

        // Fechar modais com ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                fecharModalEditar();
                fecharModalFoto();
            }
        });

        // Validação do formulário de edição
        document.getElementById('formEditarPerfil').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const novaSenha = document.getElementById('nova_senha').value;
            const confirmarSenha = document.getElementById('confirmar_senha').value;
            const mensagemErro = document.getElementById('mensagem-erro');
            const mensagemSucesso = document.getElementById('mensagem-sucesso');
            
            // Esconde mensagens anteriores
            mensagemErro.style.display = 'none';
            mensagemSucesso.style.display = 'none';
            
            // Validação de senha
            if (novaSenha !== '' && novaSenha.length < 6) {
                mensagemErro.textContent = 'A nova senha deve ter pelo menos 6 caracteres.';
                mensagemErro.style.display = 'block';
                return;
            }
            
            if (novaSenha !== '' && novaSenha !== confirmarSenha) {
                mensagemErro.textContent = 'As senhas não coincidem.';
                mensagemErro.style.display = 'block';
                return;
            }
            
            // Se passou na validação, envia o formulário via AJAX
            const formData = new FormData(this);
            
            fetch('<?= BASE_URL ?>?page=perfil&action=editar', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    mensagemSucesso.textContent = data.message || 'Perfil atualizado com sucesso!';
                    mensagemSucesso.style.display = 'block';
                    
                    if (data.novoNome) {
                        document.getElementById('user-name').textContent = data.novoNome;
                    }
                    
                    setTimeout(() => {
                        fecharModalEditar();
                    }, 2000);
                } else {
                    mensagemErro.textContent = data.message || 'Erro ao atualizar perfil.';
                    mensagemErro.style.display = 'block';
                }
            })
            .catch(error => {
                mensagemErro.textContent = 'Erro de conexão. Tente novamente.';
                mensagemErro.style.display = 'block';
            });
        });

        <?php
function formatarTempoInteligente($time_string) {
    if (empty($time_string)) return '0 seg.';
    
    // Converter TIME (HH:MM:SS) para segundos totais
    $partes = explode(':', $time_string);
    if (count($partes) !== 3) return '0 seg.';
    
    $horas = (int)$partes[0];
    $minutos = (int)$partes[1];
    $segundos = (int)$partes[2];
    
    $total_segundos = ($horas * 3600) + ($minutos * 60) + $segundos;
    
    // Formatar de forma inteligente
    if ($total_segundos < 60) {
        // Menos de 1 minuto: mostrar apenas segundos
        return $total_segundos . ' seg.';
    } elseif ($total_segundos < 3600) {
        // Menos de 1 hora: mostrar minutos e segundos
        $min = floor($total_segundos / 60);
        $seg = $total_segundos % 60;
        if ($seg > 0) {
            return $min . 'min ' . $seg . 'seg.';
        } else {
            return $min . 'min.';
        }
    } else {
        // 1 hora ou mais: mostrar horas, minutos e segundos
        $horas = floor($total_segundos / 3600);
        $minutos = floor(($total_segundos % 3600) / 60);
        $segundos = $total_segundos % 60;
        
        if ($minutos > 0 && $segundos > 0) {
            return $horas . 'h ' . $minutos . 'min ' . $segundos . 'seg.';
        } elseif ($minutos > 0) {
            return $horas . 'h ' . $minutos . 'min.';
        } elseif ($segundos > 0) {
            return $horas . 'h ' . $segundos . 'seg.';
        } else {
            return $horas . 'h.';
        }
    }
}
?>

        // ========== CONFIGURAÇÃO DOS TEMAS ==========
        const ASSETS_BY_PAGE = {
            'home': "<?= HOME_ASSETS ?>",
            'cadastro': "<?= CADASTRO_ASSETS ?>",
            'menuprovas': "<?= MENUPROVAS_ASSETS ?>",
            'perfil': "<?= PERFIL_ASSETS ?>",
            'prova1': "<?= PROVA1_ASSETS ?>",
            'prova2': "<?= PROVA2_ASSETS ?>",
            'prova3': "<?= PROVA3_ASSETS ?>",
            'default': "<?= ASSETS_URL ?>"
        };

        const temas = {
            "default": "style.css",
            "dark": "darkstyle.css",
            "light": "lightstyle.css"
        };

        const temaOrder = ["default", "dark", "light"];
        let currentTemaIndex = 0;

        // ========== FUNÇÕES DOS TEMAS ==========
        function detectCurrentPage() {
            const urlParams = new URLSearchParams(window.location.search);
            const pageParam = urlParams.get('page') || 'home';
            return pageParam in ASSETS_BY_PAGE ? pageParam : 'default';
        }

        function getSavedTheme() {
            return localStorage.getItem('siteTheme') || 'default';
        }

        function applyTheme(themeName) {
            const currentPage = detectCurrentPage();
            const assetsPath = ASSETS_BY_PAGE[currentPage];
            const themeFile = temas[themeName];
            const fullPath = `${assetsPath}css/${themeFile}`;

            let styleElement = document.getElementById('tema-estilo');
            if (!styleElement) {
                styleElement = document.createElement('link');
                styleElement.id = 'tema-estilo';
                styleElement.rel = 'stylesheet';
                document.head.appendChild(styleElement);
            }

            if (styleElement.href !== fullPath) {
                styleElement.onload = () => {
                    document.dispatchEvent(new CustomEvent('themeChanged'));
                };
                styleElement.href = fullPath;
            }

            localStorage.setItem('siteTheme', themeName);
            currentTemaIndex = temaOrder.indexOf(themeName);
        }

        function trocarEstilo() {
            if (detectCurrentPage() === 'home') {
                currentTemaIndex = (currentTemaIndex + 1) % temaOrder.length;
                const nextTheme = temaOrder[currentTemaIndex];
                applyTheme(nextTheme);

                if (typeof BroadcastChannel !== 'undefined') {
                    const channel = new BroadcastChannel('theme_channel');
                    channel.postMessage({
                        type: 'themeChanged',
                        theme: nextTheme
                    });
                }
            }
        }

        // ========== SCROLL REVEAL ==========
        function setupScrollReveal() {
            const elements = document.querySelectorAll(".scroll-reveal");
            let lastScrollTop = window.scrollY;

            function revealOnScroll() {
                const currentScrollTop = window.scrollY;
                const windowHeight = window.innerHeight;
                const middleScreen = windowHeight / 2;

                elements.forEach((element) => {
                    const elementTop = element.getBoundingClientRect().top;
                    const elementBottom = element.getBoundingClientRect().bottom;

                    if (elementTop < middleScreen && elementBottom > middleScreen) {
                        element.classList.add("show");
                    } else if (currentScrollTop < lastScrollTop) {
                        element.classList.remove("show");
                    }
                });

                lastScrollTop = currentScrollTop;
            }

            window.addEventListener("scroll", revealOnScroll);
            revealOnScroll();
        }

        // ========== INICIALIZAÇÃO ==========
        document.addEventListener("DOMContentLoaded", function() {
            applyTheme(getSavedTheme());

            setTimeout(() => {
                setupScrollReveal();
            }, 50);

            if (typeof BroadcastChannel !== 'undefined') {
                const channel = new BroadcastChannel('theme_channel');
                channel.addEventListener('message', (event) => {
                    if (event.data.type === 'themeChanged') {
                        applyTheme(event.data.theme);
                    }
                });
            }

            window.addEventListener('storage', function(event) {
                if (event.key === 'siteTheme') {
                    applyTheme(event.newValue);
                }
            });
        });

        document.addEventListener('themeChanged', () => {
            if (typeof setupScrollReveal === 'function') {
                setupScrollReveal();
            }
        });
    </script>
</body>
</html>