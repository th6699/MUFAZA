<?php
// Carregar autoloader do Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Carregar variáveis de ambiente
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Iniciar sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configurar headers
header('Content-Type: text/html; charset=utf-8');

// Importar controllers
use MufazaCloud\Controllers\AuthController;
use MufazaCloud\Controllers\MusicaController;
use MufazaCloud\Controllers\PlaylistController;

// Instanciar controllers
$authController = new AuthController();
$musicaController = new MusicaController();
$playlistController = new PlaylistController();

// Roteamento simples
$action = $_GET['action'] ?? 'home';
$controller = $_GET['controller'] ?? 'home';

// Verificar se é uma requisição AJAX
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

try {
    switch ($controller) {
        case 'auth':
            switch ($action) {
                case 'login':
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $email = $_POST['email'] ?? '';
                        $senha = $_POST['senha'] ?? '';
                        $result = $authController->login($email, $senha);

                        if ($isAjax) {
                            echo json_encode($result);
                            exit;
                        }

                        if ($result['success']) {
                            header('Location: index.php?controller=home');
                            exit;
                        } else {
                            $error = $result['message'];
                            include '../views/auth/login.php';
                        }
                    } else {
                        include '../views/auth/login.php';
                    }
                    break;

                case 'register':
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $dados = [
                            'nome' => $_POST['nome'] ?? '',
                            'email' => $_POST['email'] ?? '',
                            'senha' => $_POST['senha'] ?? '',
                            'nome_artistico' => $_POST['nome_artistico'] ?? '',
                            'biografia' => $_POST['biografia'] ?? ''
                        ];

                        $result = $authController->register($dados);

                        if ($isAjax) {
                            echo json_encode($result);
                            exit;
                        }

                        if ($result['success']) {
                            header('Location: index.php?controller=auth&action=login&message=' . urlencode($result['message']));
                            exit;
                        } else {
                            $error = $result['message'];
                            $errors = $result['errors'] ?? [];
                            include '../views/auth/register.php';
                        }
                    } else {
                        include '../views/auth/register.php';
                    }
                    break;

                case 'logout':
                    $result = $authController->logout();
                    header('Location: index.php');
                    exit;
                    break;

                case 'profile':
                    if (!$authController->isLoggedIn()) {
                        header('Location: index.php?controller=auth&action=login');
                        exit;
                    }

                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $dados = [
                            'nome' => $_POST['nome'] ?? '',
                            'nome_artistico' => $_POST['nome_artistico'] ?? '',
                            'biografia' => $_POST['biografia'] ?? ''
                        ];

                        $result = $authController->updateProfile($dados);

                        if ($isAjax) {
                            echo json_encode($result);
                            exit;
                        }

                        if ($result['success']) {
                            $success = $result['message'];
                        } else {
                            $error = $result['message'];
                        }
                    }

                    $user = $authController->getCurrentUser();
                    include '../views/auth/profile.php';
                    break;

                default:
                    header('Location: index.php?controller=auth&action=login');
                    exit;
            }
            break;

        case 'musicas':
            switch ($action) {
                case 'list':
                    $result = $musicaController->listarMusicas();
                    $musicas = $result['success'] ? $result['musicas'] : [];
                    include '../views/musicas/list.php';
                    break;

                case 'view':
                    $id = (int) ($_GET['id'] ?? 0);
                    if ($id > 0) {
                        $result = $musicaController->buscarMusica($id);
                        if ($result['success']) {
                            $musica = $result['musica'];
                            include '../views/musicas/view.php';
                        } else {
                            include '../views/errors/404.php';
                        }
                    } else {
                        include '../views/errors/404.php';
                    }
                    break;

                case 'search':
                    $termo = $_GET['q'] ?? '';
                    if (!empty($termo)) {
                        $result = $musicaController->buscarMusicas($termo);
                        $musicas = $result['success'] ? $result['musicas'] : [];
                        $termoBusca = $termo;
                    } else {
                        $result = $musicaController->listarMusicas();
                        $musicas = $result['success'] ? $result['musicas'] : [];
                        $termoBusca = '';
                    }
                    include '../views/musicas/search.php';
                    break;

                case 'genre':
                    $generoId = (int) ($_GET['id'] ?? 0);
                    if ($generoId > 0) {
                        $result = $musicaController->buscarPorGenero($generoId);
                        if ($result['success']) {
                            $musicas = $result['musicas'];
                            $genero = $result['genero'];
                            include '../views/musicas/genre.php';
                        } else {
                            include '../views/errors/404.php';
                        }
                    } else {
                        include '../views/errors/404.php';
                    }
                    break;

                default:
                    header('Location: index.php?controller=musicas&action=list');
                    exit;
            }
            break;

        case 'playlists':
            if (!$authController->isLoggedIn()) {
                header('Location: index.php?controller=auth&action=login');
                exit;
            }

            $user = $authController->getCurrentUser();

            switch ($action) {
                case 'list':
                    $result = $playlistController->buscarPlaylistsUsuario($user['id']);
                    $playlists = $result['success'] ? $result['playlists'] : [];
                    include '../views/playlists/list.php';
                    break;

                case 'view':
                    $id = (int) ($_GET['id'] ?? 0);
                    if ($id > 0) {
                        $result = $playlistController->buscarPlaylist($id);
                        if ($result['success']) {
                            $playlist = $result['playlist'];
                            include '../views/playlists/view.php';
                        } else {
                            include '../views/errors/404.php';
                        }
                    } else {
                        include '../views/errors/404.php';
                    }
                    break;

                case 'create':
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $dados = [
                            'nome' => $_POST['nome'] ?? '',
                            'descricao' => $_POST['descricao'] ?? '',
                            'usuario_id' => $user['id']
                        ];

                        $result = $playlistController->criarPlaylist($dados);

                        if ($isAjax) {
                            echo json_encode($result);
                            exit;
                        }

                        if ($result['success']) {
                            header('Location: index.php?controller=playlists&action=list&message=' . urlencode($result['message']));
                            exit;
                        } else {
                            $error = $result['message'];
                        }
                    }
                    include '../views/playlists/create.php';
                    break;

                default:
                    header('Location: index.php?controller=playlists&action=list');
                    exit;
            }
            break;

        case 'api':
            // Endpoints da API para AJAX
            if (!$isAjax) {
                http_response_code(400);
                echo json_encode(['error' => 'Requisição inválida']);
                exit;
            }

            $apiAction = $_GET['api_action'] ?? '';

            switch ($apiAction) {
                case 'toggle_like':
                    if (!$authController->isLoggedIn()) {
                        echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
                        exit;
                    }

                    $musicaId = (int) ($_POST['musica_id'] ?? 0);
                    $usuarioId = $authController->getCurrentUser()['id'];

                    if ($musicaId > 0) {
                        $result = $musicaController->toggleLike($musicaId, $usuarioId);
                        echo json_encode($result);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'ID da música inválido']);
                    }
                    break;

                case 'add_comment':
                    if (!$authController->isLoggedIn()) {
                        echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
                        exit;
                    }

                    $musicaId = (int) ($_POST['musica_id'] ?? 0);
                    $usuarioId = $authController->getCurrentUser()['id'];
                    $conteudo = $_POST['conteudo'] ?? '';

                    if ($musicaId > 0 && !empty($conteudo)) {
                        $result = $musicaController->adicionarComentario($musicaId, $usuarioId, $conteudo);
                        echo json_encode($result);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
                    }
                    break;

                case 'add_to_playlist':
                    if (!$authController->isLoggedIn()) {
                        echo json_encode(['success' => false, 'message' => 'Usuário não logado']);
                        exit;
                    }

                    $playlistId = (int) ($_POST['playlist_id'] ?? 0);
                    $musicaId = (int) ($_POST['musica_id'] ?? 0);
                    $usuarioId = $authController->getCurrentUser()['id'];

                    if ($playlistId > 0 && $musicaId > 0) {
                        $result = $playlistController->adicionarMusica($playlistId, $musicaId, $usuarioId);
                        echo json_encode($result);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
                    }
                    break;

                default:
                    http_response_code(404);
                    echo json_encode(['error' => 'Endpoint não encontrado']);
            }
            exit;

        case 'home':
        default:
            // Página inicial
            $result = $musicaController->getMusicasPopulares();
            $musicasPopulares = $result['success'] ? $result['musicas'] : [];

            $result = $musicaController->listarGeneros();
            $generos = $result['success'] ? $result['generos'] : [];

            include '../views/layouts/header.php';
            include '../views/home.php';
            include '../views/layouts/footer.php';
            break;
    }
} catch (Exception $e) {
    error_log("Erro na aplicação: " . $e->getMessage());

    if ($isAjax) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Erro interno do servidor']);
    } else {
        include '../views/errors/500.php';
    }
}
