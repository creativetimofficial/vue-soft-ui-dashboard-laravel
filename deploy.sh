#!/bin/bash

################################################################################
# Script de Deploy Automatizado - TekManager
# Autor: Sistema TekSea
# Data: $(date +%Y-%m-%d)
# 
# Este script realiza o deploy automatizado do TekManager para o servidor remoto
# 
# Uso: ./deploy.sh [opcoes]
#   Opções:
#     --backend-only    Deploy apenas do backend (Laravel)
#     --frontend-only   Deploy apenas do frontend (Vue.js)
#     --no-build        Não executa build do frontend (usa dist existente)
#     --no-backup       Não cria backup antes do deploy
#     --skip-composer   Não executa composer install no servidor
#     --help            Exibe esta mensagem de ajuda
################################################################################

set -e  # Parar em caso de erro

# Cores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Diretório do script
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$SCRIPT_DIR"

# Arquivo de configuração
ENV_FILE=".env.deploy"

################################################################################
# Funções auxiliares
################################################################################

print_header() {
    echo -e "\n${BLUE}========================================${NC}"
    echo -e "${BLUE}$1${NC}"
    echo -e "${BLUE}========================================${NC}\n"
}

print_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

print_error() {
    echo -e "${RED}✗ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
}

print_info() {
    echo -e "${BLUE}ℹ $1${NC}"
}

show_help() {
    cat << EOF
Deploy TekManager - Sistema de Deploy Automatizado

Uso: $0 [opções]

Opções:
  --backend-only      Deploy apenas do backend (Laravel)
  --frontend-only     Deploy apenas do frontend (Vue.js)
  --no-build          Não executa build do frontend (usa dist existente)
  --no-backup         Não cria backup antes do deploy
  --skip-composer     Não executa composer install no servidor
  --skip-restart      Não reinicia o Apache
  --help              Exibe esta mensagem de ajuda

Exemplos:
  $0                          # Deploy completo (backend + frontend)
  $0 --frontend-only          # Deploy apenas do frontend
  $0 --backend-only --no-backup  # Deploy backend sem backup

Configuração:
  Edite o arquivo .env.deploy para configurar os parâmetros de deploy

EOF
    exit 0
}

################################################################################
# Verificações iniciais
################################################################################

# Verificar se arquivo de configuração existe
if [ ! -f "$ENV_FILE" ]; then
    print_error "Arquivo de configuração não encontrado: $ENV_FILE"
    print_info "Copie .env.deploy.example para .env.deploy e configure:"
    echo "  cp .env.deploy.example .env.deploy"
    echo "  nano .env.deploy"
    exit 1
fi

# Carregar configurações
print_info "Carregando configurações de $ENV_FILE..."
source "$ENV_FILE"

# Expandir til (~) no caminho da chave
DEPLOY_KEY="${DEPLOY_KEY/#\~/$HOME}"

################################################################################
# Processar argumentos
################################################################################

DEPLOY_BACKEND=true
DEPLOY_FRONTEND=true
BUILD_FRONTEND=true
CREATE_BACKUP="${ENABLE_BACKUP:-true}"
RUN_COMPOSER="${ENABLE_COMPOSER_INSTALL:-true}"
RESTART_APACHE="${ENABLE_APACHE_RESTART:-true}"

while [[ $# -gt 0 ]]; do
    case $1 in
        --backend-only)
            DEPLOY_FRONTEND=false
            shift
            ;;
        --frontend-only)
            DEPLOY_BACKEND=false
            shift
            ;;
        --no-build)
            BUILD_FRONTEND=false
            shift
            ;;
        --no-backup)
            CREATE_BACKUP=false
            shift
            ;;
        --skip-composer)
            RUN_COMPOSER=false
            shift
            ;;
        --skip-restart)
            RESTART_APACHE=false
            shift
            ;;
        --help|-h)
            show_help
            ;;
        *)
            print_error "Opção desconhecida: $1"
            echo "Use --help para ver as opções disponíveis"
            exit 1
            ;;
    esac
done

################################################################################
# Verificações de dependências
################################################################################

print_header "Verificando Dependências"

# Verificar se rsync está instalado
if ! command -v rsync &> /dev/null; then
    print_error "rsync não encontrado. Instale com: sudo apt-get install rsync"
    exit 1
fi
print_success "rsync encontrado"

# Verificar se a chave SSH existe
if [ ! -f "$DEPLOY_KEY" ]; then
    print_error "Chave SSH não encontrada: $DEPLOY_KEY"
    exit 1
fi
print_success "Chave SSH encontrada: $DEPLOY_KEY"

# Verificar permissões da chave
if [ "$(stat -c %a "$DEPLOY_KEY")" != "600" ]; then
    print_warning "Ajustando permissões da chave SSH..."
    chmod 600 "$DEPLOY_KEY"
fi
print_success "Permissões da chave SSH corretas"

# Verificar conectividade SSH
print_info "Testando conexão SSH com o servidor..."
if ssh -i "$DEPLOY_KEY" -o ConnectTimeout=10 -o StrictHostKeyChecking=no \
    "${DEPLOY_USER}@${DEPLOY_HOST}" "exit" 2>/dev/null; then
    print_success "Conexão SSH estabelecida"
else
    print_error "Não foi possível conectar ao servidor"
    exit 1
fi

################################################################################
# Build do Frontend
################################################################################

if [ "$DEPLOY_FRONTEND" = true ] && [ "$BUILD_FRONTEND" = true ]; then
    print_header "Build do Frontend (Vue.js)"
    
    cd "$LOCAL_FRONTEND_DIR"
    
    # Gerar arquivo .env.production com URLs do servidor de produção
    print_info "Gerando .env.production para produção..."
    
    # Determinar a URL da API baseada no host de deploy ou variável customizada
    if [ -n "$PRODUCTION_API_URL" ]; then
        API_BASE_URL="$PRODUCTION_API_URL"
    else
        API_BASE_URL="http://${DEPLOY_HOST}:8000/api/v2"
    fi
    
    if [ -n "$PRODUCTION_FRONTEND_URL" ]; then
        FRONTEND_BASE_URL="$PRODUCTION_FRONTEND_URL"
    else
        FRONTEND_BASE_URL="http://${DEPLOY_HOST}:8000"
    fi
    
    # Criar .env.production
    cat > .env.production << EOF
# Gerado automaticamente pelo deploy.sh em $(date)
VUE_APP_API_BASE_URL=${API_BASE_URL}
VUE_APP_BASE_URL=${FRONTEND_BASE_URL}
NODE_ENV=production
EOF
    
    print_success "Arquivo .env.production criado com:"
    print_info "  VUE_APP_API_BASE_URL=${API_BASE_URL}"
    print_info "  VUE_APP_BASE_URL=${FRONTEND_BASE_URL}"
    
    # Verificar se node_modules existe
    if [ ! -d "node_modules" ]; then
        print_info "Instalando dependências do frontend..."
        npm install
    fi
    
    print_info "Executando build do frontend com configurações de produção..."
    npm run build
    
    if [ ! -d "$FRONTEND_BUILD_DIR" ]; then
        print_error "Diretório de build não encontrado: $FRONTEND_BUILD_DIR"
        exit 1
    fi
    
    print_success "Build do frontend concluído"
    cd "$SCRIPT_DIR"
fi

################################################################################
# Criar Backup
################################################################################

if [ "$CREATE_BACKUP" = true ]; then
    print_header "Criando Backup no Servidor"
    
    BACKUP_TIMESTAMP=$(date +%Y%m%d_%H%M%S)
    BACKUP_PATH="${BACKUP_DIR}/tekmanager_${BACKUP_TIMESTAMP}"
    
    ssh -i "$DEPLOY_KEY" "${DEPLOY_USER}@${DEPLOY_HOST}" << EOF
        set -e
        mkdir -p "$BACKUP_DIR"
        
        if [ -d "$DEPLOY_BACKEND_DEST" ]; then
            echo "Backup do backend..."
            cp -r "$DEPLOY_BACKEND_DEST" "${BACKUP_PATH}_backend"
        fi
        
        if [ -d "$DEPLOY_FRONTEND_DEST" ]; then
            echo "Backup do frontend..."
            cp -r "$DEPLOY_FRONTEND_DEST" "${BACKUP_PATH}_frontend"
        fi
        
        echo "Mantendo apenas os 5 backups mais recentes..."
        cd "$BACKUP_DIR"
        ls -t | tail -n +11 | xargs -r rm -rf
EOF
    
    print_success "Backup criado: ${BACKUP_PATH}"
fi

################################################################################
# Deploy do Backend
################################################################################

if [ "$DEPLOY_BACKEND" = true ]; then
    print_header "Deploy do Backend (Laravel)"
    
    # Preparar lista de exclusões
    EXCLUDE_FILE=$(mktemp)
    cat > "$EXCLUDE_FILE" << 'EOF'
.git
.gitignore
node_modules
.env.example
.editorconfig
.styleci.yml
storage/logs/*
storage/framework/cache/*
storage/framework/sessions/*
storage/framework/views/*
storage/app/public/rastreabilidades
bootstrap/cache/*
vendor
.phpunit.result.cache
EOF
    
    # Ajustar permissões antes do sync
    print_info "Preparando servidor para deploy..."
    ssh -i "$DEPLOY_KEY" "${DEPLOY_USER}@${DEPLOY_HOST}" << 'EOFPERM'
        # Ajustar permissões dos arquivos de rastreabilidade
        if [ -d "/home/admin/teklegacy/backend/storage/app/public/rastreabilidades" ]; then
            sudo chown -R admin:admin /home/admin/teklegacy/backend/storage/app/public/rastreabilidades 2>/dev/null || true
        fi
EOFPERM
    
    # Ajustar permissões para o deploy
    ssh -i "$DEPLOY_KEY" "${DEPLOY_USER}@${DEPLOY_HOST}" << EOF
        sudo chown -R $DEPLOY_USER "$DEPLOY_BACKEND_DEST"
EOF
    
    print_info "Sincronizando arquivos do backend..."
    rsync -avz --delete --no-owner --no-group \
        --exclude-from="$EXCLUDE_FILE" \
        -e "ssh -i $DEPLOY_KEY -o StrictHostKeyChecking=no" \
        "$LOCAL_BACKEND_DIR/" \
        "${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_BACKEND_DEST}/" || {
            print_warning "Rsync terminou com avisos (esperado para arquivos de storage)"
        }
    
    rm "$EXCLUDE_FILE"
    print_success "Arquivos do backend sincronizados"
    
    # Executar comandos no servidor
    print_info "Executando comandos pós-deploy no backend..."
    ssh -i "$DEPLOY_KEY" "${DEPLOY_USER}@${DEPLOY_HOST}" << EOF
        set -e
        cd "$DEPLOY_BACKEND_DEST"
        
        # Composer install
        if [ "$RUN_COMPOSER" = true ]; then
            echo "Executando composer install..."
            composer install --no-dev --optimize-autoloader --no-interaction
        fi
        
        # Configurar variáveis de ambiente do Laravel
        echo "Configurando variáveis de ambiente do backend..."
        
        # Atualizar SESSION_DOMAIN e SANCTUM_STATEFUL_DOMAINS no .env
        if [ -f .env ]; then
            # Remover linhas antigas se existirem
            sed -i '/^SESSION_DOMAIN=/d' .env
            sed -i '/^SANCTUM_STATEFUL_DOMAINS=/d' .env
            
            # Adicionar novas configurações
            echo "" >> .env
            echo "# Configurações de Sessão e CORS" >> .env
            echo "SESSION_DOMAIN=$DEPLOY_HOST" >> .env
            echo "SANCTUM_STATEFUL_DOMAINS=$DEPLOY_HOST,$DEPLOY_HOST:8000,localhost,localhost:8000,127.0.0.1:8000" >> .env
            
            echo "Variáveis de ambiente configuradas:"
            echo "  SESSION_DOMAIN=$DEPLOY_HOST"
            echo "  SANCTUM_STATEFUL_DOMAINS=$DEPLOY_HOST,$DEPLOY_HOST:8000,localhost,localhost:8000"
        else
            echo "AVISO: Arquivo .env não encontrado no backend!"
        fi
        
        # Ajustar permissões
        echo "Ajustando permissões..."
        
        # Criar diretórios se não existirem
        mkdir -p storage/logs
        mkdir -p storage/framework/cache
        mkdir -p storage/framework/sessions
        mkdir -p storage/framework/views
        mkdir -p bootstrap/cache
        
        # Ajustar propriedade para www-data
        sudo chown -R www-data:www-data storage bootstrap/cache
        sudo chmod -R 775 storage bootstrap/cache
        
        # Garantir que o symlink do storage existe
        if [ ! -L public/storage ]; then
            echo "Criando symlink do storage..."
            php artisan storage:link 2>/dev/null || true
        fi
        
        # Cache
        if [ "${ENABLE_CACHE_CLEAR:-true}" = true ]; then
            echo "Limpando cache..."
            php artisan config:clear
            php artisan cache:clear
            php artisan route:clear
            php artisan view:clear
            
            echo "Otimizando..."
            php artisan config:cache
            php artisan route:cache
            php artisan view:cache
        fi
        
        echo "Backend deploy concluído!"
EOF
    
    print_success "Deploy do backend concluído"
fi

################################################################################
# Deploy do Frontend
################################################################################

if [ "$DEPLOY_FRONTEND" = true ]; then
    print_header "Deploy do Frontend (Vue.js)"
    
    print_info "Sincronizando arquivos do frontend para backend/public..."
    rsync -avz --delete --no-owner --no-group \
        --exclude='index.php' \
        --exclude='robots.txt' \
        --exclude='.htaccess' \
        --exclude='storage' \
        -e "ssh -i $DEPLOY_KEY -o StrictHostKeyChecking=no" \
        "$LOCAL_FRONTEND_DIR/$FRONTEND_BUILD_DIR/" \
        "${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_BACKEND_DEST}/public/" || {
            print_warning "Rsync terminou com avisos"
        }
    
    print_success "Arquivos do frontend sincronizados"
    
    # Ajustar permissões do frontend
    ssh -i "$DEPLOY_KEY" "${DEPLOY_USER}@${DEPLOY_HOST}" << EOF
        echo "Ajustando permissões dos arquivos do frontend..."
        sudo chown -R www-data:www-data "$DEPLOY_BACKEND_DEST/public"
        sudo chmod -R 755 "$DEPLOY_BACKEND_DEST/public"
EOF
    
    print_success "Deploy do frontend concluído"
fi

################################################################################
# Reiniciar Apache
################################################################################

if [ "$RESTART_APACHE" = true ]; then
    print_header "Reiniciando Apache"
    
    ssh -i "$DEPLOY_KEY" "${DEPLOY_USER}@${DEPLOY_HOST}" << 'EOF'
        if sudo systemctl is-active --quiet apache2; then
            echo "Reiniciando Apache..."
            sudo systemctl restart apache2
            echo "Apache reiniciado com sucesso!"
        else
            echo "Apache não está rodando. Iniciando..."
            sudo systemctl start apache2
        fi
EOF
    
    print_success "Apache reiniciado"
fi

################################################################################
# Verificação Final
################################################################################

print_header "Verificação Final"

ssh -i "$DEPLOY_KEY" "${DEPLOY_USER}@${DEPLOY_HOST}" << EOF
    echo "Status dos serviços:"
    echo "-------------------"
    
    if sudo systemctl is-active --quiet apache2; then
        echo "✓ Apache: Rodando"
    else
        echo "✗ Apache: Parado"
    fi
    
    echo ""
    echo "Últimas linhas do log de erro do Apache:"
    echo "-----------------------------------------"
    sudo tail -n 5 /var/log/apache2/teklegacy-error.log 2>/dev/null || echo "Nenhum erro recente"
EOF

################################################################################
# Finalização
################################################################################

print_header "Deploy Concluído!"

print_success "Deploy realizado com sucesso!"
print_info "Servidor: ${DEPLOY_HOST}"
print_info "URL: http://${DEPLOY_HOST}:8000"

if [ "$DEPLOY_BACKEND" = true ]; then
    print_success "Backend deployado em: ${DEPLOY_BACKEND_DEST}"
fi

if [ "$DEPLOY_FRONTEND" = true ]; then
    print_success "Frontend deployado em: ${DEPLOY_FRONTEND_DEST}"
fi

echo ""
print_warning "Lembre-se de verificar o arquivo .env no servidor se necessário!"
echo ""

exit 0
