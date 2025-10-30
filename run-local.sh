#!/bin/bash

# Script para rodar o TekManager localmente
# Autor: GitHub Copilot
# Data: 30/10/2025

echo "======================================"
echo "  TekManager - Ambiente de Desenvolvimento Local"
echo "======================================"
echo ""

# Cores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Diretórios
BACKEND_DIR="/home/cesar/work/tekmanager/laravel-json-api"
FRONTEND_DIR="/home/cesar/work/tekmanager/vue-soft-ui-dashboard-laravel"

# Função para verificar se um processo está rodando
check_port() {
    lsof -i :$1 > /dev/null 2>&1
    return $?
}

echo -e "${YELLOW}[1/5] Verificando pré-requisitos...${NC}"

# Verificar PHP
if ! command -v php &> /dev/null; then
    echo -e "${RED}❌ PHP não encontrado. Instale o PHP 8.1 ou superior.${NC}"
    exit 1
fi
echo -e "${GREEN}✓ PHP $(php -v | head -n1 | cut -d' ' -f2)${NC}"

# Verificar Composer
if ! command -v composer &> /dev/null; then
    echo -e "${RED}❌ Composer não encontrado. Instale o Composer.${NC}"
    exit 1
fi
echo -e "${GREEN}✓ Composer instalado${NC}"

# Verificar Node.js
if ! command -v node &> /dev/null; then
    echo -e "${RED}❌ Node.js não encontrado. Instale o Node.js 16 ou superior.${NC}"
    exit 1
fi
echo -e "${GREEN}✓ Node.js $(node -v)${NC}"

# Verificar NPM
if ! command -v npm &> /dev/null; then
    echo -e "${RED}❌ NPM não encontrado. Instale o NPM.${NC}"
    exit 1
fi
echo -e "${GREEN}✓ NPM $(npm -v)${NC}"

echo ""
echo -e "${YELLOW}[2/5] Configurando Backend Laravel...${NC}"

cd "$BACKEND_DIR"

# Copiar .env.local para .env se não existir
if [ ! -f .env ]; then
    echo "Copiando .env.local para .env..."
    cp .env.local .env
fi

# Verificar se composer install já foi executado
if [ ! -d "vendor" ]; then
    echo "Instalando dependências do Composer..."
    composer install --no-interaction
fi

# Limpar caches
echo "Limpando caches do Laravel..."
php artisan config:clear
php artisan route:clear
php artisan cache:clear

echo -e "${GREEN}✓ Backend configurado${NC}"

echo ""
echo -e "${YELLOW}[3/5] Configurando Frontend Vue.js...${NC}"

cd "$FRONTEND_DIR"

# Copiar .env.local para .env se não existir
if [ ! -f .env ]; then
    echo "Copiando .env.local para .env..."
    cp .env.local .env
fi

# Verificar se npm install já foi executado
if [ ! -d "node_modules" ]; then
    echo "Instalando dependências do NPM..."
    npm install
fi

echo -e "${GREEN}✓ Frontend configurado${NC}"

echo ""
echo -e "${YELLOW}[4/5] Verificando portas...${NC}"

# Verificar porta 8000 (Backend)
if check_port 8000; then
    echo -e "${YELLOW}⚠ Porta 8000 já está em uso. Tentando encerrar...${NC}"
    lsof -ti:8000 | xargs kill -9 2>/dev/null
    sleep 2
fi

# Verificar porta 8080 (Frontend)
if check_port 8080; then
    echo -e "${YELLOW}⚠ Porta 8080 já está em uso. Tentando encerrar...${NC}"
    lsof -ti:8080 | xargs kill -9 2>/dev/null
    sleep 2
fi

echo -e "${GREEN}✓ Portas 8000 e 8080 disponíveis${NC}"

echo ""
echo -e "${YELLOW}[5/5] Iniciando servidores...${NC}"

# Iniciar Laravel Backend
echo "Iniciando Laravel Backend (porta 8000)..."
cd "$BACKEND_DIR"
php artisan serve --host=0.0.0.0 --port=8000 > /tmp/tekmanager-backend.log 2>&1 &
BACKEND_PID=$!
echo "Backend PID: $BACKEND_PID"

# Aguardar o backend iniciar
sleep 3

# Verificar se o backend está rodando
if ! kill -0 $BACKEND_PID 2>/dev/null; then
    echo -e "${RED}❌ Erro ao iniciar o backend. Verifique o log em /tmp/tekmanager-backend.log${NC}"
    exit 1
fi

echo -e "${GREEN}✓ Backend rodando em http://localhost:8000${NC}"

# Iniciar Vue.js Frontend
echo "Iniciando Vue.js Frontend (porta 8080)..."
cd "$FRONTEND_DIR"
npm run serve > /tmp/tekmanager-frontend.log 2>&1 &
FRONTEND_PID=$!
echo "Frontend PID: $FRONTEND_PID"

# Aguardar o frontend compilar
echo "Aguardando compilação do frontend..."
sleep 10

# Verificar se o frontend está rodando
if ! kill -0 $FRONTEND_PID 2>/dev/null; then
    echo -e "${RED}❌ Erro ao iniciar o frontend. Verifique o log em /tmp/tekmanager-frontend.log${NC}"
    kill $BACKEND_PID 2>/dev/null
    exit 1
fi

echo -e "${GREEN}✓ Frontend rodando em http://localhost:8080${NC}"

echo ""
echo "======================================"
echo -e "${GREEN}  ✓ TekManager está rodando!${NC}"
echo "======================================"
echo ""
echo "📱 Acesse a aplicação:"
echo "   Frontend: http://localhost:8080"
echo "   Backend API: http://localhost:8000/api/v2"
echo ""
echo "📊 Logs:"
echo "   Backend: /tmp/tekmanager-backend.log"
echo "   Frontend: /tmp/tekmanager-frontend.log"
echo ""
echo "🔧 Comandos úteis:"
echo "   Ver log do backend:  tail -f /tmp/tekmanager-backend.log"
echo "   Ver log do frontend: tail -f /tmp/tekmanager-frontend.log"
echo ""
echo "🛑 Para parar os servidores:"
echo "   kill $BACKEND_PID $FRONTEND_PID"
echo "   ou pressione Ctrl+C neste terminal"
echo ""
echo "PIDs salvos em /tmp/tekmanager.pid"
echo "$BACKEND_PID $FRONTEND_PID" > /tmp/tekmanager.pid

# Aguardar Ctrl+C
echo "Pressione Ctrl+C para parar os servidores..."
trap "echo ''; echo 'Parando servidores...'; kill $BACKEND_PID $FRONTEND_PID 2>/dev/null; echo 'Servidores parados.'; rm /tmp/tekmanager.pid; exit 0" INT

# Manter o script rodando
while kill -0 $BACKEND_PID 2>/dev/null && kill -0 $FRONTEND_PID 2>/dev/null; do
    sleep 2
done

echo ""
echo -e "${RED}Um dos servidores parou inesperadamente.${NC}"
echo "Verifique os logs:"
echo "  Backend: /tmp/tekmanager-backend.log"
echo "  Frontend: /tmp/tekmanager-frontend.log"

# Limpar processos restantes
kill $BACKEND_PID $FRONTEND_PID 2>/dev/null
rm /tmp/tekmanager.pid 2>/dev/null
