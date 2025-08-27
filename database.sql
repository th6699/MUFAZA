-- =====================================================
-- SCRIPT DE CRIAÇÃO DO BANCO DE DADOS MUFAZACLOUD
-- =====================================================

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS mufazacloud 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE mufazacloud;

-- =====================================================
-- TABELA DE GÊNEROS MUSICAIS
-- =====================================================
CREATE TABLE generos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) UNIQUE NOT NULL,
    descricao TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- TABELA DE USUÁRIOS (ARTISTAS)
-- =====================================================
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

-- =====================================================
-- TABELA DE MÚSICAS
-- =====================================================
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

-- =====================================================
-- TABELA DE INTERAÇÕES (LIKES E COMENTÁRIOS)
-- =====================================================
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

-- =====================================================
-- TABELA DE PLAYLISTS
-- =====================================================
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

-- =====================================================
-- TABELA DE RELACIONAMENTO PLAYLIST-MÚSICAS (N:N)
-- =====================================================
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

-- =====================================================
-- ÍNDICES PARA MELHOR PERFORMANCE
-- =====================================================
CREATE INDEX idx_musicas_artista ON musicas(artista_id);
CREATE INDEX idx_musicas_genero ON musicas(genero_id);
CREATE INDEX idx_musicas_data_upload ON musicas(data_upload);
CREATE INDEX idx_musicas_ativo ON musicas(ativo);

CREATE INDEX idx_interacoes_musica ON interacoes(musica_id);
CREATE INDEX idx_interacoes_usuario ON interacoes(usuario_id);
CREATE INDEX idx_interacoes_tipo ON interacoes(tipo);
CREATE INDEX idx_interacoes_data ON interacoes(data_interacao);

CREATE INDEX idx_playlists_usuario ON playlists(usuario_id);
CREATE INDEX idx_playlists_data_criacao ON playlists(data_criacao);

CREATE INDEX idx_playlist_musicas_playlist ON playlist_musicas(playlist_id);
CREATE INDEX idx_playlist_musicas_musica ON playlist_musicas(musica_id);
CREATE INDEX idx_playlist_musicas_ordem ON playlist_musicas(ordem);

-- =====================================================
-- DADOS INICIAIS
-- =====================================================

-- Inserir gêneros musicais padrão
INSERT INTO generos (nome, descricao) VALUES
('Rock', 'Música rock em suas diversas vertentes, desde o rock clássico até o alternativo'),
('Pop', 'Música popular contemporânea com melodias cativantes'),
('Jazz', 'Música jazz e suas variações, incluindo swing, bebop e fusion'),
('Eletrônica', 'Música eletrônica e sintetizada, incluindo techno, house e ambient'),
('Hip Hop', 'Música hip hop e rap, com batidas e rimas características'),
('Samba', 'Música brasileira tradicional, ritmo nacional por excelência'),
('MPB', 'Música Popular Brasileira, fusão de ritmos nacionais e internacionais'),
('Classical', 'Música clássica e erudita, desde o barroco até o contemporâneo'),
('Blues', 'Música blues, base de muitos gêneros musicais modernos'),
('Country', 'Música country, com suas raízes na música folk americana'),
('Reggae', 'Música reggae, com suas origens na Jamaica'),
('Funk', 'Música funk, com suas batidas dançantes e groove característico');

-- Inserir usuário administrador de teste
-- Senha: "admin123" (hash gerado com password_hash)
INSERT INTO usuarios (nome, email, senha, nome_artistico, biografia) VALUES
('Administrador', 'admin@mufazacloud.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'Usuário administrador para testes e demonstração da plataforma');

-- =====================================================
-- PROCEDURES ÚTEIS
-- =====================================================

DELIMITER //

-- Procedure para obter estatísticas de uma música
CREATE PROCEDURE GetMusicaStats(IN musica_id INT)
BEGIN
    SELECT 
        m.id,
        m.titulo,
        m.duracao,
        u.nome_artistico,
        g.nome as genero,
        COUNT(CASE WHEN i.tipo = 'like' THEN 1 END) as total_likes,
        COUNT(CASE WHEN i.tipo = 'comentario' THEN 1 END) as total_comentarios,
        m.data_upload
    FROM musicas m
    INNER JOIN usuarios u ON m.artista_id = u.id
    INNER JOIN generos g ON m.genero_id = g.id
    LEFT JOIN interacoes i ON m.id = i.musica_id
    WHERE m.id = musica_id AND m.ativo = 1
    GROUP BY m.id;
END //

-- Procedure para obter músicas populares
CREATE PROCEDURE GetMusicasPopulares(IN limite INT)
BEGIN
    SELECT 
        m.*,
        u.nome_artistico,
        g.nome as genero_nome,
        COUNT(i.id) as total_likes
    FROM musicas m
    INNER JOIN usuarios u ON m.artista_id = u.id
    INNER JOIN generos g ON m.genero_id = g.id
    LEFT JOIN interacoes i ON m.id = i.musica_id AND i.tipo = 'like'
    WHERE m.ativo = 1 
    GROUP BY m.id
    ORDER BY total_likes DESC, m.data_upload DESC
    LIMIT limite;
END //

-- Procedure para buscar músicas por termo
CREATE PROCEDURE BuscarMusicas(IN termo VARCHAR(200))
BEGIN
    SELECT 
        m.*,
        u.nome_artistico,
        g.nome as genero_nome
    FROM musicas m
    INNER JOIN usuarios u ON m.artista_id = u.id
    INNER JOIN generos g ON m.genero_id = g.id
    WHERE (m.titulo LIKE CONCAT('%', termo, '%') 
           OR u.nome_artistico LIKE CONCAT('%', termo, '%') 
           OR g.nome LIKE CONCAT('%', termo, '%'))
          AND m.ativo = 1 
    ORDER BY m.data_upload DESC;
END //

DELIMITER ;

-- =====================================================
-- TRIGGERS PARA MANUTENÇÃO AUTOMÁTICA
-- =====================================================

DELIMITER //

-- Trigger para atualizar timestamp de atualização
CREATE TRIGGER update_musicas_timestamp 
    BEFORE UPDATE ON musicas
    FOR EACH ROW
    SET NEW.updated_at = CURRENT_TIMESTAMP;

CREATE TRIGGER update_usuarios_timestamp 
    BEFORE UPDATE ON usuarios
    FOR EACH ROW
    SET NEW.updated_at = CURRENT_TIMESTAMP;

CREATE TRIGGER update_playlists_timestamp 
    BEFORE UPDATE ON playlists
    FOR EACH ROW
    SET NEW.updated_at = CURRENT_TIMESTAMP;

-- Trigger para validar duração da música
CREATE TRIGGER validate_musica_duracao
    BEFORE INSERT ON musicas
    FOR EACH ROW
    BEGIN
        IF NEW.duracao <= 0 THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Duração da música deve ser maior que zero';
        END IF;
    END;

DELIMITER ;

-- =====================================================
-- VIEWS ÚTEIS
-- =====================================================

-- View para músicas com informações completas
CREATE VIEW v_musicas_completas AS
SELECT 
    m.id,
    m.titulo,
    m.duracao,
    m.arquivo_path,
    m.capa_url,
    m.data_upload,
    u.id as artista_id,
    u.nome_artistico,
    u.biografia as artista_biografia,
    g.id as genero_id,
    g.nome as genero_nome,
    g.descricao as genero_descricao,
    COUNT(CASE WHEN i.tipo = 'like' THEN 1 END) as total_likes,
    COUNT(CASE WHEN i.tipo = 'comentario' THEN 1 END) as total_comentarios
FROM musicas m
INNER JOIN usuarios u ON m.artista_id = u.id
INNER JOIN generos g ON m.genero_id = g.id
LEFT JOIN interacoes i ON m.id = i.musica_id
WHERE m.ativo = 1
GROUP BY m.id;

-- View para playlists com contagem de músicas
CREATE VIEW v_playlists_completas AS
SELECT 
    p.id,
    p.nome,
    p.descricao,
    p.data_criacao,
    u.id as usuario_id,
    u.nome_artistico,
    COUNT(pm.musica_id) as total_musicas,
    SUM(m.duracao) as duracao_total
FROM playlists p
INNER JOIN usuarios u ON p.usuario_id = u.id
LEFT JOIN playlist_musicas pm ON p.id = pm.playlist_id
LEFT JOIN musicas m ON pm.musica_id = m.id AND m.ativo = 1
GROUP BY p.id;

-- =====================================================
-- PERMISSÕES E USUÁRIOS (OPCIONAL)
-- =====================================================

-- Criar usuário específico para a aplicação (recomendado para produção)
-- CREATE USER 'mufazacloud_user'@'localhost' IDENTIFIED BY 'sua_senha_segura_aqui';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON mufazacloud.* TO 'mufazacloud_user'@'localhost';
-- FLUSH PRIVILEGES;

-- =====================================================
-- VERIFICAÇÃO FINAL
-- =====================================================

-- Verificar estrutura das tabelas
SHOW TABLES;

-- Verificar relacionamentos
SELECT 
    TABLE_NAME,
    COLUMN_NAME,
    CONSTRAINT_NAME,
    REFERENCED_TABLE_NAME,
    REFERENCED_COLUMN_NAME
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE REFERENCED_TABLE_SCHEMA = 'mufazacloud'
ORDER BY TABLE_NAME, COLUMN_NAME;

-- Verificar dados iniciais
SELECT 'Gêneros' as tabela, COUNT(*) as total FROM generos
UNION ALL
SELECT 'Usuários' as tabela, COUNT(*) as total FROM usuarios
UNION ALL
SELECT 'Músicas' as tabela, COUNT(*) as total FROM musicas;

-- =====================================================
-- FIM DO SCRIPT
-- =====================================================

-- Mensagem de sucesso
SELECT 'Banco de dados MufazaCloud criado com sucesso!' as status;
