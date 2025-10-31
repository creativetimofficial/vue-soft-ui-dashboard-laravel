# HostGator - Correção de Permissões e Erros Comuns

Guia para corrigir problemas de permissões e caminhos após deploy no HostGator.

---

## ⚠️ Problema Comum: Permission Denied no Storage

### Sintoma:
```json
{
  "message": "There is no existing directory at \"/caminho/errado/storage/logs\" and it could not be created: Permission denied",
  "exception": "UnexpectedValueException"
}
```

### Causa:
1. Views compiladas com caminhos absolutos do ambiente local
2. Permissões incorretas das pastas `storage/` e `bootstrap/cache/`
3. Caches do Laravel com referências a caminhos antigos

---

## 🔧 Solução Rápida (via cPanel)

### Passo 1: Corrigir Permissões

**No File Manager do cPanel:**

1. Navegue até a raiz da aplicação
2. Selecione a pasta `storage/`
3. Clique em **"Change Permissions"** ou **"Permissões"**
4. Configure para: **755**
5. Marque: ☑ **"Recurse into subdirectories"** (recursivo)
6. Clique em **"Change Permissions"**

7. Repita para `bootstrap/cache/`:
   - Selecione `bootstrap/cache/`
   - Permissão: **755**
   - Recursivo: ☑ Sim

### Passo 2: Limpar Caches Antigos

**Opção A - Via Script PHP:**

Crie `limpar-cache.php` na raiz:

```php
<?php
// limpar-cache.php - DELETE após usar!
define('LARAVEL_START', microtime(true));
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<pre>Limpando caches...\n\n";

$commands = [
    'config:clear' => 'Limpar cache de configuração',
    'route:clear' => 'Limpar cache de rotas',
    'view:clear' => 'Limpar cache de views',
    'cache:clear' => 'Limpar cache geral',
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

echo "\n✓ Concluído!\nDELETE este arquivo agora!</pre>";
```

1. Envie via File Manager
2. Acesse: `https://seudominio.com/limpar-cache.php`
3. **DELETE o arquivo**

**Opção B - Via File Manager:**

1. Delete manualmente:
   - `storage/framework/views/*.php`
   - `storage/framework/cache/*.php`
   - `bootstrap/cache/*.php` (exceto `.gitignore`)

2. Mantenha os `.gitkeep` se existirem

---

## 🛠️ Solução Permanente

### Corrigir o Deploy Local

O problema acontece porque o pacote ZIP pode incluir views compiladas com caminhos do Windows/Linux local.

**Já está corrigido na versão atualizada do `deploy.sh`:**

```bash
# Gerar novo pacote (já corrigido)
./deploy.sh --production
```

O script agora:
1. ✅ Limpa views compiladas antes de zipar
2. ✅ Remove caches com caminhos absolutos
3. ✅ Cria estrutura vazia de diretórios
4. ✅ Adiciona .gitkeep nas pastas vazias

---

## 📋 Checklist de Permissões

Execute após cada deploy:

- [ ] **storage/** → 755 (recursivo)
- [ ] **storage/app/** → 755
- [ ] **storage/framework/** → 755
- [ ] **storage/framework/cache/** → 755
- [ ] **storage/framework/sessions/** → 755
- [ ] **storage/framework/views/** → 755
- [ ] **storage/logs/** → 755
- [ ] **bootstrap/cache/** → 755

---

## 🔍 Verificar Permissões Atuais

Crie `verificar-permissoes.php`:

```php
<?php
// verificar-permissoes.php - DELETE após usar!

$dirs = [
    'storage',
    'storage/app',
    'storage/framework',
    'storage/framework/cache',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
    'bootstrap/cache',
];

echo "<pre><strong>Verificação de Permissões</strong>\n\n";
echo str_pad('Diretório', 40) . str_pad('Permissão', 12) . "Status\n";
echo str_repeat('-', 70) . "\n";

foreach ($dirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (is_dir($path)) {
        $perms = substr(sprintf('%o', fileperms($path)), -4);
        $writable = is_writable($path);
        $status = $writable ? '✓ OK' : '✗ SEM ESCRITA';
        $color = $writable ? '' : ' style="color: red;"';
        echo str_pad($dir, 40) . str_pad($perms, 12);
        echo "<span{$color}>{$status}</span>\n";
    } else {
        echo str_pad($dir, 40) . str_pad('N/A', 12);
        echo "<span style='color: orange;'>⚠ NÃO EXISTE</span>\n";
    }
}

echo "\n</pre>";
echo "<p><strong>DELETE este arquivo após verificar!</strong></p>";
```

Acesse: `https://seudominio.com/verificar-permissoes.php`

---

## 🐛 Debug Avançado

### Habilitar Logs Detalhados

Edite `.env` temporariamente:

```env
APP_DEBUG=true
LOG_LEVEL=debug
```

**⚠️ IMPORTANTE:** Desative em produção após debugar:

```env
APP_DEBUG=false
LOG_LEVEL=error
```

### Ver Logs de Erro

**Opção 1 - Via File Manager:**
1. Navegue até `storage/logs/`
2. Abra `laravel.log`
3. Role até o final para ver erros recentes

**Opção 2 - Via Script PHP:**

Crie `ver-logs.php`:

```php
<?php
// ver-logs.php - DELETE após usar!
$logFile = __DIR__ . '/storage/logs/laravel.log';

if (file_exists($logFile)) {
    $lines = file($logFile);
    $recent = array_slice($lines, -100); // Últimas 100 linhas
    
    echo "<pre>";
    echo "<strong>Últimas 100 linhas do log:</strong>\n\n";
    echo htmlspecialchars(implode('', $recent));
    echo "</pre>";
} else {
    echo "<p>Arquivo de log não encontrado.</p>";
}

echo "<p><strong>DELETE este arquivo!</strong></p>";
```

---

## 🔐 Permissões Seguras

### Por que 755 e não 777?

- **755** = `rwxr-xr-x`
  - Dono: leitura, escrita, execução (7)
  - Grupo: leitura, execução (5)
  - Outros: leitura, execução (5)

- **777** = `rwxrwxrwx` ❌ **NÃO USE!**
  - Qualquer usuário pode escrever (risco de segurança)

### Em Hospedagem Compartilhada:
- PHP geralmente roda como o **usuário do cPanel**
- Então o "dono" dos arquivos é você mesmo
- 755 é suficiente e mais seguro

---

## 📝 Script Completo de Fix

Crie `fix-all.php` com todas as correções:

```php
<?php
// fix-all.php - Corrige permissões e limpa caches
// DELETE após usar!

define('LARAVEL_START', microtime(true));
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<pre><strong>=== TekManager - Fix de Permissões e Caches ===</strong>\n\n";

// 1. Limpar caches
echo "<strong>1. Limpando caches...</strong>\n";
$commands = [
    'config:clear',
    'route:clear',
    'view:clear',
    'cache:clear',
];

foreach ($commands as $cmd) {
    echo "  → {$cmd}... ";
    try {
        $kernel->call($cmd);
        echo "OK\n";
    } catch (Exception $e) {
        echo "ERRO\n";
    }
}

// 2. Verificar permissões
echo "\n<strong>2. Verificando permissões...</strong>\n";
$dirs = [
    'storage',
    'storage/app',
    'storage/framework',
    'storage/framework/cache',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
    'bootstrap/cache',
];

$needsFix = false;
foreach ($dirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (is_dir($path)) {
        $writable = is_writable($path);
        if (!$writable) {
            echo "  ✗ {$dir} - SEM ESCRITA\n";
            $needsFix = true;
        } else {
            echo "  ✓ {$dir} - OK\n";
        }
    } else {
        echo "  ⚠ {$dir} - NÃO EXISTE\n";
        // Tentar criar
        if (mkdir($path, 0755, true)) {
            echo "    → Criado com sucesso\n";
        }
    }
}

// 3. Gerar caches otimizados
echo "\n<strong>3. Gerando caches otimizados...</strong>\n";
$cacheCommands = [
    'config:cache',
    'route:cache',
    // NÃO fazer view:cache - será feito sob demanda
];

foreach ($cacheCommands as $cmd) {
    echo "  → {$cmd}... ";
    try {
        $kernel->call($cmd);
        echo "OK\n";
    } catch (Exception $e) {
        echo "ERRO\n";
    }
}

echo "\n<strong>=== Concluído! ===</strong>\n";

if ($needsFix) {
    echo "\n<span style='color: red;'>";
    echo "⚠ ATENÇÃO: Algumas pastas não têm permissão de escrita.\n";
    echo "Corrija via cPanel > File Manager:\n";
    echo "  1. Selecione 'storage/' → Change Permissions → 755 (recursivo)\n";
    echo "  2. Selecione 'bootstrap/cache/' → Change Permissions → 755\n";
    echo "</span>\n";
}

echo "\n<strong>DELETE o arquivo fix-all.php agora!</strong>\n";
echo "</pre>";
```

---

## 🚀 Ordem de Execução Recomendada

Após deploy, execute na seguinte ordem:

1. **Corrigir permissões via cPanel** (755 em storage/ e bootstrap/cache/)
2. **Executar `fix-all.php`** (limpa e regenera caches)
3. **Verificar com `verificar-permissoes.php`**
4. **Testar a aplicação**
5. **DELETE todos os scripts .php temporários**

---

## 📊 Troubleshooting

### Erro persiste após fix

1. **Verifique o .env:**
   - Não deve ter caminhos absolutos
   - Deve ter `APP_KEY` válida

2. **Limpe o browser:**
   - Ctrl+Shift+Delete
   - Limpar cookies do domínio

3. **Verifique logs do Apache:**
   - cPanel → Metrics → Errors
   - Últimas linhas mostram o erro real

### Storage ainda sem permissão

Se mesmo com 755 não funciona, tente:

```bash
# Via terminal (se tiver SSH temporário)
find storage -type d -exec chmod 755 {} \;
find storage -type f -exec chmod 644 {} \;
find bootstrap/cache -type d -exec chmod 755 {} \;
find bootstrap/cache -type f -exec chmod 644 {} \;
```

Ou via script PHP:

```php
<?php
// fix-permissions.php
function setPermissionsRecursive($path) {
    if (is_dir($path)) {
        chmod($path, 0755);
        $items = scandir($path);
        foreach ($items as $item) {
            if ($item != '.' && $item != '..') {
                setPermissionsRecursive($path . '/' . $item);
            }
        }
    } else {
        chmod($path, 0644);
    }
}

setPermissionsRecursive(__DIR__ . '/storage');
setPermissionsRecursive(__DIR__ . '/bootstrap/cache');

echo "Permissões ajustadas!";
```

---

**Última atualização:** 31 de outubro de 2025
