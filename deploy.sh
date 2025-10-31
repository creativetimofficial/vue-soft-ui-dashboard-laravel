#!/bin/bash

################################################################################
# Script de Deploy Automatizado - TekManager (com pacote HostGator)
# Mantém o fluxo antigo (SSH/rsync) e adiciona:
#   --production  -> compila e gera build/tekmanager_hostgator_*.zip
#
# Uso:
#   ./deploy.sh                       # fluxo antigo (SSH), completo
#   ./deploy.sh --frontend-only       # fluxo antigo (SSH), só front
#   ./deploy.sh --backend-only        # fluxo antigo (SSH), só back
#   ./deploy.sh --production          # NOVO: gera pacote .zip para HostGator
#   ./deploy.sh --production --no-build  # gera zip sem rebuild do front
################################################################################

set -e

# Cores
RED='\033[0;31m'; GREEN='\033[0;32m'; YELLOW='\033[1;33m'; BLUE='\033[0;34m'; NC='\033[0m'

print_header(){ echo -e "\n${BLUE}========================================${NC}\n${BLUE}$1${NC}\n${BLUE}========================================${NC}\n"; }
print_success(){ echo -e "${GREEN}✓ $1${NC}"; }
print_error(){ echo -e "${RED}✗ $1${NC}"; }
print_warning(){ echo -e "${YELLOW}⚠ $1${NC}"; }
print_info(){ echo -e "${BLUE}ℹ $1${NC}"; }

show_help(){
  cat << EOF
Deploy TekManager - Sistema de Deploy Automatizado

Uso: $0 [opções]

Opções (fluxo antigo - SSH):
  --backend-only      Deploy apenas do backend (Laravel)
  --frontend-only     Deploy apenas do frontend (Vue.js)
  --no-build          Não executa build do frontend (usa dist existente)
  --no-backup         Não cria backup antes do deploy
  --skip-composer     Não executa composer install no servidor
  --skip-restart      Não reinicia o Apache

Opções (NOVO):
  --production        Gera pacote .zip para HostGator (sem SSH)
                      - compila front (a menos que --no-build)
                      - faz composer install (local) no backend
                      - copia build do Vue para public/
                      - zipa tudo em build/tekmanager_hostgator_*.zip

Comportamento:
  Sem flags -> fluxo antigo (SSH), deploy completo.
  Com --production -> NENHUM acesso ao servidor é feito.

EOF
  exit 0
}

# Diretório do script
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$SCRIPT_DIR"

# Arquivo de configuração (mesmo do seu fluxo atual)
ENV_FILE=".env.deploy"

# Verificar .env.deploy
if [ ! -f "$ENV_FILE" ]; then
  print_error "Arquivo de configuração não encontrado: $ENV_FILE"
  print_info "Copie .env.deploy.example para .env.deploy e configure."
  exit 1
fi

print_info "Carregando configurações de $ENV_FILE..."
# shellcheck disable=SC1090
source "$ENV_FILE"

# Expandir til na chave
DEPLOY_KEY="${DEPLOY_KEY/#\~/$HOME}"

################################################################################
# Flags/argumentos
################################################################################
DEPLOY_BACKEND=true
DEPLOY_FRONTEND=true
BUILD_FRONTEND=true
CREATE_BACKUP="${ENABLE_BACKUP:-true}"
RUN_COMPOSER="${ENABLE_COMPOSER_INSTALL:-true}"
RESTART_APACHE="${ENABLE_APACHE_RESTART:-true}"
PRODUCTION_PACKAGE=false

# Opcional: publica Vue dentro de public/dist em vez de raiz (public/)
PUBLISH_VUE_IN_DIST="${PUBLISH_VUE_IN_DIST:-false}"

while [[ $# -gt 0 ]]; do
  case $1 in
    --backend-only)   DEPLOY_FRONTEND=false; shift ;;
    --frontend-only)  DEPLOY_BACKEND=false; shift ;;
    --no-build)       BUILD_FRONTEND=false; shift ;;
    --no-backup)      CREATE_BACKUP=false; shift ;;
    --skip-composer)  RUN_COMPOSER=false; shift ;;
    --skip-restart)   RESTART_APACHE=false; shift ;;
    --production)     PRODUCTION_PACKAGE=true; shift ;;
    --help|-h)        show_help ;;
    *) print_error "Opção desconhecida: $1"; exit 1 ;;
  esac
done

################################################################################
# Funções auxiliares
################################################################################

ensure_cmd(){
  if ! command -v "$1" &>/dev/null; then
    print_error "Dependência não encontrada: $1"
    exit 1
  fi
  print_success "$1 encontrado"
}

composer_install_local(){
  print_info "Instalando dependências do backend localmente (composer install --no-dev --optimize-autoloader)..."
  pushd "$LOCAL_BACKEND_DIR" >/dev/null
  composer install --no-dev --optimize-autoloader --no-interaction
  popd >/dev/null
  print_success "Composer local concluído"
}

laravel_caches_local(){
  print_info "Otimizando caches do Laravel localmente..."
  pushd "$LOCAL_BACKEND_DIR" >/dev/null
  php artisan config:clear || true
  php artisan cache:clear || true
  php artisan route:clear || true
  php artisan view:clear || true

  php artisan key:generate --force || true
  php artisan config:cache || true
  php artisan route:cache || true
  php artisan view:cache || true
  popd >/dev/null
  print_success "Caches Laravel prontos"
}

passport_keys_local(){
  pushd "$LOCAL_BACKEND_DIR" >/dev/null
  if [ ! -f "storage/oauth-public.key" ] || [ ! -f "storage/oauth-private.key" ]; then
    print_info "Gerando chaves do Passport localmente..."
    php artisan passport:keys || php artisan passport:install || true
    print_success "Chaves do Passport preparadas"
  else
    print_info "Chaves do Passport já existem"
  fi
  popd >/dev/null
}

build_frontend_local(){
  print_header "Build do Frontend (Vue.js)"
  pushd "$LOCAL_FRONTEND_DIR" >/dev/null

  # Se você usa Vite/VUE_APP_* ajuste aqui. Mantive variáveis compatíveis com seu script atual.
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

  echo "# Gerado por deploy.sh em $(date)" > .env.production
  echo "VUE_APP_API_BASE_URL=${API_BASE_URL}" >> .env.production
  echo "VUE_APP_BASE_URL=${FRONTEND_BASE_URL}" >> .env.production
  echo "NODE_ENV=production" >> .env.production

  print_info "VUE_APP_API_BASE_URL=${API_BASE_URL}"
  print_info "VUE_APP_BASE_URL=${FRONTEND_BASE_URL}"

  if [ ! -d "node_modules" ]; then
    print_info "Instalando dependências do frontend..."
    npm install
  fi

  print_info "Executando build do frontend..."
  npm run build

  if [ ! -d "$FRONTEND_BUILD_DIR" ]; then
    print_error "Diretório de build não encontrado: $FRONTEND_BUILD_DIR"
    exit 1
  fi

  popd >/dev/null
  print_success "Build do frontend concluído"
}

copy_front_to_public_local(){
  print_header "Publicando build do Vue dentro do backend/public"
  local DEST="$LOCAL_BACKEND_DIR/public"
  if [ "$PUBLISH_VUE_IN_DIST" = true ]; then
    DEST="$DEST/dist"
    mkdir -p "$DEST"
  fi

  # Sincroniza build -> public(/dist)
  rsync -av --delete \
    --exclude='index.php' \
    --exclude='.htaccess' \
    "$LOCAL_FRONTEND_DIR/$FRONTEND_BUILD_DIR/" \
    "$DEST/"

  print_success "Frontend copiado para ${DEST}"
}

create_manifest_file(){
  local MANIFEST_PATH="$1"
  local ZIP_BASENAME="$2"
  cat > "$MANIFEST_PATH" << EOF
TekManager - Pacote de Produção (HostGator)
Arquivo: ${ZIP_BASENAME}

PASSOS PARA PUBLICAR NO HOSTGATOR (cPanel):
1) cPanel > PHP Selector: selecione PHP 8.2+ para o domínio/subdomínio.
2) cPanel > File Manager: envie o ZIP para a pasta desejada (ex.: /public_html/.. ou /home/usuario/tekmanager).
3) Extraia o ZIP.
   - DocumentRoot do site deve apontar para a pasta "public/" deste pacote.
   - Se seu domínio principal já aponta para public_html, você pode extrair o conteúdo diretamente lá.
4) .env:
   - Edite o arquivo .env (se necessário) com credenciais do banco e APP_URL.
   - Se não houver .env no servidor, renomeie .env.example para .env e ajuste.
5) Storage/Permissões:
   - Garanta que storage/ e bootstrap/cache/ estejam com permissão de escrita (p.ex. 755) via File Manager.
   - Em hospedagem compartilhada sem symlink, publique o que precisar dentro de public/.
6) Passport:
   - As chaves estão incluídas em storage/ (oauth-public.key / oauth-private.key).
7) Frontend:
   - O build do Vue já está em public/ (ou public/dist, conforme o pacote).
8) Teste:
   - Acesse /api/v2 para ver a API e navegue na SPA.
   - Se rotas da SPA derem 404, confira o .htaccess em public/ (fallback para index.html).

Este pacote foi gerado por ./deploy.sh --production
EOF
}

zip_production_package(){
  print_header "Gerando pacote de produção (.zip) para HostGator"

  ensure_cmd rsync
  ensure_cmd zip
  ensure_cmd composer
  ensure_cmd php
  ensure_cmd npm

  # 1) (opcional) build do frontend
  if [ "$BUILD_FRONTEND" = true ]; then
    build_frontend_local
  else
    print_warning "Build do frontend foi pulado (--no-build)."
  fi

  # 2) composer install + caches + passport keys (locais)
  composer_install_local
  laravel_caches_local
  passport_keys_local

  # 3) copiar o build do front pra public/
  copy_front_to_public_local

  # 4) montar staging
  TIMESTAMP="$(date +%Y%m%d_%H%M%S)"
  BUILD_DIR="$SCRIPT_DIR/build"
  STAGING="$BUILD_DIR/staging_${TIMESTAMP}"
  ZIP_FILE="$BUILD_DIR/tekmanager_hostgator_${TIMESTAMP}.zip"

  mkdir -p "$BUILD_DIR" "$STAGING"

  # Exclusões para o pacote
  EXCLUDE_FILE=$(mktemp)
  cat > "$EXCLUDE_FILE" << 'EOF'
.git
.gitignore
.github
node_modules
**/node_modules
tests
phpunit.xml
phpunit.xml.dist
.phpunit.result.cache
.vscode
.idea
.editorconfig
.styleci.yml
.DS_Store
*.log
storage/logs/*.log
bootstrap/cache/*.php
.env.testing
.env.example
# Se você NÃO quiser enviar .env, descomente a próxima linha:
#.env
EOF

  # 5) rsync APENAS do backend (laravel-json-api/) para o STAGING
  print_info "Copiando APENAS o backend (com frontend compilado em public/) para staging..."
  rsync -a --delete --exclude-from="$EXCLUDE_FILE" "$LOCAL_BACKEND_DIR/" "$STAGING/"

  # Limpar logs antigos do storage
  print_info "Limpando logs antigos do storage..."
  rm -f "$STAGING/storage/logs/"*.log 2>/dev/null || true
  
  # Criar estrutura de diretórios necessária
  mkdir -p "$STAGING/storage/"{app,framework/{cache,sessions,views},logs}
  mkdir -p "$STAGING/bootstrap/cache"

  # 6) Manifesto
  MANIFEST_PATH="$STAGING/MANIFEST.txt"
  create_manifest_file "$MANIFEST_PATH" "$(basename "$ZIP_FILE")"
  print_success "MANIFEST.txt adicionado"

  # 7) zip
  print_info "Compactando pacote em: $ZIP_FILE"
  pushd "$STAGING" >/dev/null
  zip -qr "$ZIP_FILE" .
  popd >/dev/null

  print_success "Pacote gerado: $ZIP_FILE"
  print_info "Envie este ZIP pelo cPanel > File Manager e extraia no destino."
  print_header "Produção (ZIP) concluída!"
}

################################################################################
# Fluxo principal
################################################################################

if [ "$PRODUCTION_PACKAGE" = true ]; then
  zip_production_package
  exit 0
fi

################################################################################
# A partir daqui, fluxo ANTIGO (SSH/rsync) — preservado
################################################################################

print_header "Verificando Dependências (fluxo SSH)"

ensure_cmd rsync

# Chave SSH
if [ ! -f "$DEPLOY_KEY" ]; then
  print_error "Chave SSH não encontrada: $DEPLOY_KEY"
  exit 1
fi
print_success "Chave SSH encontrada: $DEPLOY_KEY"

# Permissão da chave
if [ "$(stat -c %a "$DEPLOY_KEY")" != "600" ]; then
  print_warning "Ajustando permissões da chave SSH (600)..."
  chmod 600 "$DEPLOY_KEY"
fi
print_success "Permissões da chave SSH corretas"

# Teste SSH
print_info "Testando conexão SSH..."
if ssh -i "$DEPLOY_KEY" -o ConnectTimeout=10 -o StrictHostKeyChecking=no \
  "${DEPLOY_USER}@${DEPLOY_HOST}" "exit" 2>/dev/null; then
  print_success "Conexão SSH ok"
else
  print_error "Não foi possível conectar ao servidor"
  exit 1
fi

################################################################################
# Build do Frontend (fluxo SSH)
################################################################################
if [ "$DEPLOY_FRONTEND" = true ] && [ "$BUILD_FRONTEND" = true ]; then
  print_header "Build do Frontend (Vue.js) [SSH flow]"
  # Reaproveita a função local para manter comportamento idêntico
  build_frontend_local
  print_success "Build do frontend concluído"
fi

################################################################################
# Backup no servidor (fluxo SSH)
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
# Deploy do Backend (fluxo SSH)
################################################################################
if [ "$DEPLOY_BACKEND" = true ]; then
  print_header "Deploy do Backend (Laravel)"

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

  print_info "Preparando servidor para deploy..."
  ssh -i "$DEPLOY_KEY" "${DEPLOY_USER}@${DEPLOY_HOST}" << 'EOFPERM'
if [ -d "/home/admin/teklegacy/backend/storage/app/public/rastreabilidades" ]; then
  sudo chown -R admin:admin /home/admin/teklegacy/backend/storage/app/public/rastreabilidades 2>/dev/null || true
fi
EOFPERM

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

  print_info "Executando comandos pós-deploy no backend..."
  ssh -i "$DEPLOY_KEY" "${DEPLOY_USER}@${DEPLOY_HOST}" << 'EOF'
set -e
cd "$DEPLOY_BACKEND_DEST"

if [ "$RUN_COMPOSER" = true ]; then
  echo "Executando composer install..."
  composer install --no-dev --optimize-autoloader --no-interaction
fi

echo "Configurando variáveis de ambiente do backend..."
if [ -f .env ]; then
  sed -i '/^SESSION_DOMAIN=/d' .env
  sed -i '/^SANCTUM_STATEFUL_DOMAINS=/d' .env
  {
    echo ""
    echo "# Configurações de Sessão e CORS"
    echo "SESSION_DOMAIN=$DEPLOY_HOST"
    echo "SANCTUM_STATEFUL_DOMAINS=$DEPLOY_HOST,$DEPLOY_HOST:8000,localhost,localhost:8000,127.0.0.1:8000"
  } >> .env
else
  echo "AVISO: Arquivo .env não encontrado no backend!"
fi

echo "Ajustando permissões..."
mkdir -p storage/logs storage/framework/{cache,sessions,views} bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

if [ ! -L public/storage ]; then
  echo "Criando symlink do storage..."
  php artisan storage:link 2>/dev/null || true
fi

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
# Deploy do Frontend (fluxo SSH)
################################################################################
if [ "$DEPLOY_FRONTEND" = true ]; then
  print_header "Deploy do Frontend (Vue.js)"
  print_info "Sincronizando arquivos do frontend para backend/public..."
  rsync -avz --delete --no-owner --no-group \
    --exclude='index.php' --exclude='robots.txt' --exclude='.htaccess' --exclude='storage' \
    -e "ssh -i $DEPLOY_KEY -o StrictHostKeyChecking=no" \
    "$LOCAL_FRONTEND_DIR/$FRONTEND_BUILD_DIR/" \
    "${DEPLOY_USER}@${DEPLOY_HOST}:${DEPLOY_BACKEND_DEST}/public/" || {
      print_warning "Rsync terminou com avisos"
    }

  ssh -i "$DEPLOY_KEY" "${DEPLOY_USER}@${DEPLOY_HOST}" << 'EOF'
echo "Ajustando permissões dos arquivos do frontend..."
sudo chown -R www-data:www-data "$DEPLOY_BACKEND_DEST/public"
sudo chmod -R 755 "$DEPLOY_BACKEND_DEST/public"
EOF

  print_success "Deploy do frontend concluído"
fi

################################################################################
# Reiniciar Apache (fluxo SSH)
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
# Verificação Final (fluxo SSH)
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

print_header "Deploy Concluído!"
print_success "Deploy realizado com sucesso!"
print_info "Servidor: ${DEPLOY_HOST}"
print_info "URL: http://${DEPLOY_HOST}:8000"
if [ "$DEPLOY_BACKEND" = true ]; then print_success "Backend deployado em: ${DEPLOY_BACKEND_DEST}"; fi
if [ "$DEPLOY_FRONTEND" = true ]; then print_success "Frontend deployado em: ${DEPLOY_FRONTEND_DEST}"; fi
echo ""
print_warning "Lembre-se de verificar o arquivo .env no servidor se necessário!"
echo ""
