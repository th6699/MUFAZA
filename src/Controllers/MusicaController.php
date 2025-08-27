<?php

namespace MufazaCloud\Controllers;

use MufazaCloud\Config\Database;
use MufazaCloud\Models\Musica;
use MufazaCloud\Models\Genero;
use MufazaCloud\Models\Interacao;

class MusicaController
{
    private Musica $musica;
    private Genero $genero;
    private Interacao $interacao;

    public function __construct()
    {
        $database = new Database();
        $db = $database->getConnection();
        $this->musica = new Musica($db);
        $this->genero = new Genero($db);
        $this->interacao = new Interacao($db);
    }

    // Método para listar todas as músicas
    public function listarMusicas(): array
    {
        try {
            return [
                'success' => true,
                'musicas' => $this->musica->findAll()
            ];
        } catch (\Exception $e) {
            error_log("Erro ao listar músicas: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao carregar músicas'
            ];
        }
    }

    // Método para buscar música por ID
    public function buscarMusica(int $id): array
    {
        try {
            $musica = $this->musica->findById($id);

            if ($musica) {
                // Buscar comentários
                $comentarios = $this->interacao->findComentariosByMusica($id);
                $totalLikes = $this->interacao->countLikes($id);

                $musica['comentarios'] = $comentarios;
                $musica['total_likes'] = $totalLikes;

                return [
                    'success' => true,
                    'musica' => $musica
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Música não encontrada'
                ];
            }
        } catch (\Exception $e) {
            error_log("Erro ao buscar música: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao carregar música'
            ];
        }
    }

    // Método para buscar músicas por termo
    public function buscarMusicas(string $termo): array
    {
        try {
            if (empty(trim($termo))) {
                return [
                    'success' => false,
                    'message' => 'Termo de busca é obrigatório'
                ];
            }

            $musicas = $this->musica->search($termo);

            return [
                'success' => true,
                'musicas' => $musicas,
                'termo' => $termo
            ];
        } catch (\Exception $e) {
            error_log("Erro na busca: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro na busca'
            ];
        }
    }

    // Método para buscar músicas por gênero
    public function buscarPorGenero(int $generoId): array
    {
        try {
            $musicas = $this->musica->findByGenero($generoId);
            $genero = $this->genero->findById($generoId);

            return [
                'success' => true,
                'musicas' => $musicas,
                'genero' => $genero
            ];
        } catch (\Exception $e) {
            error_log("Erro ao buscar por gênero: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao carregar músicas do gênero'
            ];
        }
    }

    // Método para buscar músicas por artista
    public function buscarPorArtista(int $artistaId): array
    {
        try {
            $musicas = $this->musica->findByArtista($artistaId);

            return [
                'success' => true,
                'musicas' => $musicas
            ];
        } catch (\Exception $e) {
            error_log("Erro ao buscar por artista: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao carregar músicas do artista'
            ];
        }
    }

    // Método para obter músicas populares
    public function getMusicasPopulares(): array
    {
        try {
            $musicas = $this->musica->getPopular();

            return [
                'success' => true,
                'musicas' => $musicas
            ];
        } catch (\Exception $e) {
            error_log("Erro ao buscar músicas populares: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao carregar músicas populares'
            ];
        }
    }

    // Método para listar gêneros
    public function listarGeneros(): array
    {
        try {
            $generos = $this->genero->findAll();

            return [
                'success' => true,
                'generos' => $generos
            ];
        } catch (\Exception $e) {
            error_log("Erro ao listar gêneros: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao carregar gêneros'
            ];
        }
    }

    // Método para curtir/descurtir música
    public function toggleLike(int $musicaId, int $usuarioId): array
    {
        try {
            $jaCurtiu = $this->interacao->usuarioCurtiu($musicaId, $usuarioId);

            if ($jaCurtiu) {
                // Remover like
                if ($this->interacao->removerLike($musicaId, $usuarioId)) {
                    return [
                        'success' => true,
                        'message' => 'Like removido',
                        'action' => 'removed',
                        'total_likes' => $this->interacao->countLikes($musicaId)
                    ];
                } else {
                    return [
                        'success' => false,
                        'message' => 'Erro ao remover like'
                    ];
                }
            } else {
                // Adicionar like
                $this->interacao->setMusicaId($musicaId);
                $this->interacao->setUsuarioId($usuarioId);
                $this->interacao->setTipo('like');

                if ($this->interacao->create()) {
                    return [
                        'success' => true,
                        'message' => 'Música curtida!',
                        'action' => 'added',
                        'total_likes' => $this->interacao->countLikes($musicaId)
                    ];
                } else {
                    return [
                        'success' => false,
                        'message' => 'Erro ao curtir música'
                    ];
                }
            }
        } catch (\Exception $e) {
            error_log("Erro ao processar like: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro interno do servidor'
            ];
        }
    }

    // Método para adicionar comentário
    public function adicionarComentario(int $musicaId, int $usuarioId, string $conteudo): array
    {
        try {
            if (empty(trim($conteudo))) {
                return [
                    'success' => false,
                    'message' => 'Comentário não pode estar vazio'
                ];
            }

            if (strlen($conteudo) > 500) {
                return [
                    'success' => false,
                    'message' => 'Comentário muito longo (máximo 500 caracteres)'
                ];
            }

            $this->interacao->setMusicaId($musicaId);
            $this->interacao->setUsuarioId($usuarioId);
            $this->interacao->setTipo('comentario');
            $this->interacao->setConteudo(trim($conteudo));

            if ($this->interacao->create()) {
                // Buscar comentários atualizados
                $comentarios = $this->interacao->findComentariosByMusica($musicaId);

                return [
                    'success' => true,
                    'message' => 'Comentário adicionado com sucesso!',
                    'comentarios' => $comentarios
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Erro ao adicionar comentário'
                ];
            }
        } catch (\Exception $e) {
            error_log("Erro ao adicionar comentário: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro interno do servidor'
            ];
        }
    }

    // Método para remover comentário
    public function removerComentario(int $comentarioId, int $usuarioId): array
    {
        try {
            if ($this->interacao->deleteComentario($comentarioId, $usuarioId)) {
                return [
                    'success' => true,
                    'message' => 'Comentário removido com sucesso!'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Erro ao remover comentário ou comentário não encontrado'
                ];
            }
        } catch (\Exception $e) {
            error_log("Erro ao remover comentário: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro interno do servidor'
            ];
        }
    }

    // Método para verificar se usuário curtiu música
    public function verificarLike(int $musicaId, int $usuarioId): array
    {
        try {
            $curtiu = $this->interacao->usuarioCurtiu($musicaId, $usuarioId);
            $totalLikes = $this->interacao->countLikes($musicaId);

            return [
                'success' => true,
                'curtiu' => $curtiu,
                'total_likes' => $totalLikes
            ];
        } catch (\Exception $e) {
            error_log("Erro ao verificar like: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao verificar like'
            ];
        }
    }
}
