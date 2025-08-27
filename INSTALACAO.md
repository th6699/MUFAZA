# 🚀 Guia de Instalação - MufazaCloud

## 📋 Pré-requisitos

### Sistema Operacional
- **Windows**: XAMPP, WAMP ou similar
- **Linux**: Ubuntu 20.04+, CentOS 8+
- **macOS**: MAMP ou similar

### Software Necessário
- **PHP**: 8.0 ou superior
- **MySQL**: 5.7 ou superior (ou MariaDB 10.2+)
- **Composer**: Última versão estável
- **Servidor Web**: Apache 2.4+ ou Nginx 1.18+

### Extensões PHP Obrigatórias
```bash
# Verificar extensões instaladas
php -m | grep -E "(pdo|json|mbstring|openssl)"

# Extensões necessárias:
# - pdo
# - pdo_mysql
# - json
# - mbstring
# - openssl
# - session
# - fileinfo
```

## 🔧 Instalação Passo a Passo

### 1. Preparar o Ambiente

#### Windows (XAMPP)
```bash
# Baixar e instalar XAMPP
# https://www.apachefriends.org/download.html

# Iniciar serviços
# - Apache
# - MySQL
```

#### Linux (Ubuntu)
```bash
# Atualizar sistema
sudo apt update && sudo apt upgrade -y

# Instalar PHP e extensões
sudo apt install php8.0 php8.0-fpm php8.0-mysql php8.0-json php8.0-mbstring php8.0-xml php8.0-curl php8.0-zip

# Instalar MySQL
sudo apt install mysql-server

# Instalar Apache
sudo apt install apache2

# Instalar Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

#### macOS
```bash
# Instalar Homebrew (se não tiver)
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Instalar PHP
brew install php

# Instalar MySQL
brew install mysql

# Instalar Composer
brew install composer
```

### 2. Clonar o Projeto

```bash
# Navegar para o diretório do servidor web
cd /var/www/html/          # Linux
cd /Applications/XAMPP/htdocs/  # macOS
cd C:\xampp\htdocs\        # Windows

# Clonar o repositório
git clone https://github.com/seu-usuario/mufazacloud.git
cd mufazacloud

# Instalar dependências
composer install
```

### 3. Configurar Banco de Dados

#### Criar Banco de Dados
```sql
-- Acessar MySQL
mysql -u root -p

-- Criar banco
CREATE DATABASE mufazacloud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Verificar criação
SHOW DATABASES;
```

#### Executar Script SQL
```bash
# Via linha de comando
mysql -u root -p mufazacloud < database.sql

# Ou via phpMyAdmin (XAMPP)
# 1. Acessar http://localhost/phpmyadmin
# 2. Selecionar banco 'mufazacloud'
# 3. Importar arquivo database.sql
```

### 4. Configurar Variáveis de Ambiente

```bash
# Copiar arquivo de exemplo
cp env.example .env

# Editar arquivo .env
nano .env  # Linux/macOS
notepad .env  # Windows
```

#### Configurações do .env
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

### 5. Configurar Servidor Web

#### Apache (.htaccess)
```apache
# O arquivo .htaccess já está configurado
# Certifique-se de que o mod_rewrite está ativado

# Verificar se está ativo
apache2ctl -M | grep rewrite

# Se não estiver, ativar:
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### Nginx
```bash
# Copiar configuração
sudo cp nginx.conf /etc/nginx/sites-available/mufazacloud

# Ativar site
sudo ln -s /etc/nginx/sites-available/mufazacloud /etc/nginx/sites-enabled/

# Testar configuração
sudo nginx -t

# Reiniciar Nginx
sudo systemctl restart nginx
```

### 6. Configurar Permissões

#### Linux/macOS
```bash
# Definir permissões corretas
sudo chown -R www-data:www-data /var/www/html/mufazacloud
sudo chmod -R 755 /var/www/html/mufazacloud
sudo chmod 644 /var/www/html/mufazacloud/.env

# Criar pasta de uploads
sudo mkdir -p /var/www/html/mufazacloud/public/uploads
sudo chmod 777 /var/www/html/mufazacloud/public/uploads
```

#### Windows
```bash
# No XAMPP, as permissões são gerenciadas automaticamente
# Certifique-se de que o usuário do Apache tem acesso às pastas
```

### 7. Testar a Instalação

#### Acessar a Aplicação
```
http://localhost/mufazacloud
```

#### Verificar Funcionalidades
1. **Página inicial** carrega corretamente
2. **Cadastro de usuário** funciona
3. **Login** funciona
4. **Player de áudio** carrega
5. **Navegação** entre páginas funciona

#### Verificar Logs
```bash
# Logs do PHP
tail -f /var/log/php8.0-fpm.log

# Logs do Apache
tail -f /var/log/apache2/error.log

# Logs do MySQL
tail -f /var/log/mysql/error.log
```

## 🔍 Solução de Problemas

### Erro de Conexão com Banco
```bash
# Verificar se MySQL está rodando
sudo systemctl status mysql

# Verificar credenciais no .env
# Testar conexão manual
mysql -u root -p -h localhost
```

### Erro de Permissões
```bash
# Verificar permissões das pastas
ls -la /var/www/html/mufazacloud/

# Corrigir permissões
sudo chmod -R 755 /var/www/html/mufazacloud
sudo chown -R www-data:www-data /var/www/html/mufazacloud
```

### Erro de Composer
```bash
# Limpar cache do Composer
composer clear-cache

# Reinstalar dependências
rm -rf vendor/
composer install
```

### Erro de Mod_Rewrite
```bash
# Verificar se está ativo
apache2ctl -M | grep rewrite

# Ativar módulo
sudo a2enmod rewrite
sudo systemctl restart apache2
```

## 📱 Configuração para Produção

### 1. Alterar Ambiente
```env
APP_ENV=production
APP_URL=https://seudominio.com
```

### 2. Configurar HTTPS
```bash
# Instalar certificado SSL
sudo certbot --nginx -d seudominio.com

# Ou configurar manualmente no Apache/Nginx
```

### 3. Otimizações
```bash
# Ativar cache do PHP
# Ativar compressão GZIP
# Configurar CDN para assets
# Implementar cache de banco de dados
```

### 4. Backup
```bash
# Script de backup automático
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u root -p mufazacloud > backup_$DATE.sql
tar -czf backup_$DATE.tar.gz /var/www/html/mufazacloud/
```

## 🧪 Testes

### Testes Automatizados
```bash
# Executar testes (se implementados)
composer test

# Verificar qualidade do código
composer phpcs
```

### Testes Manuais
1. **Cadastro e Login**
2. **Upload de arquivos**
3. **Reprodução de áudio**
4. **Criação de playlists**
5. **Sistema de likes**
6. **Comentários**
7. **Busca de músicas**

## 📞 Suporte

### Recursos Úteis
- **Documentação**: README.md
- **Issues**: GitHub Issues
- **Wiki**: Documentação detalhada
- **Email**: suporte@seudominio.com

### Logs Importantes
- **PHP**: `/var/log/php8.0-fpm.log`
- **Apache**: `/var/log/apache2/`
- **Nginx**: `/var/log/nginx/`
- **MySQL**: `/var/log/mysql/`
- **Aplicação**: `error_log` do PHP

---

**MufazaCloud** - Instalação concluída com sucesso! 🎉
