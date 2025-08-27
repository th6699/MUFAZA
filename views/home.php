<!-- Hero Section -->
<div class="hero-section text-center py-5 mb-5">
    <div class="hero-content">
        <h1 class="display-4 fw-bold text-white mb-4">
            <i class="fas fa-music me-3"></i>
            Bem-vindo ao MufazaCloud
        </h1>
        <p class="lead text-white-50 mb-4">
            Descubra, ouça e compartilhe música de artistas independentes
        </p>
        <?php if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']): ?>
            <div class="hero-buttons">
                <a href="index.php?controller=auth&action=register" class="btn btn-primary btn-lg me-3">
                    <i class="fas fa-user-plus me-2"></i>Cadastrar
                </a>
                <a href="index.php?controller=auth&action=login" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>Entrar
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Músicas Populares -->
<?php if (!empty($musicasPopulares)): ?>
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3">
                <i class="fas fa-fire text-danger me-2"></i>
                Músicas Populares
            </h2>
            <a href="index.php?controller=musicas&action=list" class="btn btn-outline-primary">
                Ver todas <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row">
            <?php foreach (array_slice($musicasPopulares, 0, 6) as $musica): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="music-card h-100">
                        <div class="music-cover">
                            <img src="<?= !empty($musica['capa_url']) ? htmlspecialchars($musica['capa_url']) : 'assets/images/default-cover.jpg' ?>"
                                alt="Capa de <?= htmlspecialchars($musica['titulo']) ?>"
                                class="img-fluid rounded">
                            <div class="music-overlay">
                                <button class="btn btn-primary btn-play"
                                    onclick="playMusic(<?= $musica['id'] ?>, '<?= htmlspecialchars($musica['titulo']) ?>', '<?= htmlspecialchars($musica['nome_artistico']) ?>', '<?= htmlspecialchars($musica['arquivo_path']) ?>', '<?= htmlspecialchars($musica['capa_url'] ?? 'assets/images/default-cover.jpg') ?>')">
                                    <i class="fas fa-play"></i>
                                </button>
                                <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
                                    <button class="btn btn-outline-light btn-sm ms-2"
                                        onclick="showPlaylistModal(<?= $musica['id'] ?>)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="music-info p-3">
                            <h5 class="music-title">
                                <a href="index.php?controller=musicas&action=view&id=<?= $musica['id'] ?>"
                                    class="text-decoration-none">
                                    <?= htmlspecialchars($musica['titulo']) ?>
                                </a>
                            </h5>
                            <p class="music-artist text-muted mb-2">
                                <i class="fas fa-user me-1"></i>
                                <?= htmlspecialchars($musica['nome_artistico']) ?>
                            </p>
                            <div class="music-meta d-flex justify-content-between align-items-center">
                                <span class="badge bg-secondary">
                                    <i class="fas fa-music me-1"></i>
                                    <?= htmlspecialchars($musica['genero_nome']) ?>
                                </span>
                                <span class="text-muted small">
                                    <i class="fas fa-heart me-1"></i>
                                    <?= $musica['total_likes'] ?? 0 ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<!-- Gêneros Musicais -->
<?php if (!empty($generos)): ?>
    <section class="mb-5">
        <h2 class="h3 mb-4">
            <i class="fas fa-tags text-info me-2"></i>
            Explorar por Gênero
        </h2>

        <div class="row">
            <?php foreach ($generos as $genero): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                    <a href="index.php?controller=musicas&action=genre&id=<?= $genero['id'] ?>"
                        class="text-decoration-none">
                        <div class="genre-card text-center p-4 rounded h-100">
                            <div class="genre-icon mb-3">
                                <i class="fas fa-music fa-3x text-primary"></i>
                            </div>
                            <h5 class="genre-name"><?= htmlspecialchars($genero['nome']) ?></h5>
                            <?php if (!empty($genero['descricao'])): ?>
                                <p class="genre-description text-muted small">
                                    <?= htmlspecialchars($genero['descricao']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<!-- Call to Action -->
<section class="text-center py-5">
    <div class="cta-content">
        <h3 class="h4 mb-3">Quer compartilhar sua música?</h3>
        <p class="text-muted mb-4">
            Junte-se à comunidade de artistas independentes e compartilhe sua criatividade com o mundo
        </p>
        <?php if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']): ?>
            <a href="index.php?controller=auth&action=register" class="btn btn-primary btn-lg">
                <i class="fas fa-user-plus me-2"></i>Começar Agora
            </a>
        <?php else: ?>
            <a href="index.php?controller=playlists&action=create" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>Criar Playlist
            </a>
        <?php endif; ?>
    </div>
</section>

<!-- Modal para adicionar à playlist -->
<?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
    <div class="modal fade" id="playlistModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Adicionar à Playlist</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="playlist-list">
                        <!-- Lista de playlists será carregada aqui -->
                    </div>
                    <div class="text-center mt-3">
                        <a href="index.php?controller=playlists&action=create" class="btn btn-outline-primary">
                            <i class="fas fa-plus me-2"></i>Criar Nova Playlist
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>