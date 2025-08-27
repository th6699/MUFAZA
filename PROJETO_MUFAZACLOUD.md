# PROJETO MUFAZACLOUD

## 📋 NOME DO PROJETO
**MufazaCloud** - Plataforma Musical para Artistas

## 🎯 OBJETIVO
Este projeto tem como objetivo aplicar, de forma prática, os conhecimentos adquiridos ao longo do curso, desenvolvendo um pequeno sistema completo em PHP com orientação a objetos, utilizando banco de dados MySQL, seguindo boas práticas de estruturação de código, modelagem de dados e publicação em repositórios públicos.

## 🚀 FUNCIONALIDADES PRINCIPAIS
- **Sistema de Login**: Apenas para artistas (removido usuário ouvinte)
- **Upload de Músicas**: MP3/WAV com metadados e capas
- **Player Musical**: JavaScript customizado com controles
- **Sistema de Interações**: Likes e comentários entre artistas
- **Playlists**: Criação e gerenciamento de playlists
- **Perfis de Artistas**: Portfólios e biografias

## 🛠️ STACK TECNOLÓGICA
- **Backend**: PHP Orientado a Objetos
- **Banco de Dados**: MySQL
- **Arquitetura**: MVC (Model-View-Controller)
- **Gerenciador de Dependências**: Composer
- **Frontend**: HTML, CSS, JavaScript
- **Upload**: Sistema seguro de arquivos

## 🗄️ MODELAGEM DO BANCO DE DADOS

### ENTIDADES PRINCIPAIS:
1. **`usuarios`** - Apenas artistas
2. **`musicas`** - Músicas dos artistas
3. **`interacoes`** - Likes e comentários
4. **`playlists`** - Playlists dos artistas
5. **`generos`** - Categorias musicais

### ATRIBUTOS DETALHADOS:

#### **`usuarios` (Artistas):**
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `nome` (VARCHAR 100)
- `email` (VARCHAR 150, UNIQUE)
- `senha` (VARCHAR 255) - hash da senha
- `nome_artistico` (VARCHAR 100)
- `biografia` (TEXT)
- `data_cadastro` (TIMESTAMP)
- `ativo` (BOOLEAN, DEFAULT TRUE)

#### **`musicas`:**
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `titulo` (VARCHAR 200)
- `artista_id` (INT, FOREIGN KEY → usuarios.id)
- `genero_id` (INT, FOREIGN KEY → generos.id)
- `arquivo_path` (VARCHAR 500)
- `capa_url` (VARCHAR 500)
- `duracao` (INT) - segundos
- `data_upload` (TIMESTAMP)
- `ativo` (BOOLEAN, DEFAULT TRUE)

#### **`generos`:**
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `nome` (VARCHAR 50, UNIQUE)
- `descricao` (TEXT)

#### **`interacoes`:**
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `musica_id` (INT, FOREIGN KEY → musicas.id)
- `usuario_id` (INT, FOREIGN KEY → usuarios.id)
- `tipo` (ENUM: 'like', 'comentario')
- `conteudo` (TEXT)
- `data_interacao` (TIMESTAMP)

#### **`playlists`:**
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `nome` (VARCHAR 100)
- `usuario_id` (INT, FOREIGN KEY → usuarios.id)
- `descricao` (TEXT)
- `data_criacao` (TIMESTAMP)

#### **`playlist_musicas`** (Relacionamento N:N):
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `playlist_id` (INT, FOREIGN KEY → playlists.id)
- `musica_id` (INT, FOREIGN KEY → musicas.id)
- `ordem` (INT)

### RELACIONAMENTOS:
- **usuarios → musicas**: 1:N (Um artista pode ter várias músicas)
- **usuarios → interacoes**: 1:N (Um artista pode fazer várias interações)
- **musicas → interacoes**: 1:N (Uma música pode ter várias interações)
- **usuarios → playlists**: 1:N (Um artista pode ter várias playlists)
- **playlists ↔ musicas**: N:N (Muitas playlists podem ter muitas músicas)
- **generos → musicas**: 1:N (Um gênero pode ter várias músicas)

## 🗃️ CONFIGURAÇÃO DO BANCO DE DADOS NO DBEAVER

### **1. INSTALAÇÃO E CONEXÃO:**
- **Download DBeaver**: https://dbeaver.io/download/
- **Criar nova conexão MySQL**:
  - Host: `localhost` (ou `127.0.0.1`)
  - Porta: `3306`
  - Database: `mufazacloud`
  - Username: `root` (padrão XAMPP)
  - Password: ` ` (vazio para XAMPP padrão)

### **2. CRIAR BANCO DE DADOS:**
```sql
CREATE DATABASE mufazacloud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mufazacloud;
```

### **3. SCRIPT SQL COMPLETO PARA CRIAÇÃO DAS TABELAS:**
```sql
-- Tabela de gêneros musicais
CREATE TABLE generos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) UNIQUE NOT NULL,
    descricao TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de usuários (artistas)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    nome_artistico VARCHAR(100) NOT NULL,
    biografia TEXT,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de músicas
CREATE TABLE musicas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    artista_id INT NOT NULL,
    genero_id INT NOT NULL,
    arquivo_path VARCHAR(500) NOT NULL,
    capa_url VARCHAR(500),
    duracao INT NOT NULL COMMENT 'Duração em segundos',
    data_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (artista_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (genero_id) REFERENCES generos(id) ON DELETE RESTRICT
);

-- Tabela de interações (likes e comentários)
CREATE TABLE interacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    musica_id INT NOT NULL,
    usuario_id INT NOT NULL,
    tipo ENUM('like', 'comentario') NOT NULL,
    conteudo TEXT,
    data_interacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (musica_id) REFERENCES musicas(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Tabela de playlists
CREATE TABLE playlists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    usuario_id INT NOT NULL,
    descricao TEXT,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Tabela de relacionamento playlist-músicas
CREATE TABLE playlist_musicas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    playlist_id INT NOT NULL,
    musica_id INT NOT NULL,
    ordem INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (playlist_id) REFERENCES playlists(id) ON DELETE CASCADE,
    FOREIGN KEY (musica_id) REFERENCES musicas(id) ON DELETE CASCADE,
    UNIQUE KEY unique_playlist_musica (playlist_id, musica_id)
);

-- Índices para melhor performance
CREATE INDEX idx_musicas_artista ON musicas(artista_id);
CREATE INDEX idx_musicas_genero ON musicas(genero_id);
CREATE INDEX idx_interacoes_musica ON interacoes(musica_id);
CREATE INDEX idx_interacoes_usuario ON interacoes(usuario_id);
CREATE INDEX idx_playlists_usuario ON playlists(usuario_id);
CREATE INDEX idx_playlist_musicas_playlist ON playlist_musicas(playlist_id);
```

### **4. DADOS INICIAIS (INSERT):**
```sql
-- Inserir gêneros musicais padrão
INSERT INTO generos (nome, descricao) VALUES
('Rock', 'Música rock em suas diversas vertentes'),
('Pop', 'Música popular contemporânea'),
('Jazz', 'Música jazz e suas variações'),
('Eletrônica', 'Música eletrônica e sintetizada'),
('Hip Hop', 'Música hip hop e rap'),
('Samba', 'Música brasileira tradicional'),
('MPB', 'Música Popular Brasileira'),
('Classical', 'Música clássica e erudita');

-- Inserir usuário administrador de teste
INSERT INTO usuarios (nome, email, senha, nome_artistico, biografia) VALUES
('Admin Teste', 'admin@mufazacloud.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'Usuário administrador para testes');
```

### **5. VERIFICAÇÃO DAS TABELAS:**
```sql
-- Verificar estrutura das tabelas
DESCRIBE usuarios;
DESCRIBE musicas;
DESCRIBE generos;
DESCRIBE interacoes;
DESCRIBE playlists;
DESCRIBE playlist_musicas;

-- Verificar relacionamentos
SELECT 
    TABLE_NAME,
    COLUMN_NAME,
    CONSTRAINT_NAME,
    REFERENCED_TABLE_NAME,
    REFERENCED_COLUMN_NAME
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE REFERENCED_TABLE_SCHEMA = 'mufazacloud';
```

## 🔗 COMO VINCULAR TUDO CORRETAMENTE

### **1. ESTRUTURA DE PASTAS DO PROJETO:**
```
projeto_3/
├── config/
│   ├── database.php
│   └── config.php
├── models/
│   ├── Database.php
│   ├── Usuario.php
│   ├── Musica.php
│   ├── Genero.php
│   ├── Interacao.php
│   └── Playlist.php
├── controllers/
│   ├── AuthController.php
│   ├── MusicaController.php
│   ├── PlaylistController.php
│   └── InteracaoController.php
├── views/
│   ├── auth/
│   ├── musicas/
│   ├── playlists/
│   └── layouts/
├── public/
│   ├── css/
│   ├── js/
│   ├── uploads/
│   └── index.php
├── vendor/
├── composer.json
└── README.md
```

### **2. ARQUIVO DE CONFIGURAÇÃO (config/database.php):**
```php
<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'mufazacloud';
    private $username = 'root';
    private $password = '';
    private $conn;
    
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Erro de conexão: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>
```

### **3. EXEMPLO DE MODEL (models/Usuario.php):**
```php
<?php
class Usuario {
    private $conn;
    private $table_name = "usuarios";
    
    // Propriedades
    private $id;
    private $nome;
    private $email;
    private $senha;
    private $nome_artistico;
    private $biografia;
    private $data_cadastro;
    private $ativo;
    
    // Construtor
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Getters e Setters
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }
    
    public function getNome() { return $this->nome; }
    public function setNome($nome) { $this->nome = $nome; }
    
    // ... outros getters e setters
    
    // Método para criar usuário
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nome, email, senha, nome_artistico, biografia) 
                  VALUES (:nome, :email, :senha, :nome_artistico, :biografia)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitizar dados
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->nome_artistico = htmlspecialchars(strip_tags($this->nome_artistico));
        $this->biografia = htmlspecialchars(strip_tags($this->biografia));
        
        // Bind dos parâmetros
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":senha", $this->senha);
        $stmt->bindParam(":nome_artistico", $this->nome_artistico);
        $stmt->bindParam(":biografia", $this->biografia);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    // Método para login
    public function login($email, $senha) {
        $query = "SELECT id, nome, email, senha, nome_artistico 
                  FROM " . $this->table_name . " 
                  WHERE email = :email AND ativo = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if(password_verify($senha, $row['senha'])) {
                return $row;
            }
        }
        return false;
    }
}
?>
```

### **4. EXEMPLO DE CONTROLLER (controllers/AuthController.php):**
```php
<?php
require_once '../config/database.php';
require_once '../models/Usuario.php';

class AuthController {
    private $usuario;
    
    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->usuario = new Usuario($db);
    }
    
    public function login($email, $senha) {
        $result = $this->usuario->login($email, $senha);
        
        if($result) {
            // Iniciar sessão
            session_start();
            $_SESSION['user_id'] = $result['id'];
            $_SESSION['user_name'] = $result['nome'];
            $_SESSION['user_artistico'] = $result['nome_artistico'];
            
            return ['success' => true, 'message' => 'Login realizado com sucesso!'];
        } else {
            return ['success' => false, 'message' => 'Email ou senha incorretos!'];
        }
    }
    
    public function logout() {
        session_start();
        session_destroy();
        return ['success' => true, 'message' => 'Logout realizado com sucesso!'];
    }
}
?>
```

### **5. ARQUIVO PRINCIPAL (public/index.php):**
```php
<?php
session_start();
require_once '../config/database.php';
require_once '../controllers/AuthController.php';
require_once '../controllers/MusicaController.php';
require_once '../controllers/PlaylistController.php';

// Roteamento simples
$action = $_GET['action'] ?? 'home';
$controller = $_GET['controller'] ?? 'home';

switch($controller) {
    case 'auth':
        $authController = new AuthController();
        if($action == 'login') {
            // Processar login
        } elseif($action == 'logout') {
            // Processar logout
        }
        break;
        
    case 'musicas':
        $musicaController = new MusicaController();
        if($action == 'list') {
            // Listar músicas
        } elseif($action == 'upload') {
            // Upload de música
        }
        break;
        
    default:
        // Página inicial
        include '../views/layouts/header.php';
        include '../views/home.php';
        include '../views/layouts/footer.php';
        break;
}
?>
```

### **6. COMPOSER.JSON:**
```json
{
    "name": "mufazacloud/projeto",
    "description": "Plataforma Musical para Artistas",
    "type": "project",
    "require": {
        "php": ">=7.4",
        "ext-pdo": "*",
        "ext-json": "*"
    },
    "autoload": {
        "psr-4": {
            "MufazaCloud\\": "src/"
        }
    },
    "scripts": {
        "post-install-cmd": [
            "php -r \"copy('.env.example', '.env');\""
        ]
    }
}
```

## 📅 CRONOGRAMA DE DESENVOLVIMENTO

### **SEMANA 1:**
- Estrutura MVC completa
- Sistema de login para artistas com sessions
- Configuração do banco MySQL

### **SEMANA 2:**
- Upload seguro de arquivos (validação tipo/MIME)
- CRUD completo de músicas
- Sistema de gêneros musicais

### **SEMANA 3:**
- Player JavaScript customizado
- Sistema de interações sem refresh (AJAX)
- Sistema de playlists

### **SEMANA 4:**
- Polimento UI/UX (micro-interações)
- Documentação final
- Testes e correções

## 💻 REQUISITOS TÉCNICOS

### **Modelagem:**
- ✅ Entregar diagrama entidade-relacionamento (DER)
- ✅ Utilizar no mínimo 3 tabelas
- ✅ Todas as tabelas com chave primária
- ✅ Ao menos uma chave estrangeira
- ✅ Utilizar enumerações (status, tipos)

### **Orientação a Objetos:**
- ✅ Aplicar encapsulamento com modificadores de acesso
- ✅ Entidades bem definidas em classes
- ✅ Código modularizado e reaproveitável
- ✅ **SEMPRE usar construtores**
- ✅ **SEMPRE usar modificadores de acesso (private)**
- ✅ **SEMPRE usar getters/setters**

### **Arquitetura:**
- ✅ Separar responsabilidades (Models, Controllers, Views)
- ✅ Utilizar estrutura MVC
- ✅ Explicar arquitetura adotada

### **Funcionalidade:**
- ✅ Sistema navegável
- ✅ CRUD: cadastrar, listar, editar, excluir
- ✅ Sem erros de execução visíveis
- ✅ Tratamento adequado de erros

## 🔧 IMPLEMENTAÇÃO TÉCNICA

### **Conexão MySQL:**
- Classe Database para gerenciar conexões
- PDO para conexões seguras
- Prepared Statements para evitar SQL Injection

### **Operações CRUD:**
- **CREATE**: INSERT para novos registros
- **READ**: SELECT com JOINs para dados relacionados
- **UPDATE**: UPDATE para modificações
- **DELETE**: DELETE para remoções

### **Segurança:**
- Validação de dados
- Hash de senhas
- Tratamento de erros
- Upload seguro de arquivos

## 📚 BIBLIOTECAS EXTERNAS (Composer)
- **Guzzle**: Para futuras APIs de upload
- **PHPMailer**: Para notificações por email
- **Wavesurfer.js**: Para visualização de waveform

## 🎨 INTERFACE DO USUÁRIO
- Design responsivo e moderno
- Dark Mode toggle
- Player musical intuitivo
- Sistema de navegação claro
- Micro-interações para melhor UX

## 📝 ENTREGA
- **GitHub** com README.md completo
- **DER** (diagrama entidade-relacionamento)
- **Apresentação** nos dias 18 e 19 de Setembro
- **Projeto funcional** e navegável

## 💡 DICAS IMPORTANTES
- Capriche no README (é seu portfólio profissional!)
- Organize bem o código
- Teste todas as funcionalidades
- Prepare explicação da arquitetura
- Mantenha consistência no padrão de código

---
**Projeto MufazaCloud** - Plataforma Musical para Artistas
**Desenvolvido em PHP OO + MySQL + MVC**
**Cronograma: 4 semanas de desenvolvimento**
