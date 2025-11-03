# HostGator - Correção de Paths no Cache

## 🚨 Erro Comum

Ao acessar a aplicação no HostGator, você pode receber:

```
Symfony Exception
ErrorException
HTTP 500 Internal Server Error

file_put_contents(/mnt/f/Work/teksea/vue-tekmanager/laravel-json-api/storage/framework/views/...): 
Failed to open stream: No such file or directory
```

Ou variações como:
```
Undefined variable 'mnt'
file_put_contents(/home/usuario/...): Permission denied
```

---

## 🔍 Diagnóstico

Este erro ocorre porque:

1. **O arquivo `bootstrap/cache/config.php` foi gerado localmente** com caminhos absolutos da sua máquina de desenvolvimento
2. Esse arquivo é um "cache" da configuração do Laravel
3. **Quando o HostGator tenta usar este arquivo**, os caminhos não existem no servidor
4. O Laravel tenta escrever em um path inválido e falha com erro 500

**Exemplo do problema:**
```
Máquina Local (Windows/Mac):
bootstrap/cache/config.php contém:
  'path' => '/mnt/f/Work/teksea/laravel-json-api/storage'

HostGator:
O servidor tenta acessar '/mnt/f/Work/teksea/laravel-json-api/storage'
Esse caminho NÃO existe → ERRO 500
```

---

## ✅ Solução Rápida

### Via cPanel File Manager (Recomendado)

1. Faça login no cPanel
2. Abra **File Manager**
3. Navigate até a raiz da aplicação
4. Entre na pasta `bootstrap/cache/`
5. Procure pelo arquivo `config.php`
6. **Delete-o**
7. Acesse a aplicação normalmente

**Pronto!** Na próxima requisição, Laravel vai regenerar o arquivo com paths corretos do servidor.

### Via SSH (Se tiver acesso)

```bash
ssh usuario@seudominio.com
rm ~/public_html/bootstrap/cache/config.php
```

### Alternativa - Limpar Todos os Caches

Se quiser ser mais agressivo, delete todos os arquivos da pasta `bootstrap/cache/`:

```bash
# Via cPanel File Manager:
# - Selecione bootstrap/cache/
# - Delete todos os arquivos .php dentro dela
```

Ou crie um arquivo `cleanup.php` na raiz:

```php
<?php
// cleanup.php - Delete após usar!
$files = glob(__DIR__ . '/bootstrap/cache/*.php');
foreach ($files as $file) {
    if (is_file($file)) {
        @unlink($file);
    }
}
echo "✓ Caches limpos!";
?>
```

Acesse: `https://seudominio.com/cleanup.php`

---

## 🛡️ Prevenção

### Ao Gerar o Pacote

Certifique-se de que o script `deploy.sh` está sendo executado corretamente:

```bash
./deploy.sh --production
```

Este script já remove automaticamente:
- ✅ `bootstrap/cache/*.php`
- ✅ `storage/framework/views/*`
- ✅ `storage/framework/cache/*`
- ✅ `storage/logs/*.log`

**Se ainda assim receber o erro**, significa que:
1. Um arquivo antigo foi mantido no staging
2. Ou você fez upload de uma versão mais antiga

### Ao Atualizar a Aplicação

Sempre que atualizar os arquivos no HostGator:

1. **Delete `bootstrap/cache/config.php`** antes ou depois da atualização
2. Delete também `bootstrap/cache/routes.php` se fez mudanças em rotas
3. Delete `storage/framework/views/*` se atualizou templates Blade

---

## 🔄 Processo Completo de Correção

Se a aplicação está dando erro 500:

### Passo 1: Limpar Caches

1. Via cPanel File Manager:
   - Delete `bootstrap/cache/config.php`
   - Delete `bootstrap/cache/routes.php`
   - Delete todos os arquivos em `storage/framework/views/`

### Passo 2: Ajustar Permissões

1. Selecione `storage/` → Permissions → 755 → Recursivo
2. Selecione `bootstrap/cache/` → Permissions → 755 → Recursivo

### Passo 3: Verificar `.env`

Abra o arquivo `.env` e confirme:
```env
APP_DEBUG=false          # ou true temporariamente para ver erros
APP_ENV=production
APP_URL=https://seudominio.com
```

### Passo 4: Testar

Acesse a aplicação:
```
https://seudominio.com
```

Se der erro 500 novamente, ative `APP_DEBUG=true` temporariamente para ver o erro real.

---

## 📊 Checklist de Debug

- [ ] Delete `bootstrap/cache/config.php`
- [ ] Delete `bootstrap/cache/routes.php`
- [ ] Delete `storage/framework/views/*`
- [ ] Permissão `storage/` = 755 (recursivo)
- [ ] Permissão `bootstrap/cache/` = 755 (recursivo)
- [ ] Arquivo `.env` existe e está configurado
- [ ] `APP_KEY` está definida em `.env`
- [ ] Banco de dados está acessível
- [ ] PHP 8.1+ está ativo

---

## 🚀 Próximas Etapas

Se após essas correções a aplicação ainda não funcionar:

1. Consulte `storage/logs/laravel.log` (via File Manager) para ver o erro real
2. Use o script de diagnóstico: `doc/HOSTGATOR-TROUBLESHOOTING.md`
3. Crie um arquivo `diagnostico.php` (veja em HOSTGATOR-TROUBLESHOOTING.md)

---

## ⚠️ Importante

> **Nunca execute `php artisan config:cache` no HostGator sem saber o que está fazendo.**
> 
> Este comando gera o arquivo `bootstrap/cache/config.php` com os paths do servidor atual.
> Se feito localmente antes de enviar o ZIP, os paths estarão errados.
> 
> Se precisar de cache de configuração, deixe o Laravel gerar automaticamente (sem pré-cache).

---

**Última atualização:** 3 de novembro de 2025

