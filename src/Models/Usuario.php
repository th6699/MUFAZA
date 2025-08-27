<?php

namespace MufazaCloud\Models;

use PDO;
use PDOException;

class Usuario
{
    private PDO $connection;
    private string $tableName = "usuarios";

    // Propriedades
    private ?int $id = null;
    private string $nome = '';
    private string $email = '';
    private string $senha = '';
    private string $nomeArtistico = '';
    private string $biografia = '';
    private string $dataCadastro = '';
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

    public function getNome(): string
    {
        return $this->nome;
    }
    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getSenha(): string
    {
        return $this->senha;
    }
    public function setSenha(string $senha): void
    {
        $this->senha = $senha;
    }

    public function getNomeArtistico(): string
    {
        return $this->nomeArtistico;
    }
    public function setNomeArtistico(string $nomeArtistico): void
    {
        $this->nomeArtistico = $nomeArtistico;
    }

    public function getBiografia(): string
    {
        return $this->biografia;
    }
    public function setBiografia(string $biografia): void
    {
        $this->biografia = $biografia;
    }

    public function getDataCadastro(): string
    {
        return $this->dataCadastro;
    }
    public function setDataCadastro(string $dataCadastro): void
    {
        $this->dataCadastro = $dataCadastro;
    }

    public function isAtivo(): bool
    {
        return $this->ativo;
    }
    public function setAtivo(bool $ativo): void
    {
        $this->ativo = $ativo;
    }

    // Método para criar usuário
    public function create(): bool
    {
        try {
            $query = "INSERT INTO {$this->tableName} 
                      (nome, email, senha, nome_artistico, biografia) 
                      VALUES (:nome, :email, :senha, :nome_artistico, :biografia)";

            $stmt = $this->connection->prepare($query);

            // Hash da senha
            $hashedPassword = password_hash($this->senha, PASSWORD_DEFAULT);

            // Bind dos parâmetros
            $stmt->bindParam(":nome", $this->nome);
            $stmt->bindParam(":email", $this->email);
            $stmt->bindParam(":senha", $hashedPassword);
            $stmt->bindParam(":nome_artistico", $this->nomeArtistico);
            $stmt->bindParam(":biografia", $this->biografia);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao criar usuário: " . $e->getMessage());
            return false;
        }
    }

    // Método para login
    public function login(string $email, string $senha): ?array
    {
        try {
            $query = "SELECT id, nome, email, senha, nome_artistico, biografia 
                      FROM {$this->tableName} 
                      WHERE email = :email AND ativo = 1";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":email", $email);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch();
                if (password_verify($senha, $row['senha'])) {
                    return $row;
                }
            }
            return null;
        } catch (PDOException $e) {
            error_log("Erro no login: " . $e->getMessage());
            return null;
        }
    }

    // Método para buscar usuário por ID
    public function findById(int $id): ?array
    {
        try {
            $query = "SELECT id, nome, email, nome_artistico, biografia, data_cadastro 
                      FROM {$this->tableName} 
                      WHERE id = :id AND ativo = 1";

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return $stmt->fetch();
            }
            return null;
        } catch (PDOException $e) {
            error_log("Erro ao buscar usuário: " . $e->getMessage());
            return null;
        }
    }

    // Método para atualizar usuário
    public function update(): bool
    {
        try {
            $query = "UPDATE {$this->tableName} 
                      SET nome = :nome, nome_artistico = :nome_artistico, 
                          biografia = :biografia 
                      WHERE id = :id";

            $stmt = $this->connection->prepare($query);

            $stmt->bindParam(":nome", $this->nome);
            $stmt->bindParam(":nome_artistico", $this->nomeArtistico);
            $stmt->bindParam(":biografia", $this->biografia);
            $stmt->bindParam(":id", $this->id);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao atualizar usuário: " . $e->getMessage());
            return false;
        }
    }

    // Método para listar todos os usuários
    public function findAll(): array
    {
        try {
            $query = "SELECT id, nome, email, nome_artistico, biografia, data_cadastro 
                      FROM {$this->tableName} 
                      WHERE ativo = 1 
                      ORDER BY nome";

            $stmt = $this->connection->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao listar usuários: " . $e->getMessage());
            return [];
        }
    }

    // Método para verificar se email já existe
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        try {
            $query = "SELECT id FROM {$this->tableName} WHERE email = :email";
            if ($excludeId) {
                $query .= " AND id != :exclude_id";
            }

            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":email", $email);
            if ($excludeId) {
                $stmt->bindParam(":exclude_id", $excludeId);
            }

            $stmt->execute();
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erro ao verificar email: " . $e->getMessage());
            return false;
        }
    }
}
