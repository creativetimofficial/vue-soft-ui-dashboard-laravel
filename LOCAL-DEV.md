# TekManager - Guia de Desenvolvimento Local

## 📋 Pré-requisitos

Antes de rodar o sistema localmente, certifique-se de ter instalado:

- **PHP 8.1+** (você tem 8.3.10 ✓)
- **Composer** (gerenciador de dependências PHP)
- **Node.js 16+** (você tem v16.20.2 ✓)
- **NPM** (gerenciador de pacotes Node)
- **MySQL/MariaDB** (opcional, se quiser usar banco local)

## 🚀 Início Rápido

### Opção 1: Script Automatizado (Recomendado)

Execute o script que configura e inicia automaticamente backend e frontend:

```bash
cd /home/cesar/work/tekmanager
./run-local.sh
```

O script irá:
1. ✓ Verificar todos os pré-requisitos
2. ✓ Configurar o backend Laravel (porta 8000)
3. ✓ Configurar o frontend Vue.js (porta 8080)
4. ✓ Instalar dependências (se necessário)
5. ✓ Iniciar ambos os servidores

Acesse:
- **Frontend**: http://localhost:8080
- **Backend API**: http://localhost:8000/api/v2

Para parar os servidores:
```bash
./stop-local.sh
```

Ou pressione `Ctrl+C` no terminal onde o script está rodando.

---

### Opção 2: Iniciar Manualmente

Se preferir ter mais controle, siga os passos abaixo:

#### Backend (Laravel)

1. Navegue até o diretório do backend:
```bash
cd /home/cesar/work/tekmanager/laravel-json-api
```

2. Copie o arquivo de configuração local:
```bash
cp .env.local .env
```

3. Instale as dependências (se ainda não instalou):
```bash
composer install
```

4. Configure o banco de dados no arquivo `.env` (se necessário):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tekmanager_local
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

5. Execute as migrações (se tiver banco local):
```bash
php artisan migrate
```

6. Limpe os caches:
```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

7. Inicie o servidor Laravel:
```bash
php artisan serve
```

O backend estará disponível em: http://localhost:8000

#### Frontend (Vue.js)

1. Abra um **novo terminal** e navegue até o diretório do frontend:
```bash
cd /home/cesar/work/tekmanager/vue-soft-ui-dashboard-laravel
```

2. Copie o arquivo de configuração local:
```bash
cp .env.local .env
```

3. Instale as dependências (se ainda não instalou):
```bash
npm install
```

4. Inicie o servidor de desenvolvimento:
```bash
npm run serve
```

O frontend estará disponível em: http://localhost:8080

---

## 🔧 Configuração

### Backend (.env)

O arquivo `.env.local` já está configurado para desenvolvimento local com:
- `APP_URL=http://localhost:8000`
- `APP_DEBUG=true`
- Banco de dados MySQL local (ajuste se necessário)

### Frontend (.env)

O arquivo `.env.local` já está configurado com:
- `VUE_APP_BASE_URL=http://localhost:8080`
- `VUE_APP_API_BASE_URL=http://localhost:8000/api/v2`

---

## 🗄️ Banco de Dados

### Opção 1: Usar o Banco Remoto (mais fácil)

No arquivo `.env` do backend, mantenha as configurações atuais:
```env
DB_HOST=54.89.226.28
DB_DATABASE=TEKMANAGER
DB_USERNAME=root
DB_PASSWORD=TRQy2lVXtX35nyqn
```

### Opção 2: Usar Banco Local

1. Crie um banco de dados MySQL local:
```bash
mysql -u root -p
CREATE DATABASE tekmanager_local CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

2. Ajuste o `.env` do backend:
```env
DB_HOST=127.0.0.1
DB_DATABASE=tekmanager_local
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

3. Execute as migrações:
```bash
cd /home/cesar/work/tekmanager/laravel-json-api
php artisan migrate
```

---

## 📊 Logs e Debug

### Ver logs do backend:
```bash
tail -f /tmp/tekmanager-backend.log
```

### Ver logs do frontend:
```bash
tail -f /tmp/tekmanager-frontend.log
```

### Ver logs do Laravel:
```bash
tail -f /home/cesar/work/tekmanager/laravel-json-api/storage/logs/laravel.log
```

---

## 🐛 Troubleshooting

### Porta já em uso

Se as portas 8000 ou 8080 já estiverem em uso:

```bash
# Verificar o que está usando a porta 8000
lsof -i :8000

# Matar o processo
kill -9 <PID>

# Ou use o script de parada
./stop-local.sh
```

### Erro de permissão no Laravel

```bash
cd /home/cesar/work/tekmanager/laravel-json-api
chmod -R 775 storage bootstrap/cache
```

### Dependências não instaladas

Backend:
```bash
cd /home/cesar/work/tekmanager/laravel-json-api
composer install
```

Frontend:
```bash
cd /home/cesar/work/tekmanager/vue-soft-ui-dashboard-laravel
npm install
```

### Erro de CORS

Se encontrar erros de CORS, verifique o arquivo `config/cors.php` do Laravel.

### Cache do navegador

Limpe o cache do navegador ou use modo anônimo (Ctrl+Shift+N no Chrome).

---

## 🔄 Atualizando o Código

Sempre que atualizar o código:

**Backend:**
```bash
cd /home/cesar/work/tekmanager/laravel-json-api
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

**Frontend:**
```bash
cd /home/cesar/work/tekmanager/vue-soft-ui-dashboard-laravel
# O Vue.js recompila automaticamente em modo de desenvolvimento
```

---

## 📝 Arquivos Importantes

- `/home/cesar/work/tekmanager/run-local.sh` - Inicia tudo automaticamente
- `/home/cesar/work/tekmanager/stop-local.sh` - Para os servidores
- `/home/cesar/work/tekmanager/laravel-json-api/.env.local` - Config do backend local
- `/home/cesar/work/tekmanager/vue-soft-ui-dashboard-laravel/.env.local` - Config do frontend local

---

## 🌐 Ambientes

| Ambiente | Frontend | Backend API |
|----------|----------|-------------|
| **Local** | http://localhost:8080 | http://localhost:8000/api/v2 |
| **Produção** | http://54.89.226.28:8000 | http://54.89.226.28:8000/api/v2 |

---

## 💡 Dicas

1. **Hot Reload**: O frontend Vue.js atualiza automaticamente quando você edita arquivos
2. **Debug**: Use `dd()` no Laravel para debug rápido
3. **Console**: Abra o DevTools do navegador (F12) para ver erros no frontend
4. **API Testing**: Use Postman ou curl para testar endpoints da API

---

## 🆘 Suporte

Se encontrar problemas:
1. Verifique os logs (backend e frontend)
2. Certifique-se de que todas as dependências estão instaladas
3. Limpe os caches do Laravel
4. Reinicie os servidores

---

**Desenvolvido por TekSea © 2025**
