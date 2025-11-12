<?php
class AuthController {

    public function login() {
        // Garante que a sessão foi iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';

            try {
                $userId = Usuario::autenticar($email, $senha);
                
                if ($userId) {
                    // Garante sessão segura
                    session_regenerate_id(true); // Evita fixação de sessão

                    $_SESSION['user_id'] = $userId;

                    header("Location: " . BASE_URL . "?page=perfil");
                    exit();
                } else {
                    return "E-mail ou senha inválidos.";
                }
            } catch (Exception $e) {
                // Log do erro (em produção)
                error_log("Erro no login: " . $e->getMessage());
                return "Erro ao processar login. Tente novamente.";
            }
        }
        return null;
    }

    public function logout() {
        // Inicia a sessão caso ainda não esteja
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Limpa todas as variáveis da sessão
        $_SESSION = [];

        // Remove o cookie de sessão
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Destroi a sessão
        session_destroy();

        // Redireciona para a página inicial
        header("Location: " . BASE_URL . "?page=home");
        exit();
    }

    public function cadastro() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = $_POST['nome'] ?? '';
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';
            $confirmarSenha = $_POST['confirmar_senha'] ?? '';

            // Validações básicas
            if (empty($nome) || empty($email) || empty($senha)) {
                return "Todos os campos são obrigatórios.";
            }

            if ($senha !== $confirmarSenha) {
                return "As senhas não coincidem.";
            }

            if (strlen($senha) < 6) {
                return "A senha deve ter pelo menos 6 caracteres.";
            }

            try {
                $usuario = new Usuario($nome, $email, $senha);
                $resultado = $usuario->salvar();

                if ($resultado === true) {
                    // Redireciona para login após cadastro bem-sucedido
                    header("Location: " . BASE_URL . "?page=login&sucesso=1");
                    exit();
                } else {
                    return "Erro ao cadastrar usuário. E-mail já existe.";
                }
            } catch (Exception $e) {
                error_log("Erro no cadastro: " . $e->getMessage());
                return "Erro ao processar cadastro. Tente novamente.";
            }
        }
        return null;
    }
}