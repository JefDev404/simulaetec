<?php
require_once __DIR__ . '/../../database/Database.php';

class Usuario {
    private $nome;
    private $email;
    private $senha;
    private $db;

    public function __construct($nome, $email, $senha) {
        $this->nome = $this->sanitizarNome($nome);
        $this->email = $this->validarEmail($email);
        $this->senha = password_hash($senha, PASSWORD_DEFAULT);
        $this->db = new Database();
    }

    public function salvar() {
        $sql = "INSERT INTO tb_usuarios(nm_usuario, ds_email, ds_senha) VALUES (?, ?, ?)";
        $stmt = $this->db->conn->prepare($sql);
    
        if (!$stmt) {
            throw new Exception("Erro ao preparar consulta: ". $this->db->conn->error);
        }
    
        $stmt->bind_param("sss", $this->nome, $this->email, $this->senha);
    
        try {
            if (!$stmt->execute()) {
                throw new Exception("Erro ao salvar usuário: " . $stmt->error);
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                return "erro";
            }
            throw $e;
        }
    
        return true;
    }
    
    public static function autenticar($email, $senha) {
        $db = new Database();
        $sql = "SELECT cd_usuario, ds_senha FROM tb_usuarios WHERE ds_email = ? LIMIT 1";
        
        $stmt = $db->conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Erro ao preparar consulta de autenticação");
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();
            if (password_verify($senha, $usuario['ds_senha'])) {
                return $usuario['cd_usuario'];
            }
        }
        
        return false;
    }

    public static function buscarPorId($id) {
        if (!class_exists('Database')) {
            require_once __DIR__ . '/../../database/Database.php';
        }
        
        $db = new Database();
        
        // CORREÇÃO: Use cd_usuario que é o nome real da coluna
        $sql = "SELECT cd_usuario, nm_usuario, ds_email, dt_criacao FROM tb_usuarios WHERE cd_usuario = ? LIMIT 1";
        
        $stmt = $db->conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Erro ao preparar consulta: " . $db->conn->error);
        }

        $stmt->bind_param("i", $id);
        
        if (!$stmt->execute()) {
            throw new Exception("Erro ao executar consulta: " . $stmt->error);
        }
        
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();
            
            // CORREÇÃO: Mapeia cd_usuario para 'id' que o código espera
            return [
                'id' => $usuario['cd_usuario'],        // cd_usuario vira 'id'
                'nome' => $usuario['nm_usuario'],      // nm_usuario vira 'nome'  
                'email' => $usuario['ds_email'],       // ds_email vira 'email'
                'criado_em' => $usuario['dt_criacao']  // dt_criacao vira 'criado_em'
            ];
        }
        
        return null;
    }

    public static function buscarEstatisticasDesempenho($usuarioId) {
        $db = new Database();

        // Estatísticas gerais
        $sql1 = "
            SELECT 
                COUNT(*) as total_provas,
                COALESCE(AVG(tmp_gasto), 0) as tempo_medio,
                COALESCE(SUM(nr_acertos), 0) as total_acertos,
                COALESCE(SUM(nr_erros), 0) as total_erros,
                COALESCE(SUM(nr_acertos + nr_erros), 0) as total_questoes
            FROM tb_desempenho_provas
            WHERE cd_usuario = ?
        ";

        $stmt = $db->conn->prepare($sql1);
        if (!$stmt) {
            throw new Exception("Erro ao preparar consulta: " . $db->conn->error);
        }

        $stmt->bind_param('i', $usuarioId);
        $stmt->execute();
        $resultado1 = $stmt->get_result();
        $estatisticas = $resultado1->fetch_assoc();

        // Provas individuais - CORREÇÃO: usando ds_prova em vez de cd_prova
        $sql2 = "
            SELECT 
                ds_prova as prova,
                dt_execucao as data_execucao,
                nr_acertos as acertos,
                nr_erros as erros,
                tmp_gasto as tempo_gasto,
                nr_pontuacao as pontuacao
            FROM tb_desempenho_provas 
            WHERE cd_usuario = ? 
            ORDER BY dt_execucao DESC
        ";
        
        $stmt2 = $db->conn->prepare($sql2);
        if (!$stmt2) {
            throw new Exception("Erro ao preparar consulta: " . $db->conn->error);
        }

        $stmt2->bind_param('i', $usuarioId);
        $stmt2->execute();
        $resultado2 = $stmt2->get_result();

        $provas = [];
        while ($row = $resultado2->fetch_assoc()) {
            $provas[] = $row;
        }

        return [
            'estatisticas' => $estatisticas,
            'provas' => $provas
        ];
    }

    private function sanitizarNome($nome) {
        $nome = trim($nome);
        return filter_var($nome, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }

    private function validarEmail($email) {
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Email inválido");
        }
        return $email;
    }
}
?>