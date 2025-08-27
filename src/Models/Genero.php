<?php

namespace MufazaCloud\Models;

use PDO;
use PDOException;

class Genero
{
    private PDO $connection;
    private string $tableName = "generos";

    // Propriedades
    private ?int $id = null;
    private string $nome = '';
    private string $descricao = '';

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

    public function getDescricao(): string
    {
        return $this->descricao;
    }
    public function setDescricao(string $descricao): void
    {
        $this->descricao = $descricao;
    }

    // Método para listar todos os gêneros
    public function findAll(): array
    {
        try {
            $query = "SELECT * FROM {$this->tableName} ORDER BY nome";
            $stmt = $this->connection->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao listar gêneros: " . $e->getMessage());
            return [];
        }
    }

    // Método para buscar gênero por ID
    public function findById(int $id): ?array
    {
        try {
            $query = "SELECT * FROM {$this->tableName} WHERE id = :id";
            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return $stmt->fetch();
            }
            return null;
        } catch (PDOException $e) {
            error_log("Erro ao buscar gênero: " . $e->getMessage());
            return null;
        }
    }
}
