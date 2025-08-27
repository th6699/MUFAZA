/**
 * Aplicação Principal MufazaCloud
 * Gerencia funcionalidades gerais da aplicação
 */

class MufazaCloudApp {
    constructor() {
        this.initializeEventListeners();
        this.initializeTooltips();
        this.initializeModals();
    }

    initializeEventListeners() {
        // Likes
        document.addEventListener('click', (e) => {
            if (e.target.closest('.btn-like')) {
                this.handleLike(e.target.closest('.btn-like'));
            }
        });

        // Comentários
        document.addEventListener('click', (e) => {
            if (e.target.closest('.btn-comment')) {
                this.handleComment(e.target.closest('.btn-comment'));
            }
        });

        // Adicionar à playlist
        document.addEventListener('click', (e) => {
            if (e.target.closest('.btn-add-playlist')) {
                this.handleAddToPlaylist(e.target.closest('.btn-add-playlist'));
            }
        });

        // Formulários AJAX
        document.addEventListener('submit', (e) => {
            if (e.target.classList.contains('ajax-form')) {
                e.preventDefault();
                this.handleAjaxForm(e.target);
            }
        });
    }

    initializeTooltips() {
        // Inicializar tooltips do Bootstrap
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    initializeModals() {
        // Inicializar modais do Bootstrap
        const modalTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="modal"]'));
        modalTriggerList.map(function (modalTriggerEl) {
            return new bootstrap.Modal(modalTriggerEl);
        });
    }

    // Manipular likes
    async handleLike(button) {
        if (!window.AppConfig.isLoggedIn) {
            this.showNotification('Faça login para curtir músicas', 'warning');
            return;
        }

        const musicaId = button.dataset.musicaId;
        const likeIcon = button.querySelector('i');
        const likeCount = button.querySelector('.like-count');

        try {
            button.disabled = true;
            button.classList.add('loading');

            const response = await fetch('index.php?controller=api&api_action=toggle_like', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `musica_id=${musicaId}`
            });

            const result = await response.json();

            if (result.success) {
                // Atualizar interface
                if (result.action === 'added') {
                    likeIcon.className = 'fas fa-heart text-danger';
                    button.classList.add('liked');
                } else {
                    likeIcon.className = 'far fa-heart';
                    button.classList.remove('liked');
                }

                if (likeCount) {
                    likeCount.textContent = result.total_likes;
                }

                this.showNotification(result.message, 'success');
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Erro ao processar like:', error);
            this.showNotification('Erro ao processar like', 'error');
        } finally {
            button.disabled = false;
            button.classList.remove('loading');
        }
    }

    // Manipular comentários
    async handleComment(button) {
        if (!window.AppConfig.isLoggedIn) {
            this.showNotification('Faça login para comentar', 'warning');
            return;
        }

        const musicaId = button.dataset.musicaId;
        const commentText = prompt('Digite seu comentário:');

        if (!commentText || commentText.trim() === '') {
            return;
        }

        try {
            button.disabled = true;
            button.classList.add('loading');

            const response = await fetch('index.php?controller=api&api_action=add_comment', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `musica_id=${musicaId}&conteudo=${encodeURIComponent(commentText.trim())}`
            });

            const result = await response.json();

            if (result.success) {
                this.showNotification(result.message, 'success');

                // Atualizar lista de comentários se existir
                const commentsContainer = document.querySelector('.comments-container');
                if (commentsContainer && result.comentarios) {
                    this.updateCommentsList(commentsContainer, result.comentarios);
                }
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Erro ao adicionar comentário:', error);
            this.showNotification('Erro ao adicionar comentário', 'error');
        } finally {
            button.disabled = false;
            button.classList.remove('loading');
        }
    }

    // Adicionar à playlist
    async handleAddToPlaylist(button) {
        if (!window.AppConfig.isLoggedIn) {
            this.showNotification('Faça login para gerenciar playlists', 'warning');
            return;
        }

        const musicaId = button.dataset.musicaId;

        // Mostrar modal de seleção de playlist
        this.showPlaylistModal(musicaId);
    }

    // Mostrar modal de playlist
    showPlaylistModal(musicaId) {
        const modal = document.getElementById('playlistModal');
        if (!modal) return;

        // Carregar playlists do usuário
        this.loadUserPlaylists(musicaId);

        // Mostrar modal
        const bootstrapModal = new bootstrap.Modal(modal);
        bootstrapModal.show();
    }

    // Carregar playlists do usuário
    async loadUserPlaylists(musicaId) {
        try {
            const response = await fetch(`index.php?controller=playlists&action=list&ajax=1`);
            const result = await response.json();

            if (result.success) {
                this.renderPlaylistOptions(result.playlists, musicaId);
            }
        } catch (error) {
            console.error('Erro ao carregar playlists:', error);
        }
    }

    // Renderizar opções de playlist
    renderPlaylistOptions(playlists, musicaId) {
        const container = document.getElementById('playlist-list');
        if (!container) return;

        if (playlists.length === 0) {
            container.innerHTML = '<p class="text-muted text-center">Você ainda não tem playlists. Crie uma nova!</p>';
            return;
        }

        const html = playlists.map(playlist => `
            <div class="playlist-option d-flex justify-content-between align-items-center p-2 border-bottom">
                <div>
                    <h6 class="mb-1">${this.escapeHtml(playlist.nome)}</h6>
                    <small class="text-muted">${playlist.total_musicas || 0} músicas</small>
                </div>
                <button class="btn btn-sm btn-outline-primary" 
                        onclick="addToPlaylist(${playlist.id}, ${musicaId})">
                    <i class="fas fa-plus"></i> Adicionar
                </button>
            </div>
        `).join('');

        container.innerHTML = html;
    }

    // Adicionar música à playlist
    async addToPlaylist(playlistId, musicaId) {
        try {
            const response = await fetch('index.php?controller=api&api_action=add_to_playlist', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `playlist_id=${playlistId}&musica_id=${musicaId}`
            });

            const result = await response.json();

            if (result.success) {
                this.showNotification(result.message, 'success');

                // Fechar modal
                const modal = document.getElementById('playlistModal');
                if (modal) {
                    const bootstrapModal = bootstrap.Modal.getInstance(modal);
                    bootstrapModal.hide();
                }
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Erro ao adicionar à playlist:', error);
            this.showNotification('Erro ao adicionar à playlist', 'error');
        }
    }

    // Manipular formulários AJAX
    async handleAjaxForm(form) {
        const formData = new FormData(form);
        const submitButton = form.querySelector('button[type="submit"]');

        try {
            // Desabilitar botão e mostrar loading
            if (submitButton) {
                submitButton.disabled = true;
                const originalText = submitButton.innerHTML;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processando...';
                submitButton.dataset.originalText = originalText;
            }

            const response = await fetch(form.action, {
                method: form.method,
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                this.showNotification(result.message, 'success');

                // Redirecionar se especificado
                if (result.redirect) {
                    setTimeout(() => {
                        window.location.href = result.redirect;
                    }, 1500);
                }

                // Resetar formulário se especificado
                if (result.resetForm) {
                    form.reset();
                }
            } else {
                this.showNotification(result.message, 'error');

                // Mostrar erros específicos se existirem
                if (result.errors) {
                    this.showFormErrors(form, result.errors);
                }
            }
        } catch (error) {
            console.error('Erro no formulário:', error);
            this.showNotification('Erro ao processar formulário', 'error');
        } finally {
            // Restaurar botão
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.innerHTML = submitButton.dataset.originalText || 'Enviar';
            }
        }
    }

    // Mostrar erros de formulário
    showFormErrors(form, errors) {
        // Limpar erros anteriores
        form.querySelectorAll('.is-invalid').forEach(field => {
            field.classList.remove('is-invalid');
        });

        // Mostrar novos erros
        Object.keys(errors).forEach(fieldName => {
            const field = form.querySelector(`[name="${fieldName}"]`);
            if (field) {
                field.classList.add('is-invalid');

                // Adicionar mensagem de erro
                let errorDiv = field.parentNode.querySelector('.invalid-feedback');
                if (!errorDiv) {
                    errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    field.parentNode.appendChild(errorDiv);
                }
                errorDiv.textContent = errors[fieldName];
            }
        });
    }

    // Atualizar lista de comentários
    updateCommentsList(container, comentarios) {
        const html = comentarios.map(comentario => `
            <div class="comment-item border-bottom pb-3 mb-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <strong class="comment-author">${this.escapeHtml(comentario.nome_artistico)}</strong>
                        <small class="text-muted ms-2">${this.formatDate(comentario.data_interacao)}</small>
                    </div>
                    ${comentario.usuario_id == window.AppConfig.userId ?
                `<button class="btn btn-sm btn-outline-danger" onclick="deleteComment(${comentario.id})">
                            <i class="fas fa-trash"></i>
                        </button>` : ''
            }
                </div>
                <p class="comment-content mt-2 mb-0">${this.escapeHtml(comentario.conteudo)}</p>
            </div>
        `).join('');

        container.innerHTML = html;
    }

    // Deletar comentário
    async deleteComment(comentarioId) {
        if (!confirm('Tem certeza que deseja deletar este comentário?')) {
            return;
        }

        try {
            const response = await fetch('index.php?controller=api&api_action=delete_comment', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `comentario_id=${comentarioId}`
            });

            const result = await response.json();

            if (result.success) {
                this.showNotification(result.message, 'success');

                // Remover comentário da interface
                const commentElement = document.querySelector(`[data-comment-id="${comentarioId}"]`);
                if (commentElement) {
                    commentElement.remove();
                }
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Erro ao deletar comentário:', error);
            this.showNotification('Erro ao deletar comentário', 'error');
        }
    }

    // Mostrar notificação
    showNotification(message, type = 'info') {
        const alertClass = {
            'success': 'alert-success',
            'error': 'alert-danger',
            'warning': 'alert-warning',
            'info': 'alert-info'
        }[type] || 'alert-info';

        const notification = document.createElement('div');
        notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(notification);

        // Remover automaticamente após 5 segundos
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }

    // Utilitários
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('pt-BR', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }
}

// Inicializar aplicação quando o DOM estiver carregado
document.addEventListener('DOMContentLoaded', function () {
    window.mufazaApp = new MufazaCloudApp();

    // Funções globais
    window.showPlaylistModal = function (musicaId) {
        window.mufazaApp.showPlaylistModal(musicaId);
    };

    window.addToPlaylist = function (playlistId, musicaId) {
        window.mufazaApp.addToPlaylist(playlistId, musicaId);
    };

    window.deleteComment = function (comentarioId) {
        window.mufazaApp.deleteComment(comentarioId);
    };
});

// Exportar para uso em outros módulos
if (typeof module !== 'undefined' && module.exports) {
    module.exports = MufazaCloudApp;
}
