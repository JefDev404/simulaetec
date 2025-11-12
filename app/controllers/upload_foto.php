<?php
// Habilita erros para debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Headers para CORS e JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Log para debug
file_put_contents('debug_upload.log', "Iniciando upload...\n", FILE_APPEND);

if (!isset($_SESSION['user_id'])) {
    file_put_contents('debug_upload.log', "Usuário não logado\n", FILE_APPEND);
    echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
    exit();
}

$user_id = $_SESSION['user_id'];
file_put_contents('debug_upload.log', "User ID: $user_id\n", FILE_APPEND);

// Verifica se o arquivo foi enviado
if (!isset($_FILES['foto'])) {
    file_put_contents('debug_upload.log', "Nenhum arquivo enviado\n", FILE_APPEND);
    echo json_encode(['success' => false, 'message' => 'Nenhuma foto enviada']);
    exit();
}

// Verifica erros de upload
if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
    $error_message = 'Erro no upload: ';
    switch ($_FILES['foto']['error']) {
        case UPLOAD_ERR_INI_SIZE:
            $error_message .= 'Arquivo muito grande';
            break;
        case UPLOAD_ERR_FORM_SIZE:
            $error_message .= 'Arquivo muito grande no formulário';
            break;
        case UPLOAD_ERR_PARTIAL:
            $error_message .= 'Upload parcial';
            break;
        case UPLOAD_ERR_NO_FILE:
            $error_message .= 'Nenhum arquivo enviado';
            break;
        case UPLOAD_ERR_NO_TMP_DIR:
            $error_message .= 'Pasta temporária não encontrada';
            break;
        case UPLOAD_ERR_CANT_WRITE:
            $error_message .= 'Não foi possível escrever no disco';
            break;
        default:
            $error_message .= 'Erro desconhecido';
    }
    file_put_contents('debug_upload.log', "Erro upload: {$error_message}\n", FILE_APPEND);
    echo json_encode(['success' => false, 'message' => $error_message]);
    exit();
}

file_put_contents('debug_upload.log', "Arquivo recebido: " . $_FILES['foto']['name'] . "\n", FILE_APPEND);

try {
    require_once __DIR__ . '/../../database/Database.php';
    $db = new Database();
    
    // CAMINHO CORRETO - baseado na sua estrutura
    $uploadDir = __DIR__ . '/../../public/assets/imgs/usuarios/';
    file_put_contents('debug_upload.log', "Diretório de upload: $uploadDir\n", FILE_APPEND);
    
    // Garante que a pasta existe
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            throw new Exception('Não foi possível criar o diretório de upload: ' . $uploadDir);
        }
        file_put_contents('debug_upload.log', "Diretório criado: $uploadDir\n", FILE_APPEND);
    }
    
    // Verifica se é uma imagem válida
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $fileType = $_FILES['foto']['type'];
    $fileSize = $_FILES['foto']['size'];
    
    file_put_contents('debug_upload.log', "Tipo do arquivo: $fileType, Tamanho: $fileSize\n", FILE_APPEND);
    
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
    
    file_put_contents('debug_upload.log', "Tentando salvar em: $caminhoCompleto\n", FILE_APPEND);
    
    // Move o arquivo
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $caminhoCompleto)) {
        file_put_contents('debug_upload.log', "Arquivo movido com sucesso\n", FILE_APPEND);
        
        // Atualiza no banco
        $sql = "UPDATE tb_usuarios SET ds_foto = ? WHERE cd_usuario = ?";
        $stmt = $db->conn->prepare($sql);
        $stmt->bind_param("si", $nomeArquivo, $user_id);
        
        if ($stmt->execute()) {
            file_put_contents('debug_upload.log', "Banco atualizado com sucesso\n", FILE_APPEND);
            
            // Define a URL base correta - AJUSTE CONFORME SEU AMBIENTE
            // Para USBWebserver v8.6.5, o caminho provavelmente é:
            $foto_url = 'http://localhost/simulaetec/public/assets/imgs/usuarios/' . $nomeArquivo;
            
            echo json_encode([
                'success' => true, 
                'message' => 'Foto atualizada com sucesso!',
                'foto_url' => $foto_url
            ]);
            file_put_contents('debug_upload.log', "Resposta enviada com sucesso\n", FILE_APPEND);
        } else {
            // Remove o arquivo se deu erro no banco
            unlink($caminhoCompleto);
            throw new Exception('Erro ao salvar no banco de dados: ' . $db->conn->error);
        }
    } else {
        throw new Exception('Erro ao mover o arquivo para o diretório de destino');
    }
    
} catch (Exception $e) {
    file_put_contents('debug_upload.log', "Erro: " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>