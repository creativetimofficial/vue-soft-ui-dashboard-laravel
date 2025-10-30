# 🚀 Guia Rápido de Deploy - TekManager

## Comandos Essenciais

### Deploy Completo
```bash
./deploy.sh
```

### Deploy Apenas Frontend
```bash
./deploy.sh --frontend-only
```

### Deploy Apenas Backend
```bash
./deploy.sh --backend-only
```

### Deploy Rápido (sem backup)
```bash
./deploy.sh --no-backup
```

### Corrigir Permissões no Servidor
```bash
./fix-permissions.sh
```

## Gerenciamento Remoto

### Menu Interativo
```bash
./manage.sh
```

### Comandos Diretos
```bash
./manage.sh ssh              # Conectar ao servidor
./manage.sh error-log        # Ver logs de erro
./manage.sh status           # Status dos serviços
./manage.sh restart          # Reiniciar Apache
./manage.sh clear-cache      # Limpar cache do Laravel
./manage.sh migrate          # Executar migrations
```

## Acesso SSH Direto
```bash
ssh -i ~/.ssh/k2on_2025_a.pem admin@54.89.226.28
```

## Primeira Configuração

1. **Criar arquivo de configuração:**
   ```bash
   cp .env.deploy.example .env.deploy
   ```

2. **Tornar scripts executáveis (se necessário):**
   ```bash
   chmod +x deploy.sh manage.sh
   ```

3. **Testar conexão:**
   ```bash
   ./manage.sh ssh
   ```

4. **Fazer primeiro deploy:**
   ```bash
   ./deploy.sh
   ```

## URLs

- **Aplicação**: http://54.89.226.28:8000
- **API**: http://54.89.226.28:8000/api

## Estrutura no Servidor

```
/home/admin/teklegacy/
├── backend/          # API Laravel
├── frontend/         # SPA Vue.js
└── /home/admin/backups/  # Backups automáticos
```

## Logs Importantes

```bash
# Apache Error
sudo tail -f /var/log/apache2/teklegacy-error.log

# Apache Access
sudo tail -f /var/log/apache2/teklegacy-access.log

# Laravel
tail -f /home/admin/teklegacy/backend/storage/logs/laravel.log
```

## Troubleshooting

### Erro de permissão durante deploy (Permission denied)
```bash
./fix-permissions.sh
./deploy.sh
```

### Cache não limpa
```bash
./manage.sh clear-cache
```

### Apache não inicia
```bash
./manage.sh ssh
sudo systemctl status apache2
sudo journalctl -xe
```

### Permissões incorretas
```bash
./fix-permissions.sh
# ou manualmente:
./manage.sh ssh
cd /home/admin/teklegacy/backend
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Rollback de emergência
```bash
./manage.sh restore
```

## Documentação Completa

Ver arquivo `DEPLOY.md` para documentação detalhada.
