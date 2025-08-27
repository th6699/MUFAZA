<?php

namespace MufazaCloud\Models;

use PDO;
use PDOException;

class Playlist
{
    private PDO $connection;
    private string $tableName = "playlists";
    private string $tableRelacionamento = "playlist_musicas";

    // Propriedades
    private ?int $id = null;
    private string $nome = '';
    private int $usuarioId = 0;
    private string $descricao = '';
    private string $dataCriacao = '';

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    // Getters e Setters
    public function getId(): ?int
    {
        return $this->id;
    }
    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getNome(): string
    {
        return $this->nome;
    }
    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }

    public function getUsuarioId(): int
    {
        return $this->usuarioId;
    }
    public function setUsuarioId(int $usuarioId): void
    {
        $this->usuarioId = $usuarioId;
    }

    public function getDescricao(): string
    {
        return $this->descricao;
    }
    public function setDescricao(string $descricao): void
    {
        $this->descricao = $descricao;
    }

    public function getDataCriacao(): string
    {
        return $this->dataCriacao;
    }
    public function setDataCriacao(string $dataCriacao): void
    {
        $this->dataCriacao = $dataCriacao;
    }

    // Método para criar playlist
    public function create(): bool
    {
        try {
            $query = "INSERT INTO {$this->tableName} 
                      (nome, usuario_id, descricao) 
                      VALUES (:nome, :usuario_id, :descricao)";

            $stmt = $this->connection->prepare($query);

            $stmt->bindParam(":nome", $this->nome);
            $stmt->bindParam(":usuario_id", $this->usuarioId);
            $stmt->bindParam(":descricao", $this->descricao);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao criar playlist: " . $e->getMessage());
            return false;
        }
    }

    // Método para buscar playlist por ID com músicas
    public function findById(int $id): ?array
    {
        try {
            $query = "SELECT p.*, u.nome_artistico 
                      FROM {$this->tableName} p
                      INNER JOIN usuarios u ON p.usuario_id = u.id
                      WHERE p.id = :id";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $playlist = $stmt->fetch();
                $playlist['musicas'] = $this->getMusicasByPlaylist($id);
                return $playlist;
            }
            return null;
        } catch (PDOException $e) {
            error_log("Erro ao buscar playlist: " . $e->getMessage());
            return null;
        }
    }

    // Método para buscar playlists de um usuário
    public function findByUsuario(int $usuarioId): array
    {
        try {
            $query = "SELECT p.*, COUNT(pm.musica_id) as total_musicas 
                      FROM {$this->tableName} p
                      LEFT JOIN {$this->tableRelacionamento} pm ON p.id = pm.playlist_id
                      WHERE p.usuario_id = :usuario_id 
                      GROUP BY p.id
                      ORDER BY p.data_criacao DESC";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":usuario_id", $usuarioId);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao buscar playlists do usuário: " . $e->getMessage());
            return [];
        }
    }

    // Método para obter músicas de uma playlist
    private function getMusicasByPlaylist(int $playlistId): array
    {
        try {
            $query = "SELECT m.*, u.nome_artistico, g.nome as genero_nome, pm.ordem
                      FROM {$this->tableRelacionamento} pm
                      INNER JOIN musicas m ON pm.musica_id = m.id
                      INNER JOIN usuarios u ON m.artista_id = u.id
                      INNER JOIN generos g ON m.genero_id = g.id
                      WHERE pm.playlist_id = :playlist_id AND m.ativo = 1
                      ORDER BY pm.ordem, pm.id";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":playlist_id", $playlistId);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao buscar músicas da playlist: " . $e->getMessage());
            return [];
        }
    }

    // Método para adicionar música à playlist
    public function adicionarMusica(int $playlistId, int $musicaId): bool
    {
        try {
            // Verificar se a música já está na playlist
            $query = "SELECT id FROM {$this->tableRelacionamento} 
                      WHERE playlist_id = :playlist_id AND musica_id = :musica_id";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":playlist_id", $playlistId);
            $stmt->bindParam(":musica_id", $musicaId);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return false; // Música já está na playlist
            }

            // Obter a próxima ordem
            $query = "SELECT MAX(ordem) as max_ordem FROM {$this->tableRelacionamento} 
                      WHERE playlist_id = :playlist_id";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":playlist_id", $playlistId);
            $stmt->execute();

            $result = $stmt->fetch();
            $ordem = ($result['max_ordem'] ?? 0) + 1;

            // Adicionar música
            $query = "INSERT INTO {$this->tableRelacionamento} 
                      (playlist_id, musica_id, ordem) 
                      VALUES (:playlist_id, :musica_id, :ordem)";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":playlist_id", $playlistId);
            $stmt->bindParam(":musica_id", $musicaId);
            $stmt->bindParam(":ordem", $ordem);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao adicionar música à playlist: " . $e->getMessage());
            return false;
        }
    }

    // Método para remover música da playlist
    public function removerMusica(int $playlistId, int $musicaId): bool
    {
        try {
            $query = "DELETE FROM {$this->tableRelacionamento} 
                      WHERE playlist_id = :playlist_id AND musica_id = :musica_id";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":playlist_id", $playlistId);
            $stmt->bindParam(":musica_id", $musicaId);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao remover música da playlist: " . $e->getMessage());
            return false;
        }
    }

    // Método para atualizar playlist
    public function update(): bool
    {
        try {
            $query = "UPDATE {$this->tableName} 
                      SET nome = :nome, descricao = :descricao 
                      WHERE id = :id AND usuario_id = :usuario_id";

            $stmt = $this->connection->prepare($query);

            $stmt->bindParam(":nome", $this->nome);
            $stmt->bindParam(":descricao", $this->descricao);
            $stmt->bindParam(":id", $this->id);
            $stmt->bindParam(":usuario_id", $this->usuarioId);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao atualizar playlist: " . $e->getMessage());
            return false;
        }
    }

    // Método para deletar playlist
    public function delete(): bool
    {
        try {
            // Primeiro deletar relacionamentos
            $query = "DELETE FROM {$this->tableRelacionamento} WHERE playlist_id = :playlist_id";
            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":playlist_id", $this->id);
            $stmt->execute();

            // Depois deletar a playlist
            $query = "DELETE FROM {$this->tableName} WHERE id = :id AND usuario_id = :usuario_id";
            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":id", $this->id);
            $stmt->bindParam(":usuario_id", $this->usuarioId);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao deletar playlist: " . $e->getMessage());
            return false;
        }
    }
}
