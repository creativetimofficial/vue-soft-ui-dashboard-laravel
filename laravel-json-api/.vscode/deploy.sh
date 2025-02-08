#!/bin/bash

# Verifica se foi passado um argumento (ambiente: debug ou production)
if [ -z "$1" ]; then
    echo "Erro: Nenhum ambiente foi especificado."
    echo "Uso: ./deploy_task.sh [debug|production]"
    exit 1
fi

ENVIRONMENT=$1

CURRENT_FOLDER=$(pwd)

# Configuração do ambiente
if [ "$ENVIRONMENT" == "debug" ]; then
    ENV_FILE=".env_debug"
    SERVER="admin@44.208.230.13:~/laravel-json-api/"
    SSH_KEY="~/.ssh/k2on_2024_b.pem"
    EXCLUDES=(
        "--exclude .git/"
        "--exclude node_modules/"
        "--exclude storage/logs/"
        "--exclude .vscode/"
    )
elif [ "$ENVIRONMENT" == "production" ]; then
    echo "Erro: Deploy para production ainda não foi implementado."
    exit 1
else
    echo "Erro: Ambiente inválido. Use 'debug' ou 'production'."
    exit 1
fi

echo "Iniciando deploy para o ambiente: $ENVIRONMENT"

# Salva o .env original
cp .env .env_back

# Substitui pelo ambiente correto
cp "$ENV_FILE" .env

# Executa o rsync diretamente para o servidor
echo "Sincronizando arquivos com o servidor $ENVIRONMENT..."
echo rsync -avz "${EXCLUDES[@]}" -e "ssh -i $SSH_KEY" "${CURRENT_FOLDER}/" "$SERVER"

# Aguarda um pouco (se necessário)
sleep 2

# Restaura o .env original
cp .env_back .env

# Remove o backup
rm .env_back

echo "Deploy para $ENVIRONMENT finalizado!"
