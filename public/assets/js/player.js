/**
 * Player de Áudio MufazaCloud
 * Controla a reprodução de músicas na aplicação
 */

class AudioPlayer {
    constructor() {
        this.audio = document.getElementById('audio-element');
        this.playBtn = document.getElementById('play-btn');
        this.prevBtn = document.getElementById('prev-btn');
        this.nextBtn = document.getElementById('next-btn');
        this.progressBar = document.getElementById('progress-bar');
        this.currentTime = document.getElementById('current-time');
        this.totalTime = document.getElementById('total-time');
        this.volumeSlider = document.getElementById('volume-slider');
        this.currentCover = document.getElementById('current-cover');
        this.currentTitle = document.getElementById('current-title');
        this.currentArtist = document.getElementById('current-artist');

        this.playlist = [];
        this.currentTrackIndex = 0;
        this.isPlaying = false;
        this.isShuffled = false;
        this.isRepeating = false;

        this.initializeEventListeners();
        this.loadVolumeFromStorage();
    }

    initializeEventListeners() {
        // Controles de reprodução
        this.playBtn.addEventListener('click', () => this.togglePlay());
        this.prevBtn.addEventListener('click', () => this.previousTrack());
        this.nextBtn.addEventListener('click', () => this.nextTrack());

        // Controle de volume
        this.volumeSlider.addEventListener('input', (e) => this.setVolume(e.target.value));

        // Eventos do áudio
        this.audio.addEventListener('loadedmetadata', () => this.updateDuration());
        this.audio.addEventListener('timeupdate', () => this.updateProgress());
        this.audio.addEventListener('ended', () => this.handleTrackEnd());
        this.audio.addEventListener('error', (e) => this.handleAudioError(e));

        // Barra de progresso
        this.progressBar.parentElement.addEventListener('click', (e) => this.seekTo(e));

        // Atalhos de teclado
        document.addEventListener('keydown', (e) => this.handleKeyboardShortcuts(e));
    }

    // Carregar música
    loadTrack(trackData) {
        if (!trackData || !trackData.arquivo_path) {
            console.error('Dados da música inválidos');
            return false;
        }

        try {
            // Atualizar informações da música
            this.currentTitle.textContent = trackData.titulo || 'Título desconhecido';
            this.currentArtist.textContent = trackData.nome_artistico || 'Artista desconhecido';

            // Atualizar capa
            if (trackData.capa_url) {
                this.currentCover.src = trackData.capa_url;
            } else {
                this.currentCover.src = 'assets/images/default-cover.jpg';
            }

            // Carregar arquivo de áudio
            this.audio.src = trackData.arquivo_path;
            this.audio.load();

            // Adicionar à playlist se não estiver
            if (!this.playlist.find(track => track.id === trackData.id)) {
                this.playlist.push(trackData);
                this.currentTrackIndex = this.playlist.length - 1;
            } else {
                this.currentTrackIndex = this.playlist.findIndex(track => track.id === trackData.id);
            }

            // Atualizar estado dos botões
            this.updateNavigationButtons();

            // Reproduzir automaticamente
            this.play();

            return true;
        } catch (error) {
            console.error('Erro ao carregar música:', error);
            return false;
        }
    }

    // Reproduzir/pausar
    togglePlay() {
        if (this.audio.paused) {
            this.play();
        } else {
            this.pause();
        }
    }

    play() {
        if (this.audio.src) {
            this.audio.play().then(() => {
                this.isPlaying = true;
                this.playBtn.innerHTML = '<i class="fas fa-pause"></i>';
                this.playBtn.classList.remove('btn-primary');
                this.playBtn.classList.add('btn-warning');
            }).catch(error => {
                console.error('Erro ao reproduzir:', error);
                this.showNotification('Erro ao reproduzir música', 'error');
            });
        }
    }

    pause() {
        this.audio.pause();
        this.isPlaying = false;
        this.playBtn.innerHTML = '<i class="fas fa-play"></i>';
        this.playBtn.classList.remove('btn-warning');
        this.playBtn.classList.add('btn-primary');
    }

    // Navegação entre faixas
    previousTrack() {
        if (this.playlist.length === 0) return;

        if (this.currentTrackIndex > 0) {
            this.currentTrackIndex--;
        } else {
            this.currentTrackIndex = this.playlist.length - 1;
        }

        this.loadTrack(this.playlist[this.currentTrackIndex]);
    }

    nextTrack() {
        if (this.playlist.length === 0) return;

        if (this.currentTrackIndex < this.playlist.length - 1) {
            this.currentTrackIndex++;
        } else {
            this.currentTrackIndex = 0;
        }

        this.loadTrack(this.playlist[this.currentTrackIndex]);
    }

    // Controle de volume
    setVolume(value) {
        const volume = value / 100;
        this.audio.volume = volume;
        localStorage.setItem('mufazacloud_volume', value);

        // Atualizar ícone do volume
        const volumeIcon = document.querySelector('.volume-control i');
        if (volume === 0) {
            volumeIcon.className = 'fas fa-volume-mute';
        } else if (volume < 0.5) {
            volumeIcon.className = 'fas fa-volume-down';
        } else {
            volumeIcon.className = 'fas fa-volume-up';
        }
    }

    loadVolumeFromStorage() {
        const savedVolume = localStorage.getItem('mufazacloud_volume');
        if (savedVolume !== null) {
            this.volumeSlider.value = savedVolume;
            this.setVolume(savedVolume);
        }
    }

    // Atualizar progresso
    updateProgress() {
        if (this.audio.duration) {
            const progress = (this.audio.currentTime / this.audio.duration) * 100;
            this.progressBar.style.width = progress + '%';
            this.currentTime.textContent = this.formatTime(this.audio.currentTime);
        }
    }

    updateDuration() {
        this.totalTime.textContent = this.formatTime(this.audio.duration);
    }

    // Formatar tempo
    formatTime(seconds) {
        if (isNaN(seconds)) return '0:00';

        const minutes = Math.floor(seconds / 60);
        const remainingSeconds = Math.floor(seconds % 60);
        return `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`;
    }

    // Buscar na música
    seekTo(event) {
        const progressBar = event.currentTarget;
        const rect = progressBar.getBoundingClientRect();
        const clickX = event.clientX - rect.left;
        const progressBarWidth = rect.width;
        const seekTime = (clickX / progressBarWidth) * this.audio.duration;

        this.audio.currentTime = seekTime;
    }

    // Manipular fim da faixa
    handleTrackEnd() {
        if (this.isRepeating) {
            // Repetir faixa atual
            this.audio.currentTime = 0;
            this.play();
        } else {
            // Próxima faixa
            this.nextTrack();
        }
    }

    // Manipular erros de áudio
    handleAudioError(error) {
        console.error('Erro de áudio:', error);
        this.showNotification('Erro ao carregar música', 'error');
    }

    // Atalhos de teclado
    handleKeyboardShortcuts(event) {
        // Evitar atalhos em campos de input
        if (event.target.tagName === 'INPUT' || event.target.tagName === 'TEXTAREA') {
            return;
        }

        switch (event.code) {
            case 'Space':
                event.preventDefault();
                this.togglePlay();
                break;
            case 'ArrowLeft':
                event.preventDefault();
                this.audio.currentTime = Math.max(0, this.audio.currentTime - 10);
                break;
            case 'ArrowRight':
                event.preventDefault();
                this.audio.currentTime = Math.min(this.audio.duration, this.audio.currentTime + 10);
                break;
            case 'ArrowUp':
                event.preventDefault();
                this.setVolume(Math.min(100, parseInt(this.volumeSlider.value) + 10));
                break;
            case 'ArrowDown':
                event.preventDefault();
                this.setVolume(Math.max(0, parseInt(this.volumeSlider.value) - 10));
                break;
        }
    }

    // Atualizar botões de navegação
    updateNavigationButtons() {
        this.prevBtn.disabled = this.playlist.length <= 1;
        this.nextBtn.disabled = this.playlist.length <= 1;
    }

    // Adicionar música à playlist
    addToPlaylist(trackData) {
        if (!this.playlist.find(track => track.id === trackData.id)) {
            this.playlist.push(trackData);
            this.updateNavigationButtons();
        }
    }

    // Limpar playlist
    clearPlaylist() {
        this.playlist = [];
        this.currentTrackIndex = 0;
        this.pause();
        this.audio.src = '';
        this.currentTitle.textContent = 'Nenhuma música selecionada';
        this.currentArtist.textContent = '-';
        this.currentCover.src = 'assets/images/default-cover.jpg';
        this.updateNavigationButtons();
    }

    // Obter informações da música atual
    getCurrentTrack() {
        if (this.playlist.length > 0 && this.currentTrackIndex >= 0) {
            return this.playlist[this.currentTrackIndex];
        }
        return null;
    }

    // Mostrar notificação
    showNotification(message, type = 'info') {
        // Criar elemento de notificação
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'error' ? 'danger' : 'info'} alert-dismissible fade show position-fixed`;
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

    // Obter estado do player
    getPlayerState() {
        return {
            isPlaying: this.isPlaying,
            currentTrack: this.getCurrentTrack(),
            currentTime: this.audio.currentTime,
            duration: this.audio.duration,
            volume: this.audio.volume,
            playlist: this.playlist,
            currentTrackIndex: this.currentTrackIndex
        };
    }
}

// Inicializar player quando o DOM estiver carregado
let player;
document.addEventListener('DOMContentLoaded', function () {
    player = new AudioPlayer();

    // Função global para reproduzir música
    window.playMusic = function (id, titulo, artista, arquivoPath, capaUrl) {
        const trackData = {
            id: id,
            titulo: titulo,
            nome_artistico: artista,
            arquivo_path: arquivoPath,
            capa_url: capaUrl
        };

        return player.loadTrack(trackData);
    };

    // Função global para obter estado do player
    window.getPlayerState = function () {
        return player.getPlayerState();
    };

    // Função global para adicionar à playlist
    window.addToPlaylist = function (trackData) {
        player.addToPlaylist(trackData);
    };
});

// Exportar para uso em outros módulos
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AudioPlayer;
}
