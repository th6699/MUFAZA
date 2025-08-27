<?php include '../views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow">
            <div class="card-header bg-info text-white text-center">
                <h4 class="mb-0">
                    <i class="fas fa-user-edit me-2"></i>
                    Meu Perfil
                </h4>
            </div>
            <div class="card-body p-4">
                <?php if (isset($success)): ?>
                    <div class="alert alert-success" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <!-- Informações do usuário -->
                <div class="user-info mb-4">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            <div class="user-avatar mb-3">
                                <i class="fas fa-user-circle fa-5x text-primary"></i>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <h5 class="mb-2"><?= htmlspecialchars($user['nome_artistico']) ?></h5>
                            <p class="text-muted mb-1">
                                <i class="fas fa-envelope me-2"></i>
                                <?= htmlspecialchars($user['email']) ?>
                            </p>
                            <p class="text-muted mb-1">
                                <i class="fas fa-calendar me-2"></i>
                                Membro desde <?= date('d/m/Y', strtotime($user['data_cadastro'])) ?>
                            </p>
                            <?php if (!empty($user['biografia'])): ?>
                                <p class="text-muted mb-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <?= htmlspecialchars($user['biografia']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Formulário de edição -->
                <form method="POST" action="index.php?controller=auth&action=profile" id="profileForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nome" class="form-label">
                                    <i class="fas fa-user me-2"></i>Nome Completo *
                                </label>
                                <input type="text" class="form-control" id="nome" name="nome"
                                    value="<?= htmlspecialchars($user['nome']) ?>"
                                    required minlength="2" maxlength="100">
                                <div class="invalid-feedback">
                                    Nome deve ter pelo menos 2 caracteres.
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nome_artistico" class="form-label">
                                    <i class="fas fa-microphone me-2"></i>Nome Artístico *
                                </label>
                                <input type="text" class="form-control" id="nome_artistico" name="nome_artistico"
                                    value="<?= htmlspecialchars($user['nome_artistico']) ?>"
                                    required minlength="2" maxlength="100">
                                <div class="invalid-feedback">
                                    Nome artístico deve ter pelo menos 2 caracteres.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="biografia" class="form-label">
                            <i class="fas fa-info-circle me-2"></i>Biografia
                        </label>
                        <textarea class="form-control" id="biografia" name="biografia" rows="4"
                            placeholder="Conte um pouco sobre você, sua música, influências..."><?= htmlspecialchars($user['biografia']) ?></textarea>
                        <div class="form-text">
                            Descreva seu estilo musical, influências ou qualquer informação relevante sobre sua carreira.
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-info btn-lg">
                            <i class="fas fa-save me-2"></i>
                            Salvar Alterações
                        </button>
                    </div>
                </form>

                <hr class="my-4">

                <!-- Ações adicionais -->
                <div class="row">
                    <div class="col-md-6">
                        <a href="index.php?controller=playlists&action=create" class="btn btn-outline-primary w-100 mb-2">
                            <i class="fas fa-plus me-2"></i>
                            Nova Playlist
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php?controller=playlists&action=list" class="btn btn-outline-success w-100 mb-2">
                            <i class="fas fa-heart me-2"></i>
                            Minhas Playlists
                        </a>
                    </div>
                </div>

                <!-- Estatísticas do usuário -->
                <div class="user-stats mt-4">
                    <h6 class="text-center mb-3">
                        <i class="fas fa-chart-bar me-2"></i>
                        Estatísticas
                    </h6>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="stat-item">
                                <div class="stat-number text-primary">0</div>
                                <div class="stat-label">Músicas</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-item">
                                <div class="stat-number text-success">0</div>
                                <div class="stat-label">Playlists</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-item">
                                <div class="stat-number text-info">0</div>
                                <div class="stat-label">Seguidores</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card de segurança -->
        <div class="card mt-4">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0">
                    <i class="fas fa-shield-alt me-2"></i>
                    Segurança da Conta
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Alterar Senha</h6>
                        <p class="text-muted small">Atualize sua senha regularmente para manter a conta segura.</p>
                        <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                            <i class="fas fa-key me-2"></i>
                            Alterar Senha
                        </button>
                    </div>
                    <div class="col-md-6">
                        <h6>Configurações de Privacidade</h6>
                        <p class="text-muted small">Controle quem pode ver seu perfil e músicas.</p>
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-cog me-2"></i>
                            Configurações
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para alterar senha -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-key me-2"></i>
                    Alterar Senha
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="changePasswordForm">
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Senha Atual</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Nova Senha</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required minlength="6">
                        <div class="form-text">Mínimo de 6 caracteres.</div>
                    </div>
                    <div class="mb-3">
                        <label for="confirm_new_password" class="form-label">Confirmar Nova Senha</label>
                        <input type="password" class="form-control" id="confirm_new_password" name="confirm_new_password" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-warning" onclick="changePassword()">
                    <i class="fas fa-save me-2"></i>
                    Alterar Senha
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validação do formulário de perfil
        const form = document.getElementById('profileForm');
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });

        // Validação de confirmação de senha
        const newPassword = document.getElementById('new_password');
        const confirmPassword = document.getElementById('confirm_new_password');

        function validatePasswords() {
            if (newPassword.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('As senhas não coincidem');
            } else {
                confirmPassword.setCustomValidity('');
            }
        }

        newPassword.addEventListener('change', validatePasswords);
        confirmPassword.addEventListener('keyup', validatePasswords);
    });

    // Função para alterar senha
    function changePassword() {
        const form = document.getElementById('changePasswordForm');
        const formData = new FormData(form);

        // Aqui você implementaria a lógica para alterar a senha
        // Por enquanto, apenas fechamos o modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('changePasswordModal'));
        modal.hide();

        // Mostrar notificação
        if (typeof window.mufazaApp !== 'undefined') {
            window.mufazaApp.showNotification('Funcionalidade em desenvolvimento', 'info');
        }
    }
</script>

<style>
    .user-avatar {
        width: 100px;
        height: 100px;
        margin: 0 auto;
    }

    .stat-item {
        padding: 1rem;
        border-radius: 10px;
        background: rgba(102, 126, 234, 0.1);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .user-info {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        padding: 1.5rem;
        border-radius: 15px;
    }
</style>

<?php include '../views/layouts/footer.php'; ?>