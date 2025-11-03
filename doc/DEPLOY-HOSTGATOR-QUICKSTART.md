# Deploy HostGator - Quick Start

Guia rápido para deploy do TekManager no HostGator (hospedagem compartilhada sem SSH).

---

## 🚀 Passos Resumidos

### 1️⃣ Gerar o Pacote (no seu computador)

```bash
cd /caminho/para/tekmanager
./deploy.sh --production
```

**Resultado:** `build/tekmanager_hostgator_YYYYMMDD_HHMMSS.zip`

---

### 2️⃣ Acessar o cPanel

- URL: `https://seudominio.com:2083` ou via painel do HostGator
- Login com suas credenciais

---

### 3️⃣ Configurar PHP (antes de enviar)

**cPanel → Select PHP Version (ou MultiPHP Manager)**

- Versão: **PHP 8.1** ou superior
- Extensões necessárias (marcar):
  - ✅ mbstring
  - ✅ xml
  - ✅ openssl
  - ✅ pdo
  - ✅ pdo_mysql
  - ✅ tokenizer
  - ✅ json
  - ✅ bcmath
  - ✅ ctype
  - ✅ fileinfo
  - ✅ curl
  - ✅ opcache (opcional, melhora performance)

---

### 4️⃣ Criar Banco de Dados

**cPanel → MySQL® Databases**

1. **Criar banco:**
   - Nome: `tekmanager` (será: `usuario_tekmanager`)

2. **Criar usuário:**
   - Usuário: `dbuser`
   - Senha: (gerar forte)

3. **Associar usuário ao banco:**
   - Usuário: `usuario_dbuser`
   - Banco: `usuario_tekmanager`
   - Privilégios: **ALL PRIVILEGES**

4. **Importar schema:**
   - **cPanel → phpMyAdmin**
   - Selecione o banco `usuario_tekmanager`
   - Aba **Import**
   - Envie o arquivo `db.sql` (está na raiz do projeto original)
   - Execute

---

### 5️⃣ Estrutura de Pastas

**Opção A - Domínio Principal:**
```
public_html/               ← Raiz do domínio
├── app/
├── config/
├── public/               ← Conteúdo servido publicamente
│   ├── index.php         (Laravel)
│   ├── index.html        (Vue)
│   └── assets/
├── storage/
├── vendor/
└── .env
```

**Opção B - Subdomínio (recomendado):**
```
/home/usuario/
├── public_html/          ← Domínio principal (outro site)
└── tekmanager/           ← Aplicação TekManager
    ├── app/
    ├── config/
    ├── public/           ← DocumentRoot do subdomínio
    ├── storage/
    └── .env
```

Se usar Opção B:
- **cPanel → Subdomains**
- Criar subdomínio: `app.seudominio.com`
- Document Root: `/home/usuario/tekmanager/public`

---

### 6️⃣ Enviar e Extrair o ZIP

**cPanel → File Manager**

1. Navegue até a pasta desejada:
   - Opção A: `public_html/`
   - Opção B: `/home/usuario/tekmanager/`

2. Clique em **Upload**

3. Selecione `tekmanager_hostgator_YYYYMMDD_HHMMSS.zip`

4. Aguarde o upload

5. Volte ao File Manager

6. Selecione o ZIP → **Extract**

7. Confirme o destino

---

### 7️⃣ Configurar o .env

**File Manager → Editar `.env`**

```env
# Aplicação
APP_NAME=TekManager
APP_ENV=production
APP_KEY=base64:XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
APP_DEBUG=false
APP_URL=https://seudominio.com

# Banco (use as credenciais criadas)
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=usuario_tekmanager
DB_USERNAME=usuario_dbuser
DB_PASSWORD=SENHA_DO_BANCO

# Sessão
SESSION_DOMAIN=seudominio.com
SANCTUM_STATEFUL_DOMAINS=seudominio.com

# Cache
CACHE_DRIVER=file
QUEUE_CONNECTION=sync

# Email (configure conforme necessário)
MAIL_MAILER=smtp
MAIL_HOST=mail.seudominio.com
MAIL_PORT=587
MAIL_USERNAME=noreply@seudominio.com
MAIL_PASSWORD=senha_email
MAIL_ENCRYPTION=tls
```

**Se não tiver APP_KEY:**

No seu computador local:
```bash
php artisan key:generate --show
```

Copie o valor gerado para o `.env`.

---

### 8️⃣ Ajustar Permissões

**IMPORTANTE:** Este é um passo crítico para o funcionamento correto!

**File Manager:**

1. Selecione a pasta `storage/`
2. **Change Permissions** (ícone de cadeado ou botão direito)
3. Configure: **755**
4. ☑ Marque: **"Recurse into subdirectories"** (aplicar recursivamente)
5. Clique em **Apply** ou **Change Permissions**

6. Repita para `bootstrap/cache/`:
   - Selecione `bootstrap/cache/`
   - Permissão: **755**
   - ☑ Recursivo: Sim
   - Apply

**Por que 755?**
- Em hospedagem compartilhada, o PHP roda como seu usuário
- 755 = dono pode escrever, outros podem ler/executar
- É seguro e suficiente (NÃO use 777!)

---

### 8️⃣.5️⃣ Limpar Cache de Configuração (CRÍTICO!)

**Este passo corrige o erro mais comum: paths desencontrados**

1. Via **File Manager**, navegue até `bootstrap/cache/`
2. Procure pelo arquivo `config.php`
3. Se existir, **delete-o**
4. Isso força o PHP a recarregar as variáveis do `.env` na próxima requisição

**Por que?**
- Se o pacote foi gerado com caminhos absolutos locais (ex: `/mnt/f/Work/...`)
- O arquivo `config.php` em cache traz esses caminhos errados
- Ao deletar, Laravel regenera com paths corretos do servidor HostGator

---

### 9️⃣ Limpar Caches e Corrigir Permissões (CRÍTICO!)

**Este passo corrige o erro mais comum: "Permission denied" no storage**

Crie um arquivo `fix-all.php` na raiz da aplicação:

```php
<?php
// fix-all.php - DELETE após usar!
define('LARAVEL_START', microtime(true));
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<pre>Corrigindo aplicação...\n\n";

$commands = [
    'config:clear' => 'Limpar cache de configuração',
    'route:clear' => 'Limpar cache de rotas', 
    'view:clear' => 'Limpar views compiladas',
    'cache:clear' => 'Limpar cache geral',
    'config:cache' => 'Otimizar configuração',
    'route:cache' => 'Otimizar rotas',
];

foreach ($commands as $cmd => $desc) {
    echo "→ {$desc}... ";
    try {
        $status = $kernel->call($cmd);
        echo $status === 0 ? "OK\n" : "ERRO\n";
    } catch (Exception $e) {
        echo "ERRO: " . $e->getMessage() . "\n";
    }
}

echo "\n✓ Concluído!\n";
echo "DELETE o arquivo fix-all.php agora!\n</pre>";
```

**Como usar:**

1. Crie `fix-all.php` via File Manager (copie o código acima)
2. Acesse: `https://seudominio.com/fix-all.php`
3. Aguarde a mensagem de conclusão
4. **DELETE o arquivo `fix-all.php` imediatamente!**

**O que este script faz:**
- ✅ Limpa todas as views compiladas com caminhos antigos
- ✅ Remove caches com referências ao ambiente local
- ✅ Regenera caches otimizados para o servidor
- ✅ Corrige o erro "Permission denied" do storage/logs

---

### 🔟 Executar Comandos de Setup (OPCIONAL)

Se precisar otimizar caches ou criar symlinks:

**Opção 1 - Script Temporário:**

1. No seu computador, crie `setup.php` com o conteúdo:

```php
<?php
// setup.php - DELETE após usar!
define('LARAVEL_START', microtime(true));
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<pre>Executando comandos de setup...\n\n";

$commands = [
    'config:cache' => 'Cache de configuração',
    'route:cache' => 'Cache de rotas',
    'view:cache' => 'Cache de views',
    'storage:link' => 'Symlink do storage',
];

foreach ($commands as $cmd => $desc) {
    echo "→ {$desc}... ";
    $status = $kernel->call($cmd);
    echo $status === 0 ? "OK\n" : "ERRO\n";
}

echo "\nConcluído! DELETE este arquivo agora!</pre>";
```

2. Envie `setup.php` via File Manager para a raiz

3. Acesse: `https://seudominio.com/setup.php`

4. **DELETE o arquivo `setup.php`** imediatamente

---

### 🔟 Testar a Aplicação

1. **API Backend:**
   ```
   https://seudominio.com/api/v2
   ```
   Deve retornar JSON (pode ser erro de auth, mas indica que funciona)

2. **Frontend Vue:**
   ```
   https://seudominio.com
   ```
   Deve carregar a interface do dashboard

3. **Login:**
   - Acesse a tela de login
   - Use credenciais válidas
   - Teste navegação no sistema

---

## ⚠️ Problemas Comuns

### Erro 500
- Verifique permissões de `storage/` e `bootstrap/cache/` (755)
- Confirme que `.env` tem `APP_KEY` definida
- Ative temporariamente `APP_DEBUG=true` para ver o erro

### Página em branco
- Verifique logs em `storage/logs/laravel.log`
- Confirme que PHP 8.1+ está ativo
- Verifique se todas as extensões necessárias estão instaladas

### Rotas do Vue dão 404
- Verifique o `.htaccess` em `public/`
- Deve ter fallback para `index.html` para rotas da SPA

### Login não funciona
- Verifique `SESSION_DOMAIN` no `.env`
- Confirme `SANCTUM_STATEFUL_DOMAINS`
- Limpe cache: use `setup.php` ou crie script para `php artisan config:clear`

### Banco não conecta
- Confirme credenciais no `.env`
- Use `localhost` como `DB_HOST`
- Verifique se o usuário foi associado ao banco corretamente

---

## 📚 Documentação Completa

Para informações detalhadas, consulte:

- **[DEPLOY-HOSTGATOR.md](./DEPLOY-HOSTGATOR.md)** - Guia completo de deploy
- **[HOSTGATOR-TROUBLESHOOTING.md](./HOSTGATOR-TROUBLESHOOTING.md)** - Resolução de problemas avançados

---

## 📋 Checklist

- [ ] Pacote ZIP gerado localmente
- [ ] PHP 8.1+ configurado no cPanel
- [ ] Extensões PHP necessárias ativadas
- [ ] Banco de dados MySQL criado
- [ ] Usuário MySQL criado e associado
- [ ] Schema do banco importado
- [ ] ZIP enviado e extraído
- [ ] Arquivo `.env` configurado
- [ ] Permissões de `storage/` e `bootstrap/cache/` ajustadas
- [ ] Comandos de cache executados (opcional)
- [ ] API testada (`/api/v2`)
- [ ] Frontend testado (`/`)
- [ ] Login funcionando
- [ ] Script `setup.php` deletado (se usado)

---

**Tempo estimado:** 15-30 minutos (primeira vez)  
**Última atualização:** 31 de outubro de 2025
