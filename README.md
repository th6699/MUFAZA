# 🎵 MufazaCloud - Plataforma Musical para Artistas

[![PHP Version](https://img.shields.io/badge/PHP-8.0+-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Build Status](https://img.shields.io/badge/Build-Passing-brightgreen.svg)]()

## 📋 Descrição

**MufazaCloud** é uma plataforma musical completa desenvolvida em PHP orientado a objetos, seguindo o padrão arquitetural MVC (Model-View-Controller). A aplicação permite que artistas independentes compartilhem suas músicas, criem playlists e interajam com outros músicos através de likes e comentários.

### ✨ Funcionalidades Principais

- 🎤 **Sistema de Usuários**: Cadastro e login de artistas com perfis personalizáveis
- 🎵 **Player de Áudio**: Reprodutor funcional com controles de play/pause, volume e navegação
- 💝 **Sistema de Likes**: Curtir e descurtir músicas favoritas
- 💬 **Comentários**: Sistema de comentários em faixas musicais
- 📚 **Playlists**: Criação e gerenciamento de playlists personalizadas
- 🔍 **Busca Avançada**: Pesquisa por título, artista ou gênero musical
- 🎨 **Interface Moderna**: Design responsivo com Bootstrap 5 e CSS personalizado
- 📱 **Mobile First**: Otimizado para dispositivos móveis

## 🛠️ Tecnologias Utilizadas

### Backend
- **PHP 8.0+** com orientação a objetos
- **MySQL** para banco de dados
- **PDO** para conexões seguras
- **Composer** para gerenciamento de dependências
- **vlucas/phpdotenv** para variáveis de ambiente

### Frontend
- **HTML5** semântico
- **CSS3** com animações e gradientes
- **JavaScript ES6+** com classes e async/await
- **Bootstrap 5** para componentes responsivos
- **Font Awesome** para ícones

### Arquitetura
- **MVC** (Model-View-Controller)
- **Namespaces** PHP para organização
- **Autoloading** automático com Composer
- **Separação de responsabilidades** clara

## 🚀 Instalação

### Pré-requisitos

- PHP 8.0 ou superior
- MySQL 5.7 ou superior
- Composer
- Servidor web (Apache/Nginx)
- Extensões PHP: PDO, JSON, mbstring

### Passo a Passo

1. **Clone o repositório**
   ```bash
   git clone https://github.com/seu-usuario/mufazacloud.git
   cd mufazacloud
   ```

2. **Instale as dependências**
   ```bash
   composer install
   ```

3. **Configure o banco de dados**
   ```bash
   # Copie o arquivo de exemplo
   cp env.example .env
   
   # Edite o arquivo .env com suas configurações
   nano .env
   ```

4. **Crie o banco de dados**
   ```sql
   CREATE DATABASE mufazacloud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. **Execute o script SQL**
   ```bash
   # Importe o arquivo database.sql no seu gerenciador MySQL
   # Ou execute via linha de comando:
   mysql -u root -p mufazacloud < database.sql
   ```

6. **Configure o servidor web**
   - Aponte o DocumentRoot para a pasta `public/`
   - Configure as permissões de pasta:
     ```bash
     chmod 755 public/
     chmod 755 public/uploads/
     chmod 644 .env
     ```

7. **Acesse a aplicação**
   ```
   http://localhost/mufazacloud
   ```

## 🗄️ Estrutura do Banco de Dados

### Tabelas Principais

- **`usuarios`**: Dados dos artistas
- **`musicas`**: Informações das faixas musicais
- **`generos`**: Categorias musicais
- **`interacoes`**: Likes e comentários
- **`playlists`**: Playlists dos usuários
- **`playlist_musicas`**: Relacionamento N:N entre playlists e músicas

### Script de Criação

O arquivo `database.sql` contém toda a estrutura necessária, incluindo:
- Criação das tabelas
- Índices para performance
- Dados iniciais (gêneros musicais)
- Usuário administrador de teste

## 📁 Estrutura do Projeto

```
mufazacloud/
├── src/                          # Código fonte da aplicação
│   ├── Config/                   # Configurações
│   │   └── Database.php         # Classe de conexão com banco
│   ├── Controllers/             # Controladores MVC
│   │   ├── AuthController.php   # Autenticação
│   │   ├── MusicaController.php # Gerenciamento de músicas
│   │   └── PlaylistController.php # Gerenciamento de playlists
│   └── Models/                  # Modelos de dados
│       ├── Usuario.php          # Modelo de usuário
│       ├── Musica.php           # Modelo de música
│       ├── Genero.php           # Modelo de gênero
│       ├── Interacao.php        # Modelo de interações
│       └── Playlist.php         # Modelo de playlist
├── views/                       # Views da aplicação
│   ├── layouts/                 # Layouts base
│   ├── auth/                    # Páginas de autenticação
│   ├── musicas/                 # Páginas de músicas
│   └── playlists/               # Páginas de playlists
├── public/                      # Arquivos públicos
│   ├── assets/                  # Assets estáticos
│   │   ├── css/                 # Estilos CSS
│   │   ├── js/                  # JavaScript
│   │   └── images/              # Imagens
│   ├── uploads/                 # Uploads de arquivos
│   └── index.php                # Ponto de entrada
├── vendor/                      # Dependências do Composer
├── composer.json                # Configuração do Composer
├── env.example                  # Exemplo de variáveis de ambiente
└── README.md                    # Este arquivo
```

## 🔧 Configuração

### Variáveis de Ambiente (.env)

```env
# Banco de Dados
DB_HOST=localhost
DB_NAME=mufazacloud
DB_USER=root
DB_PASS=

# Aplicação
APP_NAME=MufazaCloud
APP_URL=http://localhost/mufazacloud
APP_ENV=development

# Upload
UPLOAD_MAX_SIZE=10485760
ALLOWED_AUDIO_TYPES=mp3,wav,ogg
ALLOWED_IMAGE_TYPES=jpg,jpeg,png,gif

# Segurança
SESSION_SECRET=sua-chave-secreta-aqui
PASSWORD_COST=12
```

### Configuração do Servidor Web

#### Apache (.htaccess)
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
```

#### Nginx
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

## 🎮 Como Usar

### Para Usuários

1. **Cadastro**: Crie uma conta de artista
2. **Login**: Acesse sua conta
3. **Explorar**: Navegue pelas músicas disponíveis
4. **Interagir**: Curta e comente músicas
5. **Playlists**: Crie suas próprias playlists
6. **Compartilhar**: Adicione músicas às suas playlists

### Para Desenvolvedores

1. **Estrutura MVC**: Cada funcionalidade segue o padrão MVC
2. **Models**: Lógica de negócio e acesso a dados
3. **Controllers**: Processamento de requisições
4. **Views**: Interface do usuário
5. **API**: Endpoints AJAX para interações dinâmicas

## 🔒 Segurança

- **Hash de senhas** com `password_hash()`
- **Prepared Statements** para prevenir SQL Injection
- **Validação de dados** em todos os inputs
- **Sanitização** de saída HTML
- **Controle de sessão** seguro
- **Upload de arquivos** com validação de tipo e tamanho

## 📱 Responsividade

- **Mobile First** design
- **Bootstrap 5** para componentes responsivos
- **CSS Grid** e **Flexbox** para layouts
- **Media queries** para diferentes tamanhos de tela
- **Touch-friendly** para dispositivos móveis

## 🚀 Funcionalidades Avançadas

### Player de Áudio
- Controles de reprodução (play/pause, anterior/próximo)
- Barra de progresso com seek
- Controle de volume com persistência
- Atalhos de teclado (espaço, setas)
- Reprodução contínua de playlist

### Sistema de Interações
- Likes em tempo real via AJAX
- Comentários com validação
- Notificações toast para feedback
- Modais para ações complexas

### Gerenciamento de Playlists
- Criação e edição de playlists
- Adição/remoção de músicas
- Ordenação de faixas
- Contagem de músicas

## 🧪 Testes

### Testes Manuais
1. **Cadastro de usuário**
2. **Login e logout**
3. **Reprodução de músicas**
4. **Sistema de likes**
5. **Comentários**
6. **Criação de playlists**
7. **Busca de músicas**

### Testes de Compatibilidade
- Chrome, Firefox, Safari, Edge
- Dispositivos móveis (iOS/Android)
- Diferentes resoluções de tela

## 📊 Performance

- **Índices de banco** otimizados
- **Lazy loading** de imagens
- **Minificação** de CSS/JS (em produção)
- **Cache** de consultas frequentes
- **Compressão** de arquivos estáticos

## 🔧 Manutenção

### Logs
- Erros são logados em `error_log`
- Logs de acesso do servidor web
- Logs de banco de dados

### Backup
- Backup regular do banco de dados
- Backup dos arquivos de upload
- Versionamento com Git

## 🤝 Contribuição

1. Fork o projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

## 📝 Licença

Este projeto está licenciado sob a Licença MIT - veja o arquivo [LICENSE](LICENSE) para detalhes.

## 👨‍💻 Desenvolvedor

**Seu Nome** - [seu-email@exemplo.com](mailto:seu-email@exemplo.com)

- GitHub: [@seu-usuario](https://github.com/seu-usuario)
- LinkedIn: [Seu Nome](https://linkedin.com/in/seu-perfil)

## 🙏 Agradecimentos

- **Bootstrap** pela framework CSS
- **Font Awesome** pelos ícones
- **Composer** pelo gerenciamento de dependências
- **PHP** pela linguagem robusta e flexível

## 📞 Suporte

Se você encontrar algum problema ou tiver dúvidas:

1. **Issues**: Abra uma issue no GitHub
2. **Documentação**: Consulte este README
3. **Email**: Entre em contato via email

---

**MufazaCloud** - Transformando a forma como artistas compartilham música! 🎵✨
#   M U F A Z A  
 