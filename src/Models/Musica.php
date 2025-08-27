<?php

namespace MufazaCloud\Models;

use PDO;
use PDOException;

class Musica
{
    private PDO $connection;
    private string $tableName = "musicas";

    // Propriedades
    private ?int $id = null;
    private string $titulo = '';
    private int $artistaId = 0;
    private int $generoId = 0;
    private string $arquivoPath = '';
    private string $capaUrl = '';
    private int $duracao = 0;
    private string $dataUpload = '';
    private bool $ativo = true;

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

    public function getTitulo(): string
    {
        return $this->titulo;
    }
    public function setTitulo(string $titulo): void
    {
        $this->titulo = $titulo;
    }

    public function getArtistaId(): int
    {
        return $this->artistaId;
    }
    public function setArtistaId(int $artistaId): void
    {
        $this->artistaId = $artistaId;
    }

    public function getGeneroId(): int
    {
        return $this->generoId;
    }
    public function setGeneroId(int $generoId): void
    {
        $this->generoId = $generoId;
    }

    public function getArquivoPath(): string
    {
        return $this->arquivoPath;
    }
    public function setArquivoPath(string $arquivoPath): void
    {
        $this->arquivoPath = $arquivoPath;
    }

    public function getCapaUrl(): string
    {
        return $this->capaUrl;
    }
    public function setCapaUrl(string $capaUrl): void
    {
        $this->capaUrl = $capaUrl;
    }

    public function getDuracao(): int
    {
        return $this->duracao;
    }
    public function setDuracao(int $duracao): void
    {
        $this->duracao = $duracao;
    }

    public function getDataUpload(): string
    {
        return $this->dataUpload;
    }
    public function setDataUpload(string $dataUpload): void
    {
        $this->dataUpload = $dataUpload;
    }

    public function isAtivo(): bool
    {
        return $this->ativo;
    }
    public function setAtivo(bool $ativo): void
    {
        $this->ativo = $ativo;
    }

    // Método para criar música
    public function create(): bool
    {
        try {
            $query = "INSERT INTO {$this->tableName} 
                      (titulo, artista_id, genero_id, arquivo_path, capa_url, duracao) 
                      VALUES (:titulo, :artista_id, :genero_id, :arquivo_path, :capa_url, :duracao)";

            $stmt = $this->connection->prepare($query);

            $stmt->bindParam(":titulo", $this->titulo);
            $stmt->bindParam(":artista_id", $this->artistaId);
            $stmt->bindParam(":genero_id", $this->generoId);
            $stmt->bindParam(":arquivo_path", $this->arquivoPath);
            $stmt->bindParam(":capa_url", $this->capaUrl);
            $stmt->bindParam(":duracao", $this->duracao);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao criar música: " . $e->getMessage());
            return false;
        }
    }

    // Método para buscar música por ID com dados do artista e gênero
    public function findById(int $id): ?array
    {
        try {
            $query = "SELECT m.*, u.nome_artistico, g.nome as genero_nome 
                      FROM {$this->tableName} m
                      INNER JOIN usuarios u ON m.artista_id = u.id
                      INNER JOIN generos g ON m.genero_id = g.id
                      WHERE m.id = :id AND m.ativo = 1";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return $stmt->fetch();
            }
            return null;
        } catch (PDOException $e) {
            error_log("Erro ao buscar música: " . $e->getMessage());
            return null;
        }
    }

    // Método para listar todas as músicas com dados relacionados
    public function findAll(): array
    {
        try {
            $query = "SELECT m.*, u.nome_artistico, g.nome as genero_nome 
                      FROM {$this->tableName} m
                      INNER JOIN usuarios u ON m.artista_id = u.id
                      INNER JOIN generos g ON m.genero_id = g.id
                      WHERE m.ativo = 1 
                      ORDER BY m.data_upload DESC";

            $stmt = $this->connection->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao listar músicas: " . $e->getMessage());
            return [];
        }
    }

    // Método para buscar músicas por artista
    public function findByArtista(int $artistaId): array
    {
        try {
            $query = "SELECT m.*, u.nome_artistico, g.nome as genero_nome 
                      FROM {$this->tableName} m
                      INNER JOIN usuarios u ON m.artista_id = u.id
                      INNER JOIN generos g ON m.genero_id = g.id
                      WHERE m.artista_id = :artista_id AND m.ativo = 1 
                      ORDER BY m.data_upload DESC";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":artista_id", $artistaId);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao buscar músicas por artista: " . $e->getMessage());
            return [];
        }
    }

    // Método para buscar músicas por gênero
    public function findByGenero(int $generoId): array
    {
        try {
            $query = "SELECT m.*, u.nome_artistico, g.nome as genero_nome 
                      FROM {$this->tableName} m
                      INNER JOIN usuarios u ON m.artista_id = u.id
                      INNER JOIN generos g ON m.genero_id = g.id
                      WHERE m.genero_id = :genero_id AND m.ativo = 1 
                      ORDER BY m.data_upload DESC";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":genero_id", $generoId);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao buscar músicas por gênero: " . $e->getMessage());
            return [];
        }
    }

    // Método para buscar músicas por termo de pesquisa
    public function search(string $termo): array
    {
        try {
            $termo = "%{$termo}%";
            $query = "SELECT m.*, u.nome_artistico, g.nome as genero_nome 
                      FROM {$this->tableName} m
                      INNER JOIN usuarios u ON m.artista_id = u.id
                      INNER JOIN generos g ON m.genero_id = g.id
                      WHERE (m.titulo LIKE :termo OR u.nome_artistico LIKE :termo OR g.nome LIKE :termo) 
                      AND m.ativo = 1 
                      ORDER BY m.data_upload DESC";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":termo", $termo);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro na busca de músicas: " . $e->getMessage());
            return [];
        }
    }

    // Método para atualizar música
    public function update(): bool
    {
        try {
            $query = "UPDATE {$this->tableName} 
                      SET titulo = :titulo, genero_id = :genero_id, capa_url = :capa_url 
                      WHERE id = :id AND artista_id = :artista_id";

            $stmt = $this->connection->prepare($query);

            $stmt->bindParam(":titulo", $this->titulo);
            $stmt->bindParam(":genero_id", $this->generoId);
            $stmt->bindParam(":capa_url", $this->capaUrl);
            $stmt->bindParam(":id", $this->id);
            $stmt->bindParam(":artista_id", $this->artistaId);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao atualizar música: " . $e->getMessage());
            return false;
        }
    }

    // Método para deletar música (soft delete)
    public function delete(): bool
    {
        try {
            $query = "UPDATE {$this->tableName} 
                      SET ativo = 0 
                      WHERE id = :id AND artista_id = :artista_id";

            $stmt = $this->connection->prepare($query);

            $stmt->bindParam(":id", $this->id);
            $stmt->bindParam(":artista_id", $this->artistaId);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao deletar música: " . $e->getMessage());
            return false;
        }
    }

    // Método para obter músicas mais populares (por likes)
    public function getPopular(): array
    {
        try {
            $query = "SELECT m.*, u.nome_artistico, g.nome as genero_nome,
                             COUNT(i.id) as total_likes
                      FROM {$this->tableName} m
                      INNER JOIN usuarios u ON m.artista_id = u.id
                      INNER JOIN generos g ON m.genero_id = g.id
                      LEFT JOIN interacoes i ON m.id = i.musica_id AND i.tipo = 'like'
                      WHERE m.ativo = 1 
                      GROUP BY m.id
                      ORDER BY total_likes DESC, m.data_upload DESC
                      LIMIT 10";

            $stmt = $this->connection->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao buscar músicas populares: " . $e->getMessage());
            return [];
        }
    }
}
