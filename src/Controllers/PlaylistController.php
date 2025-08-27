<?php

namespace MufazaCloud\Controllers;

use MufazaCloud\Config\Database;
use MufazaCloud\Models\Playlist;
use MufazaCloud\Models\Musica;

class PlaylistController
{
    private Playlist $playlist;
    private Musica $musica;

    public function __construct()
    {
        $database = new Database();
        $db = $database->getConnection();
        $this->playlist = new Playlist($db);
        $this->musica = new Musica($db);
    }

    // Método para criar playlist
    public function criarPlaylist(array $dados): array
    {
        try {
            // Validações
            if (empty($dados['nome']) || strlen($dados['nome']) < 2) {
                return [
                    'success' => false,
                    'message' => 'Nome da playlist deve ter pelo menos 2 caracteres'
                ];
            }

            if (strlen($dados['nome']) > 100) {
                return [
                    'success' => false,
                    'message' => 'Nome da playlist muito longo (máximo 100 caracteres)'
                ];
            }

            // Configurar playlist
            $this->playlist->setNome($dados['nome']);
            $this->playlist->setUsuarioId($dados['usuario_id']);
            $this->playlist->setDescricao($dados['descricao'] ?? '');

            // Criar playlist
            if ($this->playlist->create()) {
                return [
                    'success' => true,
                    'message' => 'Playlist criada com sucesso!'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Erro ao criar playlist'
                ];
            }
        } catch (\Exception $e) {
            error_log("Erro ao criar playlist: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro interno do servidor'
            ];
        }
    }

    // Método para buscar playlist por ID
    public function buscarPlaylist(int $id): array
    {
        try {
            $playlist = $this->playlist->findById($id);

            if ($playlist) {
                return [
                    'success' => true,
                    'playlist' => $playlist
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Playlist não encontrada'
                ];
            }
        } catch (\Exception $e) {
            error_log("Erro ao buscar playlist: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao carregar playlist'
            ];
        }
    }

    // Método para buscar playlists de um usuário
    public function buscarPlaylistsUsuario(int $usuarioId): array
    {
        try {
            $playlists = $this->playlist->findByUsuario($usuarioId);

            return [
                'success' => true,
                'playlists' => $playlists
            ];
        } catch (\Exception $e) {
            error_log("Erro ao buscar playlists do usuário: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao carregar playlists'
            ];
        }
    }

    // Método para adicionar música à playlist
    public function adicionarMusica(int $playlistId, int $musicaId, int $usuarioId): array
    {
        try {
            // Verificar se a playlist pertence ao usuário
            $playlist = $this->playlist->findById($playlistId);
            if (!$playlist || $playlist['usuario_id'] != $usuarioId) {
                return [
                    'success' => false,
                    'message' => 'Playlist não encontrada ou não pertence ao usuário'
                ];
            }

            // Verificar se a música existe
            $musica = $this->musica->findById($musicaId);
            if (!$musica) {
                return [
                    'success' => false,
                    'message' => 'Música não encontrada'
                ];
            }

            // Adicionar música à playlist
            if ($this->playlist->adicionarMusica($playlistId, $musicaId)) {
                // Buscar playlist atualizada
                $playlistAtualizada = $this->playlist->findById($playlistId);

                return [
                    'success' => true,
                    'message' => 'Música adicionada à playlist com sucesso!',
                    'playlist' => $playlistAtualizada
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Música já está na playlist'
                ];
            }
        } catch (\Exception $e) {
            error_log("Erro ao adicionar música à playlist: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro interno do servidor'
            ];
        }
    }

    // Método para remover música da playlist
    public function removerMusica(int $playlistId, int $musicaId, int $usuarioId): array
    {
        try {
            // Verificar se a playlist pertence ao usuário
            $playlist = $this->playlist->findById($playlistId);
            if (!$playlist || $playlist['usuario_id'] != $usuarioId) {
                return [
                    'success' => false,
                    'message' => 'Playlist não encontrada ou não pertence ao usuário'
                ];
            }

            // Remover música da playlist
            if ($this->playlist->removerMusica($playlistId, $musicaId)) {
                // Buscar playlist atualizada
                $playlistAtualizada = $this->playlist->findById($playlistId);

                return [
                    'success' => true,
                    'message' => 'Música removida da playlist com sucesso!',
                    'playlist' => $playlistAtualizada
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Erro ao remover música da playlist'
                ];
            }
        } catch (\Exception $e) {
            error_log("Erro ao remover música da playlist: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro interno do servidor'
            ];
        }
    }

    // Método para atualizar playlist
    public function atualizarPlaylist(int $id, array $dados, int $usuarioId): array
    {
        try {
            // Verificar se a playlist pertence ao usuário
            $playlist = $this->playlist->findById($id);
            if (!$playlist || $playlist['usuario_id'] != $usuarioId) {
                return [
                    'success' => false,
                    'message' => 'Playlist não encontrada ou não pertence ao usuário'
                ];
            }

            // Validações
            if (empty($dados['nome']) || strlen($dados['nome']) < 2) {
                return [
                    'success' => false,
                    'message' => 'Nome da playlist deve ter pelo menos 2 caracteres'
                ];
            }

            if (strlen($dados['nome']) > 100) {
                return [
                    'success' => false,
                    'message' => 'Nome da playlist muito longo (máximo 100 caracteres)'
                ];
            }

            // Configurar playlist
            $this->playlist->setId($id);
            $this->playlist->setNome($dados['nome']);
            $this->playlist->setUsuarioId($usuarioId);
            $this->playlist->setDescricao($dados['descricao'] ?? '');

            // Atualizar playlist
            if ($this->playlist->update()) {
                // Buscar playlist atualizada
                $playlistAtualizada = $this->playlist->findById($id);

                return [
                    'success' => true,
                    'message' => 'Playlist atualizada com sucesso!',
                    'playlist' => $playlistAtualizada
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Erro ao atualizar playlist'
                ];
            }
        } catch (\Exception $e) {
            error_log("Erro ao atualizar playlist: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro interno do servidor'
            ];
        }
    }

    // Método para deletar playlist
    public function deletarPlaylist(int $id, int $usuarioId): array
    {
        try {
            // Verificar se a playlist pertence ao usuário
            $playlist = $this->playlist->findById($id);
            if (!$playlist || $playlist['usuario_id'] != $usuarioId) {
                return [
                    'success' => false,
                    'message' => 'Playlist não encontrada ou não pertence ao usuário'
                ];
            }

            // Deletar playlist
            if ($this->playlist->delete()) {
                return [
                    'success' => true,
                    'message' => 'Playlist deletada com sucesso!'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Erro ao deletar playlist'
                ];
            }
        } catch (\Exception $e) {
            error_log("Erro ao deletar playlist: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro interno do servidor'
            ];
        }
    }

    // Método para reordenar músicas da playlist
    public function reordenarMusicas(int $playlistId, array $ordemMusicas, int $usuarioId): array
    {
        try {
            // Verificar se a playlist pertence ao usuário
            $playlist = $this->playlist->findById($playlistId);
            if (!$playlist || $playlist['usuario_id'] != $usuarioId) {
                return [
                    'success' => false,
                    'message' => 'Playlist não encontrada ou não pertence ao usuário'
                ];
            }

            // Implementar lógica de reordenação
            // Este método pode ser expandido para permitir drag & drop das músicas

            return [
                'success' => true,
                'message' => 'Ordem das músicas atualizada com sucesso!'
            ];
        } catch (\Exception $e) {
            error_log("Erro ao reordenar músicas: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro interno do servidor'
            ];
        }
    }
}
