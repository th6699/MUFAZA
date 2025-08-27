<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $_ENV['APP_NAME'] ?? 'MufazaCloud' ?> - Plataforma Musical</title>

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-music me-2"></i>
                <?= $_ENV['APP_NAME'] ?? 'MufazaCloud' ?>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i>Início
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=musicas&action=list">
                            <i class="fas fa-list me-1"></i>Músicas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=musicas&action=search">
                            <i class="fas fa-search me-1"></i>Buscar
                        </a>
                    </li>
                    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?controller=playlists&action=list">
                                <i class="fas fa-heart me-1"></i>Minhas Playlists
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>

                <!-- Barra de pesquisa -->
                <form class="d-flex me-3" action="index.php" method="GET">
                    <input type="hidden" name="controller" value="musicas">
                    <input type="hidden" name="action" value="search">
                    <input class="form-control me-2" type="search" name="q" placeholder="Buscar músicas, artistas..."
                        value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" aria-label="Search">
                    <button class="btn btn-outline-light" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <!-- Menu do usuário -->
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user me-1"></i>
                                <?= htmlspecialchars($_SESSION['user_artistico']) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li>
                                    <a class="dropdown-item" href="index.php?controller=auth&action=profile">
                                        <i class="fas fa-user-edit me-2"></i>Meu Perfil
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="index.php?controller=playlists&action=create">
                                        <i class="fas fa-plus me-2"></i>Nova Playlist
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item" href="index.php?controller=auth&action=logout">
                                        <i class="fas fa-sign-out-alt me-2"></i>Sair
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?controller=auth&action=login">
                                <i class="fas fa-sign-in-alt me-1"></i>Entrar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?controller=auth&action=register">
                                <i class="fas fa-user-plus me-1"></i>Cadastrar
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Player de áudio fixo na parte inferior -->
    <div id="audio-player" class="audio-player">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <!-- Informações da música atual -->
                    <div class="track-info">
                        <div class="track-cover">
                            <img id="current-cover" src="assets/images/default-cover.jpg" alt="Capa da música">
                        </div>
                        <div class="track-details">
                            <div id="current-title" class="track-title">Nenhuma música selecionada</div>
                            <div id="current-artist" class="track-artist">-</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <!-- Controles do player -->
                    <div class="player-controls text-center">
                        <div class="control-buttons mb-2">
                            <button id="prev-btn" class="btn btn-outline-light btn-sm" disabled>
                                <i class="fas fa-step-backward"></i>
                            </button>
                            <button id="play-btn" class="btn btn-primary btn-lg mx-2">
                                <i class="fas fa-play"></i>
                            </button>
                            <button id="next-btn" class="btn btn-outline-light btn-sm" disabled>
                                <i class="fas fa-step-forward"></i>
                            </button>
                        </div>

                        <!-- Barra de progresso -->
                        <div class="progress-container">
                            <span id="current-time" class="time-display">0:00</span>
                            <div class="progress">
                                <div id="progress-bar" class="progress-bar" role="progressbar" style="width: 0%"></div>
                            </div>
                            <span id="total-time" class="time-display">0:00</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <!-- Controles adicionais -->
                    <div class="additional-controls text-end">
                        <div class="volume-control mb-2">
                            <i class="fas fa-volume-up me-2"></i>
                            <input type="range" id="volume-slider" class="form-range" min="0" max="100" value="100">
                        </div>

                        <div class="playlist-toggle">
                            <button id="playlist-toggle-btn" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-list"></i> Playlist
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Áudio HTML5 -->
        <audio id="audio-element" preload="metadata">
            Seu navegador não suporta o elemento de áudio.
        </audio>
    </div>

    <!-- Container principal com margem para o navbar fixo -->
    <div class="main-container">
        <div class="container mt-5 pt-4">
            <!-- Mensagens de alerta -->
            <?php if (isset($_GET['message'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_GET['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($success) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>