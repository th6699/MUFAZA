<?php

namespace MufazaCloud\Models;

use PDO;
use PDOException;

class Interacao
{
    private PDO $connection;
    private string $tableName = "interacoes";

    // Propriedades
    private ?int $id = null;
    private int $musicaId = 0;
    private int $usuarioId = 0;
    private string $tipo = '';
    private string $conteudo = '';
    private string $dataInteracao = '';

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

    public function getMusicaId(): int
    {
        return $this->musicaId;
    }
    public function setMusicaId(int $musicaId): void
    {
        $this->musicaId = $musicaId;
    }

    public function getUsuarioId(): int
    {
        return $this->usuarioId;
    }
    public function setUsuarioId(int $usuarioId): void
    {
        $this->usuarioId = $usuarioId;
    }

    public function getTipo(): string
    {
        return $this->tipo;
    }
    public function setTipo(string $tipo): void
    {
        $this->tipo = $tipo;
    }

    public function getConteudo(): string
    {
        return $this->conteudo;
    }
    public function setConteudo(string $conteudo): void
    {
        $this->conteudo = $conteudo;
    }

    public function getDataInteracao(): string
    {
        return $this->dataInteracao;
    }
    public function setDataInteracao(string $dataInteracao): void
    {
        $this->dataInteracao = $dataInteracao;
    }

    // Método para criar interação
    public function create(): bool
    {
        try {
            $query = "INSERT INTO {$this->tableName} 
                      (musica_id, usuario_id, tipo, conteudo) 
                      VALUES (:musica_id, :usuario_id, :tipo, :conteudo)";

            $stmt = $this->connection->prepare($query);

            $stmt->bindParam(":musica_id", $this->musicaId);
            $stmt->bindParam(":usuario_id", $this->usuarioId);
            $stmt->bindParam(":tipo", $this->tipo);
            $stmt->bindParam(":conteudo", $this->conteudo);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao criar interação: " . $e->getMessage());
            return false;
        }
    }

    // Método para buscar comentários de uma música
    public function findComentariosByMusica(int $musicaId): array
    {
        try {
            $query = "SELECT i.*, u.nome_artistico 
                      FROM {$this->tableName} i
                      INNER JOIN usuarios u ON i.usuario_id = u.id
                      WHERE i.musica_id = :musica_id AND i.tipo = 'comentario'
                      ORDER BY i.data_interacao DESC";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":musica_id", $musicaId);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao buscar comentários: " . $e->getMessage());
            return [];
        }
    }

    // Método para verificar se usuário já curtiu a música
    public function usuarioCurtiu(int $musicaId, int $usuarioId): bool
    {
        try {
            $query = "SELECT id FROM {$this->tableName} 
                      WHERE musica_id = :musica_id AND usuario_id = :usuario_id AND tipo = 'like'";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":musica_id", $musicaId);
            $stmt->bindParam(":usuario_id", $usuarioId);
            $stmt->execute();

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erro ao verificar like: " . $e->getMessage());
            return false;
        }
    }

    // Método para remover like
    public function removerLike(int $musicaId, int $usuarioId): bool
    {
        try {
            $query = "DELETE FROM {$this->tableName} 
                      WHERE musica_id = :musica_id AND usuario_id = :usuario_id AND tipo = 'like'";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":musica_id", $musicaId);
            $stmt->bindParam(":usuario_id", $usuarioId);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao remover like: " . $e->getMessage());
            return false;
        }
    }

    // Método para contar likes de uma música
    public function countLikes(int $musicaId): int
    {
        try {
            $query = "SELECT COUNT(*) as total FROM {$this->tableName} 
                      WHERE musica_id = :musica_id AND tipo = 'like'";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":musica_id", $musicaId);
            $stmt->execute();

            $result = $stmt->fetch();
            return (int) $result['total'];
        } catch (PDOException $e) {
            error_log("Erro ao contar likes: " . $e->getMessage());
            return 0;
        }
    }

    // Método para deletar comentário
    public function deleteComentario(int $id, int $usuarioId): bool
    {
        try {
            $query = "DELETE FROM {$this->tableName} 
                      WHERE id = :id AND usuario_id = :usuario_id AND tipo = 'comentario'";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->bindParam(":usuario_id", $usuarioId);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao deletar comentário: " . $e->getMessage());
            return false;
        }
    }
}
