<?php
class respostas_prova1Controller {
    private $db;
    private $debug_info = [];
    
    public function __construct() {
        $this->debug("CONSTRUCTOR INICIADO");
        
        if (!class_exists('Database')) {
            $this->debug("ERRO: Classe Database não encontrada");
            $this->returnError('Sistema temporariamente indisponível');
            exit;
        }
        
        try {
            $this->db = new Database();
            $this->debug("Database instanciado");
            
        } catch (Exception $e) {
            $this->debug("EXCEÇÃO no constructor: " . $e->getMessage());
            $this->returnError('Erro ao conectar com o banco');
            exit;
        }
    }
    
    private function debug($message) {
        $this->debug_info[] = $message;
        error_log($message);
    }
    
    public function salvarDesempenho() {
        $this->debug("salvarDesempenho() CHAMADO");
        
        header('Content-Type: application/json');
        
        try {
            $this->debug("Metodo: " . ($_SERVER['REQUEST_METHOD'] ?? 'NULL'));
            
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $this->debug("ERRO: Metodo nao e POST");
                $this->returnErrorWithDebug('Metodo nao permitido. Use POST.');
                return;
            }
            
            // Ler dados JSON
            $jsonInput = file_get_contents('php://input');
            $this->debug("JSON recebido: " . substr($jsonInput, 0, 500));
            
            if (empty($jsonInput)) {
                $this->debug("ERRO: Nenhum dado JSON recebido");
                $this->returnErrorWithDebug('Nenhum dado recebido');
                return;
            }
            
            $input = json_decode($jsonInput, true);
            
            if ($input === null) {
                $this->debug("ERRO: JSON invalido");
                $this->returnErrorWithDebug('Dados JSON invalidos');
                return;
            }
            
            $this->debug("JSON decodificado com sucesso");
            
            // Validar campos obrigatorios
            if (!isset($input['usuario_id'])) {
                $this->debug("ERRO: usuario_id nao encontrado");
                $this->returnErrorWithDebug('Dados incompletos: usuario_id e obrigatorio');
                return;
            }
            
            $usuario_id = (int)$input['usuario_id'];
            $usuario_nome = $input['usuario_nome'] ?? 'Usuario';
            $tempo_restante = (int)($input['tempo_restante'] ?? 0);
            $respostas = $input['respostas'] ?? [];
            $descricao_prova = $input['descricao_prova'] ?? 'Prova 1 sem. 2025';
            
            $this->debug("Dados: usuario_id=$usuario_id, respostas=" . count($respostas) . ", descricao=$descricao_prova");
            
            // Validar usuario
            $usuarioValido = $this->validarUsuario($usuario_id);
            if (!$usuarioValido) {
                $this->debug("ERRO: Usuario $usuario_id nao encontrado");
                $this->returnErrorWithDebug("Usuario nao encontrado");
                return;
            }
            
            $this->debug("Usuario validado com sucesso");
            
            // Processar correcao para 5 questoes
            $this->debug("Processando correcao para 5 questoes...");
            $resultado = $this->processarCorrecao5Questoes($respostas);
            
            // Calcular tempo utilizado
            $tempo_total = 1800; // 30 minutos em segundos
            $tempo_utilizado = $tempo_total - $tempo_restante;
            $this->debug("Tempo utilizado: $tempo_utilizado segundos");
            
            // Salvar no banco
            $this->debug("Salvando no banco...");
            $salvo = $this->salvarDesempenhoCompleto(
                $usuario_id,
                $usuario_nome,
                $resultado['acertos'],
                $resultado['erros'],
                $tempo_utilizado,
                $resultado['pontuacao'],
                $descricao_prova
            );
            
            if (!$salvo) {
                $this->debug("ERRO: Falha ao salvar no banco");
                $this->returnErrorWithDebug('Erro ao salvar desempenho');
                return;
            }
            
            $this->debug("Dados salvos com sucesso");
            
            // SUCESSO
            echo json_encode([
                'success' => true,
                'message' => 'Respostas processadas com sucesso!',
                'acertos' => $resultado['acertos'],
                'erros' => $resultado['erros'],
                'pontuacao' => $resultado['pontuacao'],
                'tempo_utilizado' => $this->formatarTempo($tempo_utilizado),
                'percentual_acertos' => $resultado['percentual_acertos'],
                'descricao_prova' => $descricao_prova,
                'debug_info' => $this->debug_info
            ]);
            
        } catch (Exception $e) {
            $this->debug("EXCEÇÃO: " . $e->getMessage());
            $this->returnErrorWithDebug($e->getMessage());
        }
    }
    
    private function validarUsuario($usuario_id) {
        try {
            $stmt = $this->db->conn->prepare("SELECT cd_usuario FROM tb_usuarios WHERE cd_usuario = ?");
            if (!$stmt) {
                $this->debug("Erro ao preparar statement: " . $this->db->conn->error);
                return false;
            }
            
            $stmt->bind_param("i", $usuario_id);
            $executado = $stmt->execute();
            
            if (!$executado) {
                $this->debug("Erro ao executar query: " . $stmt->error);
                $stmt->close();
                return false;
            }
            
            $result = $stmt->get_result();
            $exists = $result->num_rows > 0;
            $stmt->close();
            
            $this->debug("Usuario $usuario_id: " . ($exists ? 'ENCONTRADO' : 'NAO ENCONTRADO'));
            return $exists;
            
        } catch (Exception $e) {
            $this->debug("Excecao ao validar usuario: " . $e->getMessage());
            return false;
        }
    }
    
    private function processarCorrecao5Questoes($respostas) {
        // Gabarito para as 5 questoes
        $gabarito = ['C', 'D', 'D', 'B', 'D'];
        
        $acertos = 0;
        $erros = 0;
        $questoes_respondidas = 0;
        
        $this->debug("Processando " . count($respostas) . " respostas");
        
        foreach ($respostas as $resposta) {
            $questao_numero = $resposta['questao'] - 1; // Ajustar indice para array (0-4)
            
            if (isset($gabarito[$questao_numero])) {
                $resposta_usuario = $resposta['resposta'];
                $resposta_correta = $gabarito[$questao_numero];
                
                if (!empty($resposta_usuario)) {
                    $questoes_respondidas++;
                    
                    if ($resposta_usuario === $resposta_correta) {
                        $acertos++;
                        $this->debug("Questao " . ($questao_numero + 1) . ": CORRETA ($resposta_usuario)");
                    } else {
                        $erros++;
                        $this->debug("Questao " . ($questao_numero + 1) . ": ERRADA ($resposta_usuario), esperava: $resposta_correta");
                    }
                } else {
                    $this->debug("Questao " . ($questao_numero + 1) . ": NAO RESPONDIDA");
                }
            }
        }
        
        $pontuacao = ($acertos / 5) * 100; // Pontuacao em percentual
        $percentual_acertos = $questoes_respondidas > 0 ? round(($acertos / $questoes_respondidas) * 100, 1) : 0;
        
        $this->debug("Resultado: $acertos acertos, $erros erros, $questoes_respondidas respondidas, pontuacao: $pontuacao");
        
        return [
            'acertos' => $acertos,
            'erros' => $erros,
            'pontuacao' => round($pontuacao, 2),
            'questoes_respondidas' => $questoes_respondidas,
            'percentual_acertos' => $percentual_acertos,
            'total_questoes' => 5
        ];
    }
    
    private function salvarDesempenhoCompleto($usuario_id, $usuario_nome, $acertos, $erros, $tempo_gasto, $pontuacao, $descricao_prova) {
        try {
            // Converter segundos para TIME
            $horas = floor($tempo_gasto / 3600);
            $minutos = floor(($tempo_gasto % 3600) / 60);
            $segundos = $tempo_gasto % 60;
            $tempo_formatado = sprintf('%02d:%02d:%02d', $horas, $minutos, $segundos);
            
            // Buscar ou criar prova
            $cd_prova = $this->buscarOuCriarProva($descricao_prova);
            
            $this->debug("Salvando: prova_id=$cd_prova, descricao='$descricao_prova', tempo=$tempo_formatado, pontuacao=$pontuacao");

            $stmt = $this->db->conn->prepare("
                INSERT INTO tb_desempenho_provas 
                (cd_prova, cd_usuario, nm_usuario, ds_prova, nr_acertos, nr_erros, tmp_gasto, nr_pontuacao, dt_execucao) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            
            if (!$stmt) {
                $this->debug("Erro ao preparar INSERT: " . $this->db->conn->error);
                return false;
            }
            
            $stmt->bind_param("iissiisd", 
                $cd_prova, 
                $usuario_id, 
                $usuario_nome, 
                $descricao_prova, 
                $acertos, 
                $erros, 
                $tempo_formatado,
                $pontuacao
            );
            
            $result = $stmt->execute();
            
            if (!$result) {
                $this->debug("Erro ao executar INSERT: " . $stmt->error);
                $stmt->close();
                return false;
            }
            
            $inserted_id = $stmt->insert_id;
            $stmt->close();
            
            $this->debug("INSERT realizado! ID: $inserted_id");
            return true;
            
        } catch (Exception $e) {
            $this->debug("Excecao ao salvar: " . $e->getMessage());
            return false;
        }
    }
    
    private function buscarOuCriarProva($descricao_prova) {
        try {
            // Primeiro, tenta buscar a prova existente
            $stmt = $this->db->conn->prepare("SELECT cd_prova FROM tb_prova WHERE ds_prova = ? LIMIT 1");
            $stmt->bind_param("s", $descricao_prova);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $stmt->close();
                $this->debug("Prova encontrada: ID " . $row['cd_prova']);
                return $row['cd_prova'];
            }
            $stmt->close();
            
            // Se nao existe, cria uma nova
            $stmt = $this->db->conn->prepare("
                INSERT INTO tb_prova (ds_prova, ds_descricao, nr_questoes, vl_pontuacao_maxima, tmp_duracao) 
                VALUES (?, ?, 5, 100.00, '00:30:00')
            ");
            $stmt->bind_param("ss", $descricao_prova, $descricao_prova);
            $stmt->execute();
            $cd_prova = $stmt->insert_id;
            $stmt->close();
            
            $this->debug("Nova prova criada: ID $cd_prova");
            return $cd_prova;
            
        } catch (Exception $e) {
            $this->debug("Erro ao buscar/criar prova: " . $e->getMessage());
            return 1; // Retorna ID padrao em caso de erro
        }
    }
    
    private function formatarTempo($segundos) {
        $horas = floor($segundos / 3600);
        $minutos = floor(($segundos % 3600) / 60);
        $segundos = $segundos % 60;
        return sprintf('%02d:%02d:%02d', $horas, $minutos, $segundos);
    }
    
    private function returnErrorWithDebug($message) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => $message,
            'debug_info' => $this->debug_info
        ]);
    }
    
    private function returnError($message) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => $message
        ]);
    }
}
?>