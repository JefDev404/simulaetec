<?php
// PerfilController.php

// DEBUG DETALHADO
file_put_contents(__DIR__ . '/../../upload_debug.log', 
    "=== " . date('Y-m-d H:i:s') . " ===\n" .
    "REQUEST_METHOD: " . $_SERVER['REQUEST_METHOD'] . "\n" .
    "POST action: " . ($_POST['action'] ?? 'NENHUM') . "\n" .
    "FILES: " . (isset($_FILES['foto']) ? 'SIM - ' . $_FILES['foto']['name'] : 'NÃO') . "\n" .
    "SESSION user_id: " . ($_SESSION['user_id'] ?? 'NÃO LOGADO') . "\n\n", 
    FILE_APPEND
);

// VERIFICA SE É UPLOAD DE FOTO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload_foto') {
    
    file_put_contents(__DIR__ . '/../../upload_debug.log', ">>> PROCESSANDO UPLOAD <<<\n", FILE_APPEND);
    
    // Inicia a sessão se não estiver iniciada
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Verifica se o usuário está logado
    if (!isset($_SESSION['user_id'])) {
        file_put_contents(__DIR__ . '/../../upload_debug.log', "ERRO: Usuário não logado\n\n", FILE_APPEND);
        echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
        exit();
    }
    
    require_once __DIR__ . '/../../database/Database.php';
    $db = new Database();
    
    $user_id = $_SESSION['user_id'];
    
    // Verifica se o arquivo foi enviado
    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        file_put_contents(__DIR__ . '/../../upload_debug.log', "ERRO: Nenhum arquivo válido\n\n", FILE_APPEND);
        echo json_encode(['success' => false, 'message' => 'Nenhuma foto enviada ou erro no upload']);
        exit();
    }
    
    try {
        // Caminho para salvar as fotos
        $uploadDir = __DIR__ . '/../../public/assets/imgs/usuarios/';
        
        file_put_contents(__DIR__ . '/../../upload_debug.log', "Upload dir: $uploadDir\n", FILE_APPEND);
        
        // Garante que a pasta existe
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
            file_put_contents(__DIR__ . '/../../upload_debug.log', "Pasta criada: $uploadDir\n", FILE_APPEND);
        }
        
        // Verifica se é uma imagem válida
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $fileType = $_FILES['foto']['type'];
        $fileSize = $_FILES['foto']['size'];
        
        file_put_contents(__DIR__ . '/../../upload_debug.log', "Tipo: $fileType, Tamanho: $fileSize\n", FILE_APPEND);
        
        if (!in_array($fileType, $allowedTypes)) {
            throw new Exception('Tipo de arquivo não permitido. Use apenas JPG, PNG ou GIF.');
        }
        
        // Verifica tamanho (2MB máximo)
        if ($fileSize > 2 * 1024 * 1024) {
            throw new Exception('A imagem deve ter no máximo 2MB.');
        }
        
        // Gera nome único para o arquivo
        $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $nomeArquivo = 'user_' . $user_id . '_' . time() . '.' . $extensao;
        $caminhoCompleto = $uploadDir . $nomeArquivo;
        
        file_put_contents(__DIR__ . '/../../upload_debug.log', "Salvando como: $caminhoCompleto\n", FILE_APPEND);
        
        // Move o arquivo
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $caminhoCompleto)) {
            file_put_contents(__DIR__ . '/../../upload_debug.log', "Arquivo movido com sucesso\n", FILE_APPEND);
            
            // Atualiza no banco
            $sql = "UPDATE tb_usuarios SET ds_foto = ? WHERE cd_usuario = ?";
            $stmt = $db->conn->prepare($sql);
            $stmt->bind_param("si", $nomeArquivo, $user_id);
            
            if ($stmt->execute()) {
                file_put_contents(__DIR__ . '/../../upload_debug.log', "Banco atualizado com sucesso\n", FILE_APPEND);
                
                $foto_url = BASE_URL . 'public/assets/imgs/usuarios/' . $nomeArquivo;
                
                file_put_contents(__DIR__ . '/../../upload_debug.log', "URL: $foto_url\n", FILE_APPEND);
                file_put_contents(__DIR__ . '/../../upload_debug.log', ">>> UPLOAD SUCESSO <<<\n\n", FILE_APPEND);
                
                echo json_encode([
                    'success' => true, 
                    'message' => 'Foto atualizada com sucesso!',
                    'foto_url' => $foto_url
                ]);
                exit();
            } else {
                // Remove o arquivo se deu erro no banco
                unlink($caminhoCompleto);
                throw new Exception('Erro ao salvar no banco de dados: ' . $db->conn->error);
            }
        } else {
            throw new Exception('Erro ao salvar a foto');
        }
        
    } catch (Exception $e) {
        file_put_contents(__DIR__ . '/../../upload_debug.log', "ERRO: " . $e->getMessage() . "\n\n", FILE_APPEND);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit();
    }
}

file_put_contents(__DIR__ . '/../../upload_debug.log', ">>> CONTINUANDO PÁGINA NORMAL <<<\n\n", FILE_APPEND);



require_once __DIR__ . '/../model/Usuario.php';

class PerfilController {
    
    public function index() {
        // Inicia a sessão com segurança
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Verifica se o usuário está logado
        if (!isset($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "?page=login");
            exit();
        }

        // Busca usuário usando o Model
        $usuario = Usuario::buscarPorId($_SESSION['user_id']);
        
        if (!$usuario) {
            header("Location: " . BASE_URL . "?page=logout");
            exit();
        }

        // Busca estatísticas usando o Model
        $estatisticasCompletas = Usuario::buscarEstatisticasDesempenho($_SESSION['user_id']);
        $estatisticas = $estatisticasCompletas['estatisticas'];
        $provas = $estatisticasCompletas['provas'];

        // Cálculos
        $totalAcertos = $estatisticas['total_acertos'] ?? 0;
        $totalErros = $estatisticas['total_erros'] ?? 0;
        $totalQuestoes = $totalAcertos + $totalErros;
        $taxaAcertos = $totalQuestoes > 0 ? round(($totalAcertos / $totalQuestoes) * 100) : 0;
        $taxaErros = $totalQuestoes > 0 ? round(($totalErros / $totalQuestoes) * 100) : 0;

        // Inclui a view
        require_once __DIR__ . '/../views/perfil.php';
    }

    public function editar() {
        // Inicia a sessão
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Verifica se é POST e se usuário está logado
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Requisição inválida']);
            exit();
        }

        $userId = $_SESSION['user_id'];
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $senhaAtual = $_POST['senha_atual'];
        $novaSenha = $_POST['nova_senha'];

        // Validações básicas
        if (empty($nome) || empty($email) || empty($senhaAtual)) {
            echo json_encode(['success' => false, 'message' => 'Todos os campos são obrigatórios']);
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Email inválido']);
            exit();
        }

        try {
            // Busca usuário atual para verificar senha
            $usuarioAtual = Usuario::buscarPorId($userId);
            if (!$usuarioAtual) {
                throw new Exception('Usuário não encontrado');
            }

            // Verificar se email já existe (excluindo o usuário atual)
            $db = new Database();
            $sqlCheckEmail = "SELECT cd_usuario FROM tb_usuarios WHERE ds_email = ? AND cd_usuario != ?";
            $stmtCheck = $db->conn->prepare($sqlCheckEmail);
            $stmtCheck->bind_param("si", $email, $userId);
            $stmtCheck->execute();
            $resultCheck = $stmtCheck->get_result();

            if ($resultCheck->num_rows > 0) {
                echo json_encode(['success' => false, 'message' => 'Este email já está em uso por outro usuário']);
                exit();
            }

            // Verificar senha atual
            $sqlSenha = "SELECT ds_senha FROM tb_usuarios WHERE cd_usuario = ?";
            $stmtSenha = $db->conn->prepare($sqlSenha);
            $stmtSenha->bind_param("i", $userId);
            $stmtSenha->execute();
            $resultSenha = $stmtSenha->get_result();
            $usuarioSenha = $resultSenha->fetch_assoc();

            if (!password_verify($senhaAtual, $usuarioSenha['ds_senha'])) {
                echo json_encode(['success' => false, 'message' => 'Senha atual incorreta']);
                exit();
            }

            // Preparar SQL para atualização
            if (!empty($novaSenha)) {
                // Atualizar com nova senha
                $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
                $sqlUpdate = "UPDATE tb_usuarios SET nm_usuario = ?, ds_email = ?, ds_senha = ? WHERE cd_usuario = ?";
                $stmtUpdate = $db->conn->prepare($sqlUpdate);
                $stmtUpdate->bind_param("sssi", $nome, $email, $senhaHash, $userId);
            } else {
                // Atualizar sem alterar senha
                $sqlUpdate = "UPDATE tb_usuarios SET nm_usuario = ?, ds_email = ? WHERE cd_usuario = ?";
                $stmtUpdate = $db->conn->prepare($sqlUpdate);
                $stmtUpdate->bind_param("ssi", $nome, $email, $userId);
            }

            if ($stmtUpdate->execute()) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Perfil atualizado com sucesso!',
                    'novoNome' => $nome
                ]);
            } else {
                throw new Exception('Erro ao atualizar perfil no banco de dados');
            }

        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
?>