# Deploy no HostGator (sem SSH)

Este guia descreve o processo completo para fazer deploy da aplicação TekManager em hospedagem HostGator sem acesso SSH, utilizando apenas o cPanel.

## 📋 Índice

- [Visão Geral](#visão-geral)
- [Pré-requisitos](#pré-requisitos)
- [Estrutura do Pacote](#estrutura-do-pacote)
- [Processo de Deploy](#processo-de-deploy)
- [Configuração do Ambiente](#configuração-do-ambiente)
- [Resolução de Problemas](#resolução-de-problemas)

---

## 🎯 Visão Geral

O deploy no HostGator é feito através de um pacote ZIP pré-compilado que contém:

- **Backend Laravel** completo (com dependências do Composer)
- **Frontend Vue** já compilado dentro de `public/`
- **Chaves do Passport** geradas
- **Caches otimizados** do Laravel
- **Manifesto** com instruções de instalação

**IMPORTANTE**: Não há acesso SSH no HostGator de hospedagem compartilhada, portanto todo o trabalho de compilação e otimização é feito **localmente** antes de enviar.

---

## ✅ Pré-requisitos

### No seu computador local:

- PHP 8.1+ com Composer instalado
- Node.js 16+ com NPM instalado
- Git (para clonar/atualizar o projeto)
- Acesso ao código-fonte do TekManager

### No HostGator:

- Hospedagem com PHP 8.1 ou superior
- MySQL 5.7+ ou MariaDB 10.3+
- Acesso ao cPanel
- Domínio ou subdomínio configurado

---

## 📦 Estrutura do Pacote

O arquivo ZIP gerado contém a seguinte estrutura:

```
tekmanager_hostgator_YYYYMMDD_HHMMSS.zip
├── app/                          # Código da aplicação Laravel
├── bootstrap/                    # Arquivos de bootstrap
│   ├── app.php
│   └── cache/                    # Cache de configurações
├── config/                       # Arquivos de configuração
├── database/                     # Migrations e seeders
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── lang/                         # Arquivos de tradução
│   ├── en/
│   └── pt_BR/
├── public/                       # Pasta pública (DocumentRoot)
│   ├── index.php                 # Entry point do Laravel
│   ├── index.html                # Entry point do Vue (SPA)
│   ├── assets/                   # Build do Vue (JS, CSS, imagens)
│   ├── .htaccess                 # Regras de rewrite
│   └── robots.txt
├── resources/                    # Views e assets do Laravel
├── routes/                       # Arquivos de rotas
│   ├── api.php
│   ├── channels.php
│   ├── console.php
│   └── web.php
├── storage/                      # Armazenamento
│   ├── app/
│   ├── framework/
│   │   ├── cache/
│   │   ├── sessions/
│   │   └── views/
│   ├── logs/
│   ├── oauth-private.key         # Chave privada do Passport
│   └── oauth-public.key          # Chave pública do Passport
├── vendor/                       # Dependências do Composer
├── artisan                       # CLI do Laravel
├── composer.json
├── composer.lock
├── .env                          # Variáveis de ambiente (opcional)
├── .env.example                  # Exemplo de configuração
└── MANIFEST.txt                  # Instruções de instalação
```

**O que NÃO está incluído** (e não deve estar):
- Diretórios `.git`, `node_modules`, `tests`
- Arquivos de desenvolvimento (`.vscode`, `.idea`)
- Documentação (`doc/`)
- Código-fonte do Vue (`vue-soft-ui-dashboard-laravel/`)
- Scripts de deploy (`deploy.sh`, `manage.sh`, etc.)

---

## 🚀 Processo de Deploy

### Passo 1: Gerar o Pacote de Produção

No seu computador local, execute:

```bash
cd /caminho/para/tekmanager
./deploy.sh --production
```

**Opções disponíveis:**

```bash
# Gerar pacote completo (rebuild frontend + backend)
./deploy.sh --production

# Gerar pacote sem rebuild do frontend (usa dist/ existente)
./deploy.sh --production --no-build
```

**O que acontece internamente:**

1. ✅ Compila o frontend Vue (`npm run build`)
2. ✅ Copia o build do Vue para `laravel-json-api/public/`
3. ✅ Executa `composer install --no-dev --optimize-autoloader`
4. ✅ Gera caches do Laravel (`config:cache`, `route:cache`, `view:cache`)
5. ✅ Gera chaves do Passport (se não existirem)
6. ✅ Cria uma pasta staging com apenas o backend
7. ✅ Cria o arquivo ZIP em `build/tekmanager_hostgator_YYYYMMDD_HHMMSS.zip`

**Resultado:**

```
build/tekmanager_hostgator_20251031_143000.zip
```

### Passo 2: Acessar o cPanel

1. Faça login no cPanel da sua hospedagem HostGator
2. URL geralmente é: `https://seudominio.com:2083` ou `https://cpanel.hostgator.com`

### Passo 3: Configurar a Versão do PHP

Antes de enviar os arquivos, configure a versão correta do PHP:

1. No cPanel, procure por **"Select PHP Version"** ou **"MultiPHP Manager"**
2. Selecione o domínio/subdomínio onde vai instalar
3. Escolha **PHP 8.1** ou superior
4. Ative as seguintes extensões (se disponíveis):
   - `mbstring`
   - `xml`
   - `openssl`
   - `pdo`
   - `pdo_mysql`
   - `tokenizer`
   - `json`
   - `bcmath`
   - `ctype`
   - `fileinfo`

### Passo 4: Preparar a Estrutura de Diretórios

**Opção A: Domínio Principal**

Se o TekManager será o site principal do domínio:

1. No cPanel, vá em **"File Manager"**
2. Navegue até `public_html/`
3. **Delete ou mova** os arquivos existentes (faça backup antes!)

**Opção B: Subdomínio ou Pasta Específica**

Se preferir usar um subdomínio (ex: `app.seudominio.com`):

1. Crie o subdomínio em **"Subdomains"** no cPanel
2. Defina a pasta raiz como `/home/usuario/tekmanager/public`
3. Ou crie uma pasta manual: `/home/usuario/tekmanager`

**Estrutura recomendada:**

```
/home/usuario/
├── public_html/              # Raiz do domínio principal
└── tekmanager/               # Aplicação TekManager
    ├── app/
    ├── bootstrap/
    ├── config/
    └── public/               # ← DocumentRoot do subdomínio
        ├── index.php
        ├── index.html
        └── assets/
```

### Passo 5: Enviar e Extrair o ZIP

1. No **File Manager**, navegue até a pasta desejada:
   - Se domínio principal: `public_html/`
   - Se subdomínio: `/home/usuario/tekmanager/`

2. Clique em **"Upload"** no topo
3. Selecione o arquivo `tekmanager_hostgator_YYYYMMDD_HHMMSS.zip`
4. Aguarde o upload completar (pode demorar conforme o tamanho)

5. Volte ao File Manager
6. Localize o arquivo ZIP
7. Clique com botão direito → **"Extract"**
8. Confirme o destino de extração

**IMPORTANTE**: O conteúdo do ZIP deve ficar assim:

```
# Se domínio principal:
public_html/
├── app/
├── public/
│   └── index.php
└── vendor/

# Se subdomínio/pasta específica:
tekmanager/
├── app/
├── public/           ← DocumentRoot aponta aqui
│   └── index.php
└── vendor/
```

### Passo 6: Configurar o .env

O arquivo `.env` pode ou não estar incluído no ZIP (depende da configuração).

**Se o .env NÃO estiver no pacote:**

1. No File Manager, localize `.env.example`
2. Clique com botão direito → **"Copy"**
3. Renomeie para `.env`

**Editar o .env:**

1. Clique com botão direito em `.env` → **"Edit"**
2. Configure as variáveis essenciais:

```env
# Configuração da Aplicação
APP_NAME=TekManager
APP_ENV=production
APP_KEY=base64:XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
APP_DEBUG=false
APP_URL=https://seudominio.com

# Banco de Dados (fornecido pelo HostGator)
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=usuario_tekmanager
DB_USERNAME=usuario_dbuser
DB_PASSWORD=senha_do_banco

# Sessão e Cookies
SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_DOMAIN=seudominio.com

# CORS e Sanctum
SANCTUM_STATEFUL_DOMAINS=seudominio.com,localhost

# Cache
CACHE_DRIVER=file
QUEUE_CONNECTION=sync

# Passport (as chaves já estão em storage/)
PASSPORT_PRIVATE_KEY=/caminho/completo/storage/oauth-private.key
PASSPORT_PUBLIC_KEY=/caminho/completo/storage/oauth-public.key

# Mail (configure conforme seu provedor)
MAIL_MAILER=smtp
MAIL_HOST=smtp.seudominio.com
MAIL_PORT=587
MAIL_USERNAME=noreply@seudominio.com
MAIL_PASSWORD=senha_email
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@seudominio.com
MAIL_FROM_NAME="${APP_NAME}"
```

**Gerar APP_KEY (se necessário):**

Como não há SSH, você pode:
- Gerar localmente: `php artisan key:generate --show` e copiar o valor
- Usar um gerador online confiável de chave base64 de 32 bytes

### Passo 7: Configurar Permissões

No HostGator, as permissões são gerenciadas via File Manager:

1. Selecione a pasta `storage/`
2. Clique em **"Permissions"** ou **"Change Permissions"**
3. Configure para **755** (rwxr-xr-x)
4. Marque **"Recurse into subdirectories"**
5. Aplique

6. Repita para `bootstrap/cache/`:
   - Permissão: **755**
   - Recursivo: Sim

**Por que 755 e não 775?**
- Em hospedagem compartilhada, o PHP geralmente roda como o usuário do cPanel
- 755 permite que o dono (você) escreva e outros leiam/executem
- O servidor web (Apache) consegue ler os arquivos normalmente

### Passo 8: Configurar o .htaccess

O Laravel já inclui um `.htaccess` padrão em `public/`, mas é importante verificar:

**Arquivo: `public/.htaccess`**

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]

    # Fallback para SPA Vue (rotas do frontend)
    <IfModule mod_rewrite.c>
        RewriteCond %{REQUEST_FILENAME} !-f
        RewriteCond %{REQUEST_FILENAME} !-d
        RewriteRule ^(.*)$ index.html [L]
    </IfModule>
</IfModule>
```

**Se precisar forçar HTTPS:**

Adicione antes do `RewriteEngine On`:

```apache
# Forçar HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

### Passo 9: Configurar o Banco de Dados

1. No cPanel, vá em **"MySQL® Databases"**
2. Crie um novo banco de dados:
   - Nome: `tekmanager` (será prefixado, ex: `usuario_tekmanager`)
3. Crie um novo usuário MySQL:
   - Usuário: `dbuser`
   - Senha: (gerada ou personalizada)
4. Adicione o usuário ao banco:
   - Selecione o usuário e o banco
   - Marque **ALL PRIVILEGES**
   - Salve

**Importar o schema do banco:**

1. No cPanel, vá em **"phpMyAdmin"**
2. Selecione o banco `usuario_tekmanager`
3. Clique na aba **"Import"**
4. Envie o arquivo `db.sql` (está na raiz do projeto)
5. Execute

**Executar migrations (alternativa):**

Se preferir usar migrations do Laravel (requer acesso via Artisan Tinker ou script):
- Como não há SSH, você precisaria criar um script temporário de setup
- Veja a seção "Executar Comandos Artisan sem SSH" abaixo

### Passo 10: Verificar e Testar

1. **Teste a API:**
   ```
   https://seudominio.com/api/v2
   ```
   Deve retornar uma resposta JSON (pode ser erro de autenticação, mas indica que o Laravel está funcionando)

2. **Teste o Frontend:**
   ```
   https://seudominio.com
   ```
   Deve carregar a interface do Vue

3. **Teste de login:**
   - Acesse a página de login
   - Tente fazer login com credenciais válidas
   - Verifique se o token é gerado corretamente

**Verificar logs de erro:**

Se algo não funcionar:
1. No File Manager, vá para `storage/logs/`
2. Abra `laravel.log` e verifique os erros recentes
3. Ou configure `.env` temporariamente:
   ```env
   APP_DEBUG=true
   LOG_LEVEL=debug
   ```
   (Lembre-se de desativar em produção!)

---

## ⚙️ Configuração do Ambiente

### Variáveis de Ambiente Importantes

| Variável | Descrição | Exemplo |
|----------|-----------|---------|
| `APP_URL` | URL pública da aplicação | `https://seudominio.com` |
| `DB_HOST` | Host do MySQL (geralmente localhost) | `localhost` |
| `DB_DATABASE` | Nome do banco (com prefixo do usuário) | `usuario_tekmanager` |
| `SESSION_DOMAIN` | Domínio para cookies de sessão | `seudominio.com` |
| `SANCTUM_STATEFUL_DOMAINS` | Domínios confiáveis para CSRF | `seudominio.com` |

### Ajustes de Desempenho

No `.env`, configure:

```env
# Cache
CACHE_DRIVER=file
FILESYSTEM_DISK=local

# Sessão
SESSION_DRIVER=file

# Queue (sem supervisor, usar sync)
QUEUE_CONNECTION=sync

# Logs
LOG_CHANNEL=daily
LOG_LEVEL=error
```

### Configuração de Email

O HostGator oferece SMTP próprio:

```env
MAIL_MAILER=smtp
MAIL_HOST=mail.seudominio.com
MAIL_PORT=587
MAIL_USERNAME=noreply@seudominio.com
MAIL_PASSWORD=senha_do_email
MAIL_ENCRYPTION=tls
```

---

## 🛠️ Executar Comandos Artisan sem SSH

Como não há acesso SSH no HostGator, você pode criar scripts temporários para executar comandos do Laravel:

### Opção 1: Script de Setup Temporário

Crie um arquivo `setup.php` na raiz (mesmo nível do `artisan`):

```php
<?php

// setup.php - Executar comandos do Laravel via browser
// IMPORTANTE: Delete este arquivo após o uso!

define('LARAVEL_START', microtime(true));

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<pre>";
echo "=== TekManager - Setup Script ===\n\n";

// Lista de comandos a executar
$commands = [
    'config:cache' => 'Caching configuration',
    'route:cache' => 'Caching routes',
    'view:cache' => 'Caching views',
    'storage:link' => 'Creating storage symlink',
    // 'migrate --force' => 'Running migrations', // Descomente se necessário
];

foreach ($commands as $command => $description) {
    echo "→ {$description}...\n";
    try {
        $status = $kernel->call($command);
        echo $status === 0 ? "  ✓ Success\n" : "  ✗ Failed (code: {$status})\n";
    } catch (Exception $e) {
        echo "  ✗ Error: " . $e->getMessage() . "\n";
    }
    echo "\n";
}

echo "=== Setup Complete ===\n";
echo "IMPORTANTE: Delete o arquivo setup.php agora!\n";
echo "</pre>";
```

**Como usar:**

1. Envie `setup.php` via File Manager para a raiz da aplicação
2. Acesse: `https://seudominio.com/setup.php`
3. Aguarde os comandos executarem
4. **DELETE o arquivo `setup.php` imediatamente** por segurança

### Opção 2: Via Tinker (para comandos pontuais)

Crie `tinker.php`:

```php
<?php

// tinker.php - Executar código PHP do Laravel
// IMPORTANTE: Delete este arquivo após o uso!

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Seu código aqui
echo "<pre>";

// Exemplo: limpar cache
Artisan::call('cache:clear');
echo Artisan::output();

// Exemplo: criar usuário admin
// $user = App\Models\User::create([...]);

echo "</pre>";
```

---

## 🔧 Resolução de Problemas

### Erro 500 - Internal Server Error

**Causas comuns:**

1. **Permissões incorretas:**
   - Verifique `storage/` e `bootstrap/cache/` com permissão 755

2. **APP_KEY não definida:**
   - Gere uma chave localmente e adicione ao `.env`

3. **Erro no .htaccess:**
   - Verifique se o módulo `mod_rewrite` está habilitado
   - Tente simplificar o `.htaccess`

4. **Versão do PHP incompatível:**
   - Confirme PHP 8.1+ no cPanel

**Como debugar:**

1. Ative `APP_DEBUG=true` temporariamente
2. Verifique `storage/logs/laravel.log`
3. Verifique os logs do Apache no cPanel (Error Log)

### Rotas da SPA (Vue) retornam 404

**Problema:** Ao acessar diretamente uma rota do Vue (ex: `/dashboard`), retorna 404.

**Solução:**

Verifique o `.htaccess` em `public/`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Tentar servir o arquivo requisitado
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    
    # Se não existir, enviar para index.php (Laravel)
    RewriteRule ^api/ index.php [L]
    
    # Outras requisições vão para index.html (Vue SPA)
    RewriteRule ^ index.html [L]
</IfModule>
```

### Erros de CORS / Sessão

**Problema:** Frontend não consegue autenticar ou fazer requisições à API.

**Solução:**

1. Configure `config/cors.php` (se necessário):
   ```php
   'allowed_origins' => [
       env('APP_URL'),
   ],
   ```

2. No `.env`:
   ```env
   SESSION_DOMAIN=seudominio.com
   SANCTUM_STATEFUL_DOMAINS=seudominio.com
   ```

### Erro "Chave OAuth inválida"

**Problema:** Passport não encontra as chaves de criptografia.

**Solução:**

1. Verifique se os arquivos existem:
   - `storage/oauth-private.key`
   - `storage/oauth-public.key`

2. Se não existirem, gere localmente e envie:
   ```bash
   php artisan passport:keys
   ```

3. Ou atualize as variáveis no `.env`:
   ```env
   PASSPORT_PRIVATE_KEY="-----BEGIN RSA PRIVATE KEY-----\nMIIJ..."
   PASSPORT_PUBLIC_KEY="-----BEGIN PUBLIC KEY-----\nMIIBIjA..."
   ```

### Banco de dados não conecta

**Problema:** Erro "Connection refused" ou "Access denied".

**Causas:**

1. **Credenciais incorretas:**
   - Verifique `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - Lembre que o HostGator adiciona prefixo ao nome do banco

2. **Host incorreto:**
   - Use `localhost`, não IP externo
   - Em alguns casos, pode ser `127.0.0.1` ou o host fornecido pelo suporte

3. **Usuário não tem privilégios:**
   - Verifique no cPanel se o usuário foi adicionado ao banco
   - Confira se tem permissões corretas

### Performance lenta

**Otimizações:**

1. **Ative os caches do Laravel:**
   ```bash
   # Via setup.php
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

2. **Use OPcache:**
   - No cPanel, em "Select PHP Version", ative a extensão `opcache`

3. **Minimize queries:**
   - Use eager loading no código: `->with('relacao')`

4. **Configure cache de sessão:**
   ```env
   SESSION_DRIVER=database  # ou redis se disponível
   ```

### Upload de arquivos não funciona

**Problema:** Uploads falham ou retornam erro 500.

**Soluções:**

1. **Verifique permissões de `storage/app/`:**
   - Deve ser 755 ou 775

2. **Limites do PHP no HostGator:**
   - No cPanel, em "Select PHP Version" → "Options"
   - Aumente `upload_max_filesize` e `post_max_size`

3. **Symlink do storage:**
   - Verifique se `public/storage` → `../storage/app/public` existe
   - Crie via setup.php: `php artisan storage:link`

---

## 📚 Referências

- [Documentação do Laravel - Deployment](https://laravel.com/docs/10.x/deployment)
- [HostGator - Como usar o File Manager](https://www.hostgator.com.br/ajuda/artigo/como-usar-o-gerenciador-de-arquivos)
- [Laravel Passport](https://laravel.com/docs/10.x/passport)
- [Vue.js - Production Deployment](https://vuejs.org/guide/best-practices/production-deployment.html)

---

## 📝 Checklist de Deploy

Use esta checklist para garantir que nada foi esquecido:

- [ ] Pacote ZIP gerado localmente com `./deploy.sh --production`
- [ ] PHP 8.1+ configurado no cPanel
- [ ] Banco de dados MySQL criado
- [ ] Usuário MySQL criado e associado ao banco
- [ ] Schema do banco importado via phpMyAdmin
- [ ] Arquivo ZIP enviado e extraído no local correto
- [ ] DocumentRoot apontando para a pasta `public/`
- [ ] Arquivo `.env` configurado com credenciais corretas
- [ ] Permissões de `storage/` e `bootstrap/cache/` ajustadas (755)
- [ ] APP_KEY gerada e definida
- [ ] Caches do Laravel gerados (config, route, view)
- [ ] Symlink do storage criado
- [ ] Teste da API (`/api/v2`) funcionando
- [ ] Teste do frontend (`/`) carregando
- [ ] Teste de login e autenticação
- [ ] Scripts temporários (setup.php, tinker.php) deletados
- [ ] `APP_DEBUG=false` em produção
- [ ] HTTPS configurado (se aplicável)

---

**Última atualização:** 31 de outubro de 2025
