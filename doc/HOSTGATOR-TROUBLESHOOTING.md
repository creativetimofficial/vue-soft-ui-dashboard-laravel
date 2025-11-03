# HostGator - Troubleshooting Avançado

Este documento contém soluções para problemas específicos que podem ocorrer no deploy do TekManager em hospedagem HostGator sem SSH.

## 📋 Índice

- [Scripts Auxiliares](#scripts-auxiliares)
- [Problemas de Configuração](#problemas-de-configuração)
- [Problemas de Desempenho](#problemas-de-desempenho)
- [Problemas de Autenticação](#problemas-de-autenticação)
- [Limitações do HostGator](#limitações-do-hostgator)

---

## 🔧 Scripts Auxiliares

### ⚠️ PROBLEMA CRÍTICO: Paths Desencontrados no Cache

**Sintoma:**
```
file_put_contents(/mnt/f/Work/teksea/...): Failed to open stream
ErrorException: Undefined variable
Internal Server Error (500)
```

**Causa:** O arquivo `bootstrap/cache/config.php` contém caminhos absolutos da máquina de desenvolvimento.

**Solução Imediata:**

1. Via **cPanel File Manager**, navigate para `bootstrap/cache/`
2. Localize e delete o arquivo `config.php`
3. Acesse novamente a aplicação
4. Laravel vai regenerar o arquivo com paths corretos

**Por quê funciona?**
- O `config.php` é um arquivo de cache gerado pelo Laravel
- Quando deletado, Laravel gera um novo na próxima requisição
- A novo arquivo terá os paths corretos do servidor HostGator (ex: `/home2/usuario/...`)

**Prevenção:**

Ao gerar o pacote localmente:
```bash
./deploy.sh --production
```

O script já remove arquivos de cache automaticamente. Se ainda assim receber este erro, simplesmente delete o arquivo do servidor.

### Script 1: Diagnóstico Completo

Crie `diagnostico.php` na raiz da aplicação:

```php
<?php
/**
 * diagnostico.php - Ferramenta de diagnóstico para TekManager no HostGator
 * 
 * Uso: Acesse https://seudominio.com/diagnostico.php
 * IMPORTANTE: Delete após o uso!
 */

// Senha de acesso (altere para algo seguro)
define('DIAGNOSTIC_PASSWORD', 'mudar123');

if (!isset($_GET['senha']) || $_GET['senha'] !== DIAGNOSTIC_PASSWORD) {
    die('Acesso negado. Use: ?senha=SENHA');
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>TekManager - Diagnóstico</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #1e1e1e; color: #d4d4d4; }
        .ok { color: #4ec9b0; }
        .error { color: #f48771; }
        .warning { color: #dcdcaa; }
        .section { border: 1px solid #3e3e3e; padding: 15px; margin: 15px 0; }
        h2 { color: #569cd6; border-bottom: 2px solid #569cd6; padding-bottom: 5px; }
        pre { background: #252526; padding: 10px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>🔍 TekManager - Diagnóstico do Sistema</h1>
    
    <?php
    
    // ============================================
    // 1. Informações do Ambiente
    // ============================================
    echo '<div class="section">';
    echo '<h2>1. Ambiente PHP</h2>';
    echo '<table border="1" cellpadding="5">';
    echo '<tr><td>Versão PHP</td><td class="' . (version_compare(PHP_VERSION, '8.1.0', '>=') ? 'ok' : 'error') . '">' . PHP_VERSION . '</td></tr>';
    echo '<tr><td>Sistema Operacional</td><td>' . PHP_OS . '</td></tr>';
    echo '<tr><td>Servidor</td><td>' . ($_SERVER['SERVER_SOFTWARE'] ?? 'N/A') . '</td></tr>';
    echo '<tr><td>Usuário PHP</td><td>' . get_current_user() . '</td></tr>';
    echo '<tr><td>Memória Limite</td><td>' . ini_get('memory_limit') . '</td></tr>';
    echo '<tr><td>Max Execution Time</td><td>' . ini_get('max_execution_time') . 's</td></tr>';
    echo '<tr><td>Upload Max Filesize</td><td>' . ini_get('upload_max_filesize') . '</td></tr>';
    echo '<tr><td>Post Max Size</td><td>' . ini_get('post_max_size') . '</td></tr>';
    echo '</table>';
    echo '</div>';
    
    // ============================================
    // 2. Extensões PHP Necessárias
    // ============================================
    echo '<div class="section">';
    echo '<h2>2. Extensões PHP</h2>';
    $required_extensions = [
        'openssl', 'pdo', 'pdo_mysql', 'mbstring', 'tokenizer', 
        'xml', 'ctype', 'json', 'bcmath', 'fileinfo', 'curl'
    ];
    echo '<table border="1" cellpadding="5">';
    foreach ($required_extensions as $ext) {
        $loaded = extension_loaded($ext);
        $class = $loaded ? 'ok' : 'error';
        $status = $loaded ? '✓ Instalada' : '✗ Não instalada';
        echo "<tr><td>{$ext}</td><td class='{$class}'>{$status}</td></tr>";
    }
    echo '</table>';
    echo '</div>';
    
    // ============================================
    // 3. Estrutura de Diretórios
    // ============================================
    echo '<div class="section">';
    echo '<h2>3. Estrutura de Diretórios</h2>';
    $directories = [
        'app',
        'bootstrap',
        'bootstrap/cache',
        'config',
        'database',
        'public',
        'resources',
        'routes',
        'storage',
        'storage/app',
        'storage/framework',
        'storage/framework/cache',
        'storage/framework/sessions',
        'storage/framework/views',
        'storage/logs',
        'vendor',
    ];
    echo '<table border="1" cellpadding="5">';
    foreach ($directories as $dir) {
        $exists = is_dir(__DIR__ . '/' . $dir);
        $writable = $exists ? is_writable(__DIR__ . '/' . $dir) : false;
        $class = ($exists && $writable) ? 'ok' : ($exists ? 'warning' : 'error');
        $perm = $exists ? substr(sprintf('%o', fileperms(__DIR__ . '/' . $dir)), -4) : 'N/A';
        $status = $exists ? ($writable ? "✓ OK (${perm})" : "⚠ Sem escrita (${perm})") : '✗ Não existe';
        echo "<tr><td>{$dir}</td><td class='{$class}'>{$status}</td></tr>";
    }
    echo '</table>';
    echo '</div>';
    
    // ============================================
    // 4. Arquivos Críticos
    // ============================================
    echo '<div class="section">';
    echo '<h2>4. Arquivos Críticos</h2>';
    $files = [
        '.env' => 'Configuração do ambiente',
        'artisan' => 'CLI do Laravel',
        'composer.json' => 'Dependências do projeto',
        'public/index.php' => 'Entry point do Laravel',
        'public/index.html' => 'Entry point do Vue (SPA)',
        'public/.htaccess' => 'Regras de rewrite',
        'storage/oauth-private.key' => 'Chave privada Passport',
        'storage/oauth-public.key' => 'Chave pública Passport',
        'vendor/autoload.php' => 'Autoloader do Composer',
    ];
    echo '<table border="1" cellpadding="5">';
    foreach ($files as $file => $desc) {
        $exists = file_exists(__DIR__ . '/' . $file);
        $readable = $exists ? is_readable(__DIR__ . '/' . $file) : false;
        $class = ($exists && $readable) ? 'ok' : 'error';
        $status = ($exists && $readable) ? '✓ OK' : '✗ Não encontrado';
        echo "<tr><td>{$file}</td><td>{$desc}</td><td class='{$class}'>{$status}</td></tr>";
    }
    echo '</table>';
    echo '</div>';
    
    // ============================================
    // 5. Teste de Bootstrap do Laravel
    // ============================================
    echo '<div class="section">';
    echo '<h2>5. Bootstrap do Laravel</h2>';
    try {
        require __DIR__ . '/vendor/autoload.php';
        echo '<p class="ok">✓ Autoload do Composer carregado</p>';
        
        $app = require_once __DIR__ . '/bootstrap/app.php';
        echo '<p class="ok">✓ Aplicação Laravel instanciada</p>';
        
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
        echo '<p class="ok">✓ Kernel do Laravel carregado</p>';
        
        $kernel->bootstrap();
        echo '<p class="ok">✓ Bootstrap do Laravel concluído</p>';
        
        echo '<p><strong>Ambiente:</strong> ' . app()->environment() . '</p>';
        echo '<p><strong>Debug:</strong> ' . (config('app.debug') ? 'ATIVADO' : 'DESATIVADO') . '</p>';
        echo '<p><strong>URL:</strong> ' . config('app.url') . '</p>';
        echo '<p><strong>Timezone:</strong> ' . config('app.timezone') . '</p>';
        
    } catch (Exception $e) {
        echo '<p class="error">✗ Erro ao carregar Laravel:</p>';
        echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
        echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    }
    echo '</div>';
    
    // ============================================
    // 6. Conexão com Banco de Dados
    // ============================================
    echo '<div class="section">';
    echo '<h2>6. Conexão com Banco de Dados</h2>';
    try {
        require __DIR__ . '/vendor/autoload.php';
        $app = require_once __DIR__ . '/bootstrap/app.php';
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        
        $connection = DB::connection();
        echo '<p class="ok">✓ Conexão com banco estabelecida</p>';
        
        $dbName = DB::connection()->getDatabaseName();
        echo '<p><strong>Banco:</strong> ' . $dbName . '</p>';
        
        $tables = DB::select('SHOW TABLES');
        echo '<p><strong>Tabelas:</strong> ' . count($tables) . ' encontradas</p>';
        
        if (count($tables) > 0) {
            echo '<details><summary>Ver tabelas</summary><pre>';
            foreach ($tables as $table) {
                $tableName = array_values((array)$table)[0];
                echo "- {$tableName}\n";
            }
            echo '</pre></details>';
        }
        
    } catch (Exception $e) {
        echo '<p class="error">✗ Erro na conexão com banco:</p>';
        echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
    }
    echo '</div>';
    
    // ============================================
    // 7. Variáveis de Ambiente
    // ============================================
    echo '<div class="section">';
    echo '<h2>7. Variáveis de Ambiente (.env)</h2>';
    if (file_exists(__DIR__ . '/.env')) {
        $envContent = file_get_contents(__DIR__ . '/.env');
        $lines = explode("\n", $envContent);
        
        echo '<table border="1" cellpadding="5">';
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line) || strpos($line, '#') === 0) continue;
            
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                
                // Ocultar valores sensíveis
                $sensitive = ['PASSWORD', 'KEY', 'SECRET', 'TOKEN'];
                $hide = false;
                foreach ($sensitive as $s) {
                    if (stripos($key, $s) !== false) {
                        $hide = true;
                        break;
                    }
                }
                
                $displayValue = $hide ? '********' : htmlspecialchars($value);
                echo "<tr><td>{$key}</td><td>{$displayValue}</td></tr>";
            }
        }
        echo '</table>';
    } else {
        echo '<p class="error">✗ Arquivo .env não encontrado</p>';
    }
    echo '</div>';
    
    // ============================================
    // 8. Logs Recentes
    // ============================================
    echo '<div class="section">';
    echo '<h2>8. Logs Recentes (últimas 50 linhas)</h2>';
    $logFile = __DIR__ . '/storage/logs/laravel.log';
    if (file_exists($logFile)) {
        $lines = file($logFile);
        $recent = array_slice($lines, -50);
        echo '<pre style="max-height: 400px; overflow-y: auto;">';
        echo htmlspecialchars(implode('', $recent));
        echo '</pre>';
    } else {
        echo '<p class="warning">⚠ Nenhum log encontrado</p>';
    }
    echo '</div>';
    
    // ============================================
    // 9. Teste de Permissões de Escrita
    // ============================================
    echo '<div class="section">';
    echo '<h2>9. Teste de Escrita</h2>';
    $testDirs = ['storage/logs', 'storage/framework/cache', 'bootstrap/cache'];
    foreach ($testDirs as $dir) {
        $testFile = __DIR__ . '/' . $dir . '/test_write_' . time() . '.txt';
        try {
            file_put_contents($testFile, 'test');
            if (file_exists($testFile)) {
                unlink($testFile);
                echo "<p class='ok'>✓ {$dir} - Escrita OK</p>";
            } else {
                echo "<p class='error'>✗ {$dir} - Falha ao escrever</p>";
            }
        } catch (Exception $e) {
            echo "<p class='error'>✗ {$dir} - " . $e->getMessage() . "</p>";
        }
    }
    echo '</div>';
    
    ?>
    
    <div class="section">
        <h2>⚠️ Segurança</h2>
        <p class="error">IMPORTANTE: Delete o arquivo <strong>diagnostico.php</strong> após concluir o diagnóstico!</p>
        <p>Este arquivo expõe informações sensíveis do sistema.</p>
    </div>
    
    <hr>
    <p style="text-align: center; color: #666;">
        TekManager Diagnostic Tool | Gerado em <?= date('d/m/Y H:i:s') ?>
    </p>
</body>
</html>
```

**Como usar:**
1. Envie `diagnostico.php` para a raiz via cPanel
2. Acesse: `https://seudominio.com/diagnostico.php?senha=mudar123`
3. Revise todos os itens
4. **Delete o arquivo após o uso!**

---

### Script 2: Instalador/Otimizador

Crie `install.php` na raiz:

```php
<?php
/**
 * install.php - Script de instalação/otimização para TekManager
 * 
 * Executa tarefas comuns de setup sem precisar de SSH
 * DELETE após o uso!
 */

define('INSTALL_PASSWORD', 'senha_segura_aqui');

if (!isset($_GET['senha']) || $_GET['senha'] !== INSTALL_PASSWORD) {
    die('Acesso negado');
}

// Carregar Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

?>
<!DOCTYPE html>
<html>
<head>
    <title>TekManager - Instalador</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .command { background: #fff; border-left: 4px solid #4CAF50; padding: 15px; margin: 10px 0; }
        .command.error { border-left-color: #f44336; }
        h1 { color: #333; }
        pre { background: #263238; color: #aed581; padding: 10px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>🚀 TekManager - Instalador</h1>
    
    <?php
    
    $commands = [
        'Limpar cache de configuração' => 'config:clear',
        'Limpar cache de rotas' => 'route:clear',
        'Limpar cache de views' => 'view:clear',
        'Limpar cache geral' => 'cache:clear',
        'Otimizar configuração' => 'config:cache',
        'Otimizar rotas' => 'route:cache',
        'Otimizar views' => 'view:cache',
        'Criar symlink do storage' => 'storage:link',
    ];
    
    // Se quiser executar migrations, descomente:
    // $commands['Executar migrations'] = 'migrate --force';
    
    foreach ($commands as $description => $command) {
        echo "<div class='command'>";
        echo "<strong>{$description}</strong><br>";
        echo "<code>php artisan {$command}</code><br><br>";
        
        try {
            ob_start();
            $exitCode = $kernel->call($command);
            $output = ob_get_clean();
            
            if ($exitCode === 0) {
                echo "<span style='color: green;'>✓ Sucesso</span>";
            } else {
                echo "<span style='color: red;'>✗ Falhou (código: {$exitCode})</span>";
            }
            
            if (!empty($output)) {
                echo "<pre>{$output}</pre>";
            }
        } catch (Exception $e) {
            echo "<span style='color: red;'>✗ Erro: " . htmlspecialchars($e->getMessage()) . "</span>";
        }
        
        echo "</div>";
    }
    
    ?>
    
    <hr>
    <p style="color: red;"><strong>IMPORTANTE:</strong> Delete o arquivo install.php agora!</p>
    
</body>
</html>
```

---

## 🐛 Problemas de Configuração

### Problema: APP_KEY não gerada

**Sintoma:**
```
RuntimeException: No application encryption key has been specified.
```

**Solução:**

1. No seu computador local, execute:
   ```bash
   php artisan key:generate --show
   ```

2. Copie a chave gerada (formato: `base64:...`)

3. No cPanel, edite o `.env` e adicione:
   ```env
   APP_KEY=base64:SuaChaveAqui...
   ```

**Alternativa - Gerar via PHP:**

```php
<?php
// gerar-key.php
echo 'base64:' . base64_encode(random_bytes(32));
```

---

### Problema: Erro "Class not found"

**Sintoma:**
```
Fatal error: Class 'App\Something' not found
```

**Causa:** Autoload do Composer desatualizado.

**Solução:**

Localmente, antes de gerar o ZIP:
```bash
cd laravel-json-api
composer dump-autoload --optimize
```

Ou use o script `install.php` e adicione:
```php
$commands['Atualizar autoload'] = 'optimize:clear';
```

---

### Problema: Storage symlink não funciona

**Sintoma:** Imagens/arquivos em `storage/app/public` não são acessíveis via `/storage/`.

**Causa:** O `php artisan storage:link` não funciona bem em hospedagem compartilhada.

**Solução 1 - Criar symlink manual:**

No File Manager do cPanel:
1. Delete a pasta `public/storage` se existir
2. Não é possível criar symlinks via cPanel diretamente

**Solução 2 - Copiar os arquivos:**

Em vez de symlink, copie os arquivos:
```bash
# Localmente, antes de gerar o ZIP
cp -r laravel-json-api/storage/app/public laravel-json-api/public/storage
```

Ou configure o filesystem para servir diretamente de `storage/app/public` ajustando as URLs.

**Solução 3 - Usar asset() helper com caminho completo:**

No código, em vez de:
```php
asset('storage/arquivo.jpg')
```

Use:
```php
url('storage/app/public/arquivo.jpg')
```

---

## ⚡ Problemas de Desempenho

### Problema: Aplicação muito lenta

**Diagnóstico:**

1. Verifique se os caches estão ativos:
   ```php
   // Adicione em install.php:
   Artisan::call('config:cache');
   Artisan::call('route:cache');
   Artisan::call('view:cache');
   ```

2. Ative OPcache:
   - cPanel → Select PHP Version → Extensions
   - Marque `opcache`

3. Verifique configuração do `.env`:
   ```env
   APP_DEBUG=false
   LOG_LEVEL=error
   ```

4. Use cache de configuração:
   - Nunca use `env()` diretamente no código, sempre via `config()`

---

### Problema: Timeout em requisições

**Causa:** Limite de tempo do PHP.

**Solução:**

1. No cPanel → Select PHP Version → Options:
   - `max_execution_time` = 300
   - `max_input_time` = 300

2. Ou crie `.user.ini` na pasta `public/`:
   ```ini
   max_execution_time = 300
   max_input_time = 300
   memory_limit = 256M
   ```

---

## 🔐 Problemas de Autenticação

### Problema: Login não funciona (token não persiste)

**Causas possíveis:**

1. **CORS mal configurado**
2. **Domínio da sessão incorreto**
3. **HTTPS/HTTP mismatch**

**Solução:**

1. No `.env`:
   ```env
   SESSION_DOMAIN=.seudominio.com
   SESSION_SECURE_COOKIE=true  # se usar HTTPS
   SANCTUM_STATEFUL_DOMAINS=seudominio.com,www.seudominio.com
   ```

2. Em `config/cors.php`:
   ```php
   'paths' => ['api/*', 'sanctum/csrf-cookie'],
   'allowed_origins' => [env('APP_URL')],
   'supports_credentials' => true,
   ```

3. Limpe o cache:
   ```php
   Artisan::call('config:clear');
   Artisan::call('cache:clear');
   ```

---

### Problema: Passport - "Client authentication failed"

**Causa:** Chaves OAuth não encontradas ou inválidas.

**Solução 1 - Verificar chaves:**

```php
// verificar-passport.php
<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Private key exists: " . (file_exists(storage_path('oauth-private.key')) ? 'YES' : 'NO') . "\n";
echo "Public key exists: " . (file_exists(storage_path('oauth-public.key')) ? 'YES' : 'NO') . "\n";

if (file_exists(storage_path('oauth-private.key'))) {
    echo "Private key size: " . filesize(storage_path('oauth-private.key')) . " bytes\n";
}
```

**Solução 2 - Regerar chaves (localmente):**

```bash
cd laravel-json-api
php artisan passport:keys --force
```

Depois, inclua as chaves no próximo pacote ZIP.

---

## 🚫 Limitações do HostGator

### 1. Sem Acesso SSH

**Impacto:**
- Não é possível executar comandos Artisan diretamente
- Não é possível usar Composer no servidor
- Não é possível configurar Cron jobs avançados

**Alternativas:**
- Use scripts PHP como `install.php` e `diagnostico.php`
- Compile tudo localmente antes de enviar
- Para Cron, use o Cron Jobs do cPanel com:
  ```bash
  /usr/local/bin/php /home/usuario/tekmanager/artisan schedule:run
  ```

---

### 2. Recursos Limitados

**Limites comuns:**
- **Memória:** 128-256 MB por processo
- **Tempo de execução:** 30-60 segundos
- **Processos simultâneos:** Limitado

**Impacto:**
- Imports grandes podem falhar
- Processamento pesado deve ser evitado

**Soluções:**
- Use queue com `QUEUE_CONNECTION=database` e processe via Cron
- Divida imports em chunks menores
- Otimize queries (eager loading, índices)

---

### 3. Sem Supervisor

**Impacto:**
- Não é possível rodar queue workers persistentes

**Solução:**

Use Cron para processar jobs periodicamente:

1. No cPanel → Cron Jobs
2. Adicione:
   ```bash
   * * * * * /usr/local/bin/php /home/usuario/tekmanager/artisan queue:work --stop-when-empty
   ```

Ou configure para usar `QUEUE_CONNECTION=sync` (processa na hora, sem fila).

---

### 4. Sem Redis/Memcached

**Impacto:**
- Cache e sessões devem usar `file` ou `database`

**Configuração no `.env`:**
```env
CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=database  # ou sync
```

Se o plano oferecer Redis, use:
```env
CACHE_DRIVER=redis
SESSION_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

---

### 5. Permissões Limitadas

**Impacto:**
- Não é possível executar comandos `sudo`
- Permissões de arquivos devem ser ajustadas via cPanel

**Solução:**

Use o File Manager:
- Selecione `storage/` → Permissions → 755 (recursivo)
- Selecione `bootstrap/cache/` → Permissions → 755 (recursivo)

---

## 📊 Monitoramento

### Verificar Uso de Recursos

Crie `recursos.php`:

```php
<?php
// recursos.php - Monitorar uso de recursos
header('Content-Type: application/json');

$data = [
    'memoria_usada' => memory_get_usage(true) / 1024 / 1024 . ' MB',
    'memoria_pico' => memory_get_peak_usage(true) / 1024 / 1024 . ' MB',
    'memoria_limite' => ini_get('memory_limit'),
    'tempo_execucao_max' => ini_get('max_execution_time') . 's',
    'php_version' => PHP_VERSION,
    'servidor' => $_SERVER['SERVER_SOFTWARE'] ?? 'N/A',
];

// Verificar espaço em disco
$data['espaco_livre'] = disk_free_space('/') / 1024 / 1024 / 1024 . ' GB';
$data['espaco_total'] = disk_total_space('/') / 1024 / 1024 / 1024 . ' GB';

// Verificar carga do servidor (se disponível)
if (function_exists('sys_getloadavg')) {
    $load = sys_getloadavg();
    $data['carga'] = $load;
}

echo json_encode($data, JSON_PRETTY_PRINT);
```

Acesse: `https://seudominio.com/recursos.php`

---

## 🔄 Atualizações Futuras

### Processo de Atualização

1. **Localmente:**
   ```bash
   git pull origin main
   ./deploy.sh --production
   ```

2. **No HostGator:**
   - Faça backup da pasta atual via cPanel
   - Delete os arquivos antigos (EXCETO `storage/` e `.env`)
   - Envie e extraia o novo ZIP
   - Copie o `.env` de volta
   - Execute `install.php?senha=...` para otimizar caches

3. **Teste:**
   - Verifique se a aplicação está funcionando
   - Teste login e funcionalidades principais

---

**Última atualização:** 31 de outubro de 2025
