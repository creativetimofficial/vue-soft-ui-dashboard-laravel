#!/bin/bash

################################################################################
# Script de Gerenciamento Remoto - TekManager
# Atalhos para tarefas comuns de administração no servidor
################################################################################

set -e

# Cores
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

# Diretório do script
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$SCRIPT_DIR"

# Carregar configurações
ENV_FILE=".env.deploy"
if [ ! -f "$ENV_FILE" ]; then
    echo -e "${RED}Erro: Arquivo .env.deploy não encontrado${NC}"
    exit 1
fi

source "$ENV_FILE"
DEPLOY_KEY="${DEPLOY_KEY/#\~/$HOME}"

# Função para SSH
do_ssh() {
    ssh -i "$DEPLOY_KEY" "${DEPLOY_USER}@${DEPLOY_HOST}" "$@"
}

# Menu
show_menu() {
    echo -e "\n${BLUE}=== TekManager - Gerenciamento Remoto ===${NC}\n"
    echo "1) Conectar ao servidor (SSH)"
    echo "2) Ver logs do Apache (Error)"
    echo "3) Ver logs do Apache (Access)"
    echo "4) Ver logs do Laravel"
    echo "5) Status dos serviços"
    echo "6) Reiniciar Apache"
    echo "7) Limpar cache do Laravel"
    echo "8) Executar migrations"
    echo "9) Ver espaço em disco"
    echo "10) Ver processos PHP"
    echo "11) Listar backups"
    echo "12) Restaurar último backup"
    echo "13) Corrigir permissões"
    echo "0) Sair"
    echo -e "\n${YELLOW}Escolha uma opção:${NC} "
}

case "${1:-menu}" in
    1|ssh)
        echo -e "${GREEN}Conectando ao servidor...${NC}"
        ssh -i "$DEPLOY_KEY" "${DEPLOY_USER}@${DEPLOY_HOST}"
        ;;
    
    2|error-log)
        echo -e "${GREEN}Logs de erro do Apache:${NC}"
        do_ssh "sudo tail -f /var/log/apache2/teklegacy-error.log"
        ;;
    
    3|access-log)
        echo -e "${GREEN}Logs de acesso do Apache:${NC}"
        do_ssh "sudo tail -f /var/log/apache2/teklegacy-access.log"
        ;;
    
    4|laravel-log)
        echo -e "${GREEN}Logs do Laravel:${NC}"
        do_ssh "tail -f ${DEPLOY_BACKEND_DEST}/storage/logs/laravel.log"
        ;;
    
    5|status)
        echo -e "${GREEN}Status dos serviços:${NC}"
        do_ssh << 'EOF'
            echo "Apache:"
            sudo systemctl status apache2 | head -n 10
            echo ""
            echo "Espaço em disco:"
            df -h | grep -E '(Filesystem|/dev/)'
            echo ""
            echo "Memória:"
            free -h
EOF
        ;;
    
    6|restart)
        echo -e "${YELLOW}Reiniciando Apache...${NC}"
        do_ssh "sudo systemctl restart apache2"
        echo -e "${GREEN}Apache reiniciado!${NC}"
        ;;
    
    7|clear-cache)
        echo -e "${YELLOW}Limpando cache do Laravel...${NC}"
        do_ssh << EOF
            cd ${DEPLOY_BACKEND_DEST}
            php artisan config:clear
            php artisan cache:clear
            php artisan route:clear
            php artisan view:clear
            echo "Cache limpo!"
EOF
        echo -e "${GREEN}Cache limpo!${NC}"
        ;;
    
    8|migrate)
        echo -e "${YELLOW}Executando migrations...${NC}"
        do_ssh << EOF
            cd ${DEPLOY_BACKEND_DEST}
            php artisan migrate --force
EOF
        echo -e "${GREEN}Migrations executadas!${NC}"
        ;;
    
    9|disk)
        echo -e "${GREEN}Espaço em disco:${NC}"
        do_ssh << EOF
            echo "Uso geral:"
            df -h
            echo ""
            echo "Tamanho dos diretórios principais:"
            du -sh ${DEPLOY_BACKEND_DEST} ${DEPLOY_FRONTEND_DEST} ${BACKUP_DIR} 2>/dev/null
EOF
        ;;
    
    10|processes)
        echo -e "${GREEN}Processos PHP:${NC}"
        do_ssh "ps aux | grep php | grep -v grep"
        ;;
    
    11|list-backups)
        echo -e "${GREEN}Backups disponíveis:${NC}"
        do_ssh "ls -lht ${BACKUP_DIR}/ 2>/dev/null || echo 'Nenhum backup encontrado'"
        ;;
    
    12|restore)
        echo -e "${YELLOW}Listando backups...${NC}"
        do_ssh "ls -lt ${BACKUP_DIR}/ | head -n 5"
        echo ""
        read -p "Digite o nome do backup para restaurar (ou Enter para cancelar): " backup_name
        
        if [ -n "$backup_name" ]; then
            echo -e "${RED}ATENÇÃO: Isso irá substituir os arquivos atuais!${NC}"
            read -p "Confirma a restauração? (yes/no): " confirm
            
            if [ "$confirm" = "yes" ]; then
                do_ssh << EOF
                    sudo cp -r ${BACKUP_DIR}/${backup_name}_backend ${DEPLOY_BACKEND_DEST}
                    sudo cp -r ${BACKUP_DIR}/${backup_name}_frontend ${DEPLOY_FRONTEND_DEST}
                    sudo chown -R www-data:www-data ${DEPLOY_BACKEND_DEST} ${DEPLOY_FRONTEND_DEST}
                    sudo systemctl restart apache2
                    echo "Backup restaurado!"
EOF
                echo -e "${GREEN}Backup restaurado com sucesso!${NC}"
            fi
        fi
        ;;
    
    13|fix-permissions)
        echo -e "${YELLOW}Corrigindo permissões no servidor...${NC}"
        do_ssh << 'EOF'
            set -e
            
            echo "Corrigindo permissões do backend..."
            cd /home/admin/teklegacy/backend
            
            # Criar diretórios necessários
            mkdir -p storage/logs
            mkdir -p storage/framework/cache
            mkdir -p storage/framework/cache/data
            mkdir -p storage/framework/sessions
            mkdir -p storage/framework/views
            mkdir -p storage/app/public
            mkdir -p bootstrap/cache
            
            # Ajustar propriedade e permissões
            echo "Ajustando propriedade para www-data..."
            sudo chown -R www-data:www-data storage
            sudo chown -R www-data:www-data bootstrap/cache
            
            echo "Ajustando permissões..."
            sudo chmod -R 775 storage
            sudo chmod -R 775 bootstrap/cache
            
            # Criar symlink se não existir
            if [ ! -L public/storage ]; then
                echo "Criando symlink do storage..."
                php artisan storage:link
            fi
            
            echo ""
            echo "Corrigindo permissões do frontend..."
            cd /home/admin/teklegacy/frontend
            
            sudo chown -R www-data:www-data .
            sudo chmod -R 755 .
            
            echo ""
            echo "✓ Permissões corrigidas!"
EOF
        echo -e "${GREEN}Permissões corrigidas com sucesso!${NC}"
        ;;
    
    menu)
        while true; do
            show_menu
            read choice
            case $choice in
                0) exit 0 ;;
                1|2|3|4|5|6|7|8|9|10|11|12|13)
                    $0 $choice
                    read -p "Pressione Enter para continuar..."
                    ;;
                *) echo -e "${RED}Opção inválida${NC}" ;;
            esac
        done
        ;;
    
    *)
        echo "Uso: $0 [opção]"
        echo ""
        echo "Opções:"
        echo "  1|ssh          - Conectar via SSH"
        echo "  2|error-log    - Ver logs de erro"
        echo "  3|access-log   - Ver logs de acesso"
        echo "  4|laravel-log  - Ver logs do Laravel"
        echo "  5|status       - Status dos serviços"
        echo "  6|restart      - Reiniciar Apache"
        echo "  7|clear-cache  - Limpar cache"
        echo "  8|migrate      - Executar migrations"
        echo "  9|disk         - Espaço em disco"
        echo "  10|processes   - Ver processos PHP"
        echo "  11|list-backups - Listar backups"
        echo "  12|restore     - Restaurar backup"
        echo "  13|fix-permissions - Corrigir permissões"
        echo "  menu           - Menu interativo (padrão)"
        ;;
esac
