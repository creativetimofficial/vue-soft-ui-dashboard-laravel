#!/bin/bash

# Script para parar o TekManager local
# Autor: GitHub Copilot
# Data: 30/10/2025

echo "Parando servidores TekManager..."

# Verificar se existe arquivo PID
if [ -f /tmp/tekmanager.pid ]; then
    PIDS=$(cat /tmp/tekmanager.pid)
    for PID in $PIDS; do
        if kill -0 $PID 2>/dev/null; then
            echo "Parando processo $PID..."
            kill $PID
        fi
    done
    rm /tmp/tekmanager.pid
    echo "✓ Servidores parados (via arquivo PID)"
else
    # Tentar parar por porta
    echo "Procurando processos nas portas 8000 e 8080..."
    
    # Parar backend (porta 8000)
    PID_8000=$(lsof -ti:8000)
    if [ ! -z "$PID_8000" ]; then
        echo "Parando backend (PID: $PID_8000)..."
        kill $PID_8000 2>/dev/null
    fi
    
    # Parar frontend (porta 8080)
    PID_8080=$(lsof -ti:8080)
    if [ ! -z "$PID_8080" ]; then
        echo "Parando frontend (PID: $PID_8080)..."
        kill $PID_8080 2>/dev/null
    fi
    
    if [ -z "$PID_8000" ] && [ -z "$PID_8080" ]; then
        echo "Nenhum servidor TekManager encontrado rodando."
    else
        echo "✓ Servidores parados"
    fi
fi

# Limpar logs antigos (opcional)
# rm /tmp/tekmanager-*.log 2>/dev/null

echo "Concluído!"
