#!/bin/bash

################################################################################
# Script para Corrigir Permissões - TekManager
# Execute este script se houver problemas de permissão no servidor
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

echo -e "${BLUE}=== Corrigindo Permissões no Servidor ===${NC}\n"

echo -e "${YELLOW}Conectando ao servidor...${NC}"

ssh -i "$DEPLOY_KEY" "${DEPLOY_USER}@${DEPLOY_HOST}" << 'EOF'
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
    
    # Garantir que o usuário admin também possa acessar
    sudo usermod -a -G www-data admin
    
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
    echo "✓ Permissões corrigidas com sucesso!"
    echo ""
    echo "Estrutura de permissões:"
    echo "------------------------"
    ls -la /home/admin/teklegacy/backend/storage | head -10
    echo ""
    echo "Grupos do usuário admin:"
    echo "------------------------"
    groups admin
EOF

echo -e "\n${GREEN}✓ Permissões corrigidas!${NC}"
echo -e "${YELLOW}Nota: Pode ser necessário fazer logout/login para que as mudanças de grupo tenham efeito${NC}\n"
