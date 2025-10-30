# 🚀 TekManager - Início Rápido Local

## ⚡ Começar em 3 passos

### 1️⃣ Abra o terminal

```bash
cd /home/cesar/work/tekmanager
```

### 2️⃣ Execute o script

```bash
./run-local.sh
```

### 3️⃣ Acesse no navegador

```
http://localhost:8080
```

---

## 📌 Resumo

| Item | Valor |
|------|-------|
| **Frontend** | http://localhost:8080 |
| **Backend API** | http://localhost:8000/api/v2 |
| **Banco de Dados** | Remoto (54.89.226.28) ou Local |
| **Logs Backend** | /tmp/tekmanager-backend.log |
| **Logs Frontend** | /tmp/tekmanager-frontend.log |

---

## 🛑 Parar os servidores

```bash
./stop-local.sh
```

Ou pressione `Ctrl+C` no terminal onde está rodando.

---

## 📖 Documentação completa

Leia `LOCAL-DEV.md` para mais detalhes.

---

## 🆘 Problemas?

```bash
# Ver ajuda
./help.sh

# Limpar tudo e tentar novamente
./stop-local.sh
cd laravel-json-api && php artisan cache:clear
./run-local.sh
```

---

✨ **Pronto! Seu ambiente local está configurado!**
