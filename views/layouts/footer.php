        </div>
        </div>

        <!-- Scripts JavaScript -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/player.js"></script>
        <script src="assets/js/app.js"></script>

        <script>
            // Configurações globais da aplicação
            window.AppConfig = {
                baseUrl: '<?= $_ENV['APP_URL'] ?? 'http://localhost/projeto_3' ?>',
                isLoggedIn: <?= isset($_SESSION['logged_in']) && $_SESSION['logged_in'] ? 'true' : 'false' ?>,
                userId: <?= isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'null' ?>
            };
        </script>
        </body>

        </html>