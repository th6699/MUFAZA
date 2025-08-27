<?php include '../views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">
                    <i class="fas fa-user-plus me-2"></i>
                    Criar Conta no MufazaCloud
                </h4>
            </div>
            <div class="card-body p-4">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($errors) && !empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Erros encontrados:</h6>
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="index.php?controller=auth&action=register" id="registerForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nome" class="form-label">
                                    <i class="fas fa-user me-2"></i>Nome Completo *
                                </label>
                                <input type="text" class="form-control" id="nome" name="nome"
                                    value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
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
                                    value="<?= htmlspecialchars($_POST['nome_artistico'] ?? '') ?>"
                                    required minlength="2" maxlength="100">
                                <div class="invalid-feedback">
                                    Nome artístico deve ter pelo menos 2 caracteres.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope me-2"></i>Email *
                        </label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                            required>
                        <div class="invalid-feedback">
                            Por favor, insira um email válido.
                        </div>
                        <div class="form-text">
                            Este email será usado para fazer login na plataforma.
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="senha" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Senha *
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="senha" name="senha"
                                        required minlength="6">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback">
                                    Senha deve ter pelo menos 6 caracteres.
                                </div>
                                <div class="form-text">
                                    Mínimo de 6 caracteres.
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="confirmar_senha" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Confirmar Senha *
                                </label>
                                <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha"
                                    required>
                                <div class="invalid-feedback">
                                    As senhas não coincidem.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="biografia" class="form-label">
                            <i class="fas fa-info-circle me-2"></i>Biografia
                        </label>
                        <textarea class="form-control" id="biografia" name="biografia" rows="4"
                            placeholder="Conte um pouco sobre você e sua música..."><?= htmlspecialchars($_POST['biografia'] ?? '') ?></textarea>
                        <div class="form-text">
                            Opcional. Descreva seu estilo musical, influências ou qualquer informação relevante.
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="termos" name="termos" required>
                        <label class="form-check-label" for="termos">
                            Concordo com os <a href="#" class="text-decoration-none">Termos de Uso</a> e
                            <a href="#" class="text-decoration-none">Política de Privacidade</a> *
                        </label>
                        <div class="invalid-feedback">
                            Você deve concordar com os termos para continuar.
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="newsletter" name="newsletter">
                        <label class="form-check-label" for="newsletter">
                            Receber notificações sobre novidades e eventos musicais
                        </label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-user-plus me-2"></i>
                            Criar Conta
                        </button>
                    </div>
                </form>

                <hr class="my-4">

                <div class="text-center">
                    <p class="mb-2">Já tem uma conta?</p>
                    <a href="index.php?controller=auth&action=login" class="btn btn-outline-primary">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Fazer Login
                    </a>
                </div>
            </div>
        </div>

        <!-- Benefícios de se cadastrar -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="fas fa-star text-warning me-2"></i>
                    Por que se cadastrar no MufazaCloud?
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Upload ilimitado de músicas
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Criação de playlists personalizadas
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Interação com outros artistas
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Estatísticas de reprodução
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Comunidade ativa de músicos
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Suporte técnico dedicado
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle de visibilidade da senha
        const togglePassword = document.getElementById('togglePassword');
        const senhaInput = document.getElementById('senha');

        togglePassword.addEventListener('click', function() {
            const type = senhaInput.getAttribute('type') === 'password' ? 'text' : 'password';
            senhaInput.setAttribute('type', type);

            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });

        // Validação de confirmação de senha
        const senha = document.getElementById('senha');
        const confirmarSenha = document.getElementById('confirmar_senha');

        function validarSenhas() {
            if (senha.value !== confirmarSenha.value) {
                confirmarSenha.setCustomValidity('As senhas não coincidem');
            } else {
                confirmarSenha.setCustomValidity('');
            }
        }

        senha.addEventListener('change', validarSenhas);
        confirmarSenha.addEventListener('keyup', validarSenhas);

        // Validação do formulário
        const form = document.getElementById('registerForm');
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
</script>

<?php include '../views/layouts/footer.php'; ?>