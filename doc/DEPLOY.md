# Deploy do TekManager

Este documento descreve o processo de deploy automatizado do TekManager.

## 📋 Pré-requisitos

- `rsync` instalado localmente
- Chave SSH configurada para acesso ao servidor
- Node.js e npm instalados (para build do frontend)
- Composer instalado no servidor remoto

## 🚀 Configuração Inicial

1. **Copiar o arquivo de exemplo de configuração:**
   ```bash
   cp .env.deploy.example .env.deploy
   ```

2. **Editar as configurações em `.env.deploy`:**
   ```bash
   nano .env.deploy
   ```
   
   O arquivo já está pré-configurado com os valores corretos do servidor:
   - Host: 54.89.226.28
   - Usuário: admin
   - Chave SSH: ~/.ssh/k2on_2025_a.pem
   - Diretórios de destino: /home/admin/teklegacy/backend e /frontend

3. **Verificar permissões da chave SSH:**
   ```bash
   chmod 600 ~/.ssh/k2on_2025_a.pem
   ```

## 📦 Uso do Script de Deploy

### Deploy Completo (Backend + Frontend)
```bash
./deploy.sh
```

### Deploy Apenas do Backend
```bash
./deploy.sh --backend-only
```

### Deploy Apenas do Frontend
```bash
./deploy.sh --frontend-only
```

### Deploy sem Backup
```bash
./deploy.sh --no-backup
```

### Deploy sem Build do Frontend (usar dist existente)
```bash
./deploy.sh --no-build
```

### Combinação de Opções
```bash
./deploy.sh --backend-only --no-backup --skip-composer
```

## 🔧 Opções Disponíveis

| Opção | Descrição |
|-------|-----------|
| `--backend-only` | Deploy apenas do backend (Laravel) |
| `--frontend-only` | Deploy apenas do frontend (Vue.js) |
| `--no-build` | Não executa build do frontend (usa dist existente) |
| `--no-backup` | Não cria backup antes do deploy |
| `--skip-composer` | Não executa composer install no servidor |
| `--skip-restart` | Não reinicia o Apache |
| `--help` | Exibe ajuda |

## 🔄 Processo de Deploy

O script executa as seguintes etapas:

### 1. Verificações Iniciais
- ✓ Verifica existência do arquivo de configuração
- ✓ Verifica dependências (rsync)
- ✓ Valida chave SSH e permissões
- ✓ Testa conectividade com o servidor

### 2. Build do Frontend (se aplicável)
- ✓ Instala dependências npm (se necessário)
- ✓ Executa `npm run build`
- ✓ Gera arquivos otimizados em `dist/`

### 3. Backup (se habilitado)
- ✓ Cria backup timestamped no servidor
- ✓ Mantém apenas os 5 backups mais recentes
- ✓ Localização: `/home/admin/backups/`

### 4. Deploy do Backend
- ✓ Sincroniza arquivos via rsync
- ✓ Exclui automaticamente: .git, node_modules, vendor, etc.
- ✓ Executa `composer install --no-dev --optimize-autoloader`
- ✓ Ajusta permissões (storage, bootstrap/cache)
- ✓ Limpa e otimiza cache do Laravel

### 5. Deploy do Frontend
- ✓ Sincroniza arquivos do diretório `dist/`
- ✓ Ajusta permissões para www-data

### 6. Reinício do Apache
- ✓ Reinicia o serviço Apache2
- ✓ Verifica status dos serviços

### 7. Verificação Final
- ✓ Mostra status dos serviços
- ✓ Exibe últimas linhas do log de erro

## 📁 Estrutura no Servidor

```
/home/admin/teklegacy/
├── backend/           # Aplicação Laravel (API)
│   ├── app/
│   ├── public/
│   ├── storage/
│   └── ...
├── frontend/          # Aplicação Vue.js (SPA)
│   ├── css/
│   ├── js/
│   ├── index.html
│   └── ...
└── backups/          # Backups automáticos
    ├── tekmanager_20251030_150000_backend/
    └── tekmanager_20251030_150000_frontend/
```

## 🔐 Configuração do Apache

O servidor está configurado para rodar na porta 8000:
- Frontend: http://54.89.226.28:8000
- API: http://54.89.226.28:8000/api

Arquivo de configuração: `/etc/apache2/sites-available/teklegacy.conf`

## ⚠️ Arquivos Excluídos do Deploy

O script automaticamente exclui do sync:
- `.git/` e `.gitignore`
- `node_modules/`
- `vendor/` (será instalado via composer no servidor)
- `.env.example`
- Arquivos de cache e logs
- `.editorconfig`, `.styleci.yml`

## 🔍 Logs e Troubleshooting

### Ver logs do Apache no servidor:
```bash
ssh -i ~/.ssh/k2on_2025_a.pem admin@54.89.226.28
sudo tail -f /var/log/apache2/teklegacy-error.log
sudo tail -f /var/log/apache2/teklegacy-access.log
```

### Verificar status do Apache:
```bash
ssh -i ~/.ssh/k2on_2025_a.pem admin@54.89.226.28 "sudo systemctl status apache2"
```

### Verificar permissões:
```bash
ssh -i ~/.ssh/k2on_2025_a.pem admin@54.89.226.28
ls -la /home/admin/teklegacy/backend/storage
```

## 🛡️ Segurança

- ⚠️ **IMPORTANTE**: O arquivo `.env.deploy` contém informações sensíveis
- ✓ Já está adicionado ao `.gitignore`
- ✓ Nunca commite este arquivo no repositório
- ✓ A chave SSH deve ter permissões 600
- ✓ Use `.env.deploy.example` como template

## 🔄 Rollback

Para fazer rollback em caso de problemas:

```bash
# Conectar ao servidor
ssh -i ~/.ssh/k2on_2025_a.pem admin@54.89.226.28

# Listar backups disponíveis
ls -lh /home/admin/backups/

# Restaurar backup (ajuste o timestamp)
sudo rm -rf /home/admin/teklegacy/backend
sudo cp -r /home/admin/backups/tekmanager_20251030_150000_backend /home/admin/teklegacy/backend

sudo rm -rf /home/admin/teklegacy/frontend
sudo cp -r /home/admin/backups/tekmanager_20251030_150000_frontend /home/admin/teklegacy/frontend

# Ajustar permissões
sudo chown -R www-data:www-data /home/admin/teklegacy/backend/storage
sudo chown -R www-data:www-data /home/admin/teklegacy/frontend

# Reiniciar Apache
sudo systemctl restart apache2
```

## 📝 Notas Importantes

1. **Arquivo .env do Backend**: O script NÃO sincroniza o arquivo `.env` do Laravel. Certifique-se de que ele existe e está configurado corretamente no servidor.

2. **Primeira Execução**: Na primeira vez que executar o deploy, o composer install pode demorar alguns minutos.

3. **Permissions**: O script ajusta automaticamente as permissões para www-data, mas pode ser necessário ajustar manualmente em alguns casos.

4. **Database Migrations**: O script NÃO executa migrations automaticamente. Execute manualmente se necessário:
   ```bash
   ssh -i ~/.ssh/k2on_2025_a.pem admin@54.89.226.28
   cd /home/admin/teklegacy/backend
   php artisan migrate
   ```

## 🆘 Suporte

Em caso de problemas:

1. Verifique os logs do Apache
2. Verifique permissões dos diretórios
3. Execute o script com `--help` para ver todas as opções
4. Use `--no-backup` e `--skip-restart` para deploys rápidos durante testes

## 📞 Contato

Para dúvidas ou problemas, entre em contato com a equipe TekSea.
