<?php

namespace MufazaCloud\Controllers;

use MufazaCloud\Config\Database;
use MufazaCloud\Models\Usuario;

class AuthController
{
    private Usuario $usuario;

    public function __construct()
    {
        $database = new Database();
        $db = $database->getConnection();
        $this->usuario = new Usuario($db);
    }

    // Método para processar login
    public function login(string $email, string $senha): array
    {
        try {
            // Validações básicas
            if (empty($email) || empty($senha)) {
                return [
                    'success' => false,
                    'message' => 'Email e senha são obrigatórios'
                ];
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return [
                    'success' => false,
                    'message' => 'Email inválido'
                ];
            }

            // Tentar fazer login
            $result = $this->usuario->login($email, $senha);

            if ($result) {
                // Iniciar sessão
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                $_SESSION['user_id'] = $result['id'];
                $_SESSION['user_name'] = $result['nome'];
                $_SESSION['user_artistico'] = $result['nome_artistico'];
                $_SESSION['user_email'] = $result['email'];
                $_SESSION['logged_in'] = true;

                return [
                    'success' => true,
                    'message' => 'Login realizado com sucesso!',
                    'user' => [
                        'id' => $result['id'],
                        'nome' => $result['nome'],
                        'nome_artistico' => $result['nome_artistico']
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Email ou senha incorretos'
                ];
            }
        } catch (\Exception $e) {
            error_log("Erro no login: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro interno do servidor'
            ];
        }
    }

    // Método para processar registro
    public function register(array $dados): array
    {
        try {
            // Validações
            $erros = $this->validarDadosRegistro($dados);
            if (!empty($erros)) {
                return [
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $erros
                ];
            }

            // Verificar se email já existe
            if ($this->usuario->emailExists($dados['email'])) {
                return [
                    'success' => false,
                    'message' => 'Este email já está cadastrado'
                ];
            }

            // Configurar usuário
            $this->usuario->setNome($dados['nome']);
            $this->usuario->setEmail($dados['email']);
            $this->usuario->setSenha($dados['senha']);
            $this->usuario->setNomeArtistico($dados['nome_artistico']);
            $this->usuario->setBiografia($dados['biografia'] ?? '');

            // Criar usuário
            if ($this->usuario->create()) {
                return [
                    'success' => true,
                    'message' => 'Usuário cadastrado com sucesso!'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Erro ao cadastrar usuário'
                ];
            }
        } catch (\Exception $e) {
            error_log("Erro no registro: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro interno do servidor'
            ];
        }
    }

    // Método para logout
    public function logout(): array
    {
        try {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            // Limpar todas as variáveis de sessão
            $_SESSION = array();

            // Destruir a sessão
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params["path"],
                    $params["domain"],
                    $params["secure"],
                    $params["httponly"]
                );
            }

            session_destroy();

            return [
                'success' => true,
                'message' => 'Logout realizado com sucesso!'
            ];
        } catch (\Exception $e) {
            error_log("Erro no logout: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro interno do servidor'
            ];
        }
    }

    // Método para verificar se usuário está logado
    public function isLoggedIn(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    // Método para obter dados do usuário logado
    public function getCurrentUser(): ?array
    {
        if (!$this->isLoggedIn()) {
            return null;
        }

        return [
            'id' => $_SESSION['user_id'],
            'nome' => $_SESSION['user_name'],
            'nome_artistico' => $_SESSION['user_artistico'],
            'email' => $_SESSION['user_email']
        ];
    }

    // Método para atualizar perfil
    public function updateProfile(array $dados): array
    {
        try {
            if (!$this->isLoggedIn()) {
                return [
                    'success' => false,
                    'message' => 'Usuário não está logado'
                ];
            }

            $userId = $_SESSION['user_id'];

            // Validações básicas
            if (empty($dados['nome']) || empty($dados['nome_artistico'])) {
                return [
                    'success' => false,
                    'message' => 'Nome e nome artístico são obrigatórios'
                ];
            }

            // Verificar se email já existe (excluindo o usuário atual)
            if (isset($dados['email']) && $this->usuario->emailExists($dados['email'], $userId)) {
                return [
                    'success' => false,
                    'message' => 'Este email já está sendo usado por outro usuário'
                ];
            }

            // Configurar usuário
            $this->usuario->setId($userId);
            $this->usuario->setNome($dados['nome']);
            $this->usuario->setNomeArtistico($dados['nome_artistico']);
            $this->usuario->setBiografia($dados['biografia'] ?? '');

            // Atualizar usuário
            if ($this->usuario->update()) {
                // Atualizar sessão
                $_SESSION['user_name'] = $dados['nome'];
                $_SESSION['user_artistico'] = $dados['nome_artistico'];

                return [
                    'success' => true,
                    'message' => 'Perfil atualizado com sucesso!'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Erro ao atualizar perfil'
                ];
            }
        } catch (\Exception $e) {
            error_log("Erro ao atualizar perfil: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro interno do servidor'
            ];
        }
    }

    // Validação dos dados de registro
    private function validarDadosRegistro(array $dados): array
    {
        $erros = [];

        if (empty($dados['nome']) || strlen($dados['nome']) < 2) {
            $erros[] = 'Nome deve ter pelo menos 2 caracteres';
        }

        if (empty($dados['email']) || !filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            $erros[] = 'Email inválido';
        }

        if (empty($dados['senha']) || strlen($dados['senha']) < 6) {
            $erros[] = 'Senha deve ter pelo menos 6 caracteres';
        }

        if (empty($dados['nome_artistico']) || strlen($dados['nome_artistico']) < 2) {
            $erros[] = 'Nome artístico deve ter pelo menos 2 caracteres';
        }

        return $erros;
    }
}
