# 🚀 TekManager

<div align="center">

![TekManager Logo](https://img.shields.io/badge/TekManager-Sistema%20de%20Gest%C3%A3o-blue?style=for-the-badge)
![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Vue.js](https://img.shields.io/badge/Vue.js-3.5-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![License](https://img.shields.io/badge/License-Propriet%C3%A1ria-red?style=for-the-badge)

**Sistema Integrado de Gestão Empresarial**

[Início Rápido](#-início-rápido) • [Funcionalidades](#-funcionalidades) • [Documentação](#-documentação) • [Deploy](#-deploy) • [Suporte](#-suporte)

</div>

---

## 📋 Sobre o Projeto

O **TekManager** é um sistema integrado de gestão empresarial desenvolvido pela **TekSea** para facilitar e otimizar a administração de operações comerciais. Com uma interface intuitiva baseada em **Vue.js** e uma API robusta em **Laravel**, o TekManager oferece controle completo sobre os processos da sua empresa.

### 🎯 Objetivo

Fornecer uma solução completa que não apenas automatize tarefas, mas também ofereça insights valiosos para apoiar a tomada de decisões estratégicas, permitindo que cada aspecto do negócio seja gerido com precisão e facilidade.

---

## ✨ Funcionalidades

### 🏢 Gestão de Clientes
- ✅ Cadastro completo de clientes
- ✅ Histórico de relacionamento comercial
- ✅ Busca e filtros avançados
- ✅ Banco de dados robusto e flexível

### 📦 Gestão de Produtos
- ✅ Catálogo de produtos
- ✅ Controle de especificações técnicas
- ✅ Organização por categorias
- ✅ Busca rápida por código ou descrição

### 🔍 Rastreabilidade de Produtos
- ✅ Rastreamento completo de cada produto
- ✅ Número de série único
- ✅ Histórico de movimentações
- ✅ Controle de garantia (dias, expiração, status)
- ✅ Informações de PV, OP, OF e Obra
- ✅ Gestão de arquivos por rastreabilidade (projeto, teste, manutenção, documentos)
- ✅ Filtros avançados por tipo de arquivo

### 👥 Gestão de Usuários
- ✅ Sistema de autenticação com Laravel Passport
- ✅ Controle de acesso baseado em roles e permissões
- ✅ Perfis de usuário personalizados
- ✅ Registro de atividades (logs)

### 📊 Relatórios e Dashboards
- ✅ Dashboard interativo
- ✅ Visualizações em tempo real
- ✅ Exportação de dados
- ✅ Relatórios customizáveis

---

## 🛠️ Tecnologias Utilizadas

### Backend
- **Laravel 11.x** - Framework PHP moderno
- **Laravel Passport** - Autenticação OAuth2
- **Laravel JSON:API** - API RESTful padronizada
- **MySQL** - Banco de dados relacional
- **L5 Swagger** - Documentação automática da API

### Frontend
- **Vue.js 3.5** - Framework JavaScript progressivo
- **Vue Router 4.x** - Roteamento SPA
- **Vuex 4.x** - Gerenciamento de estado
- **Axios** - Cliente HTTP
- **Soft UI Dashboard** - Template de interface moderna
- **Font Awesome** - Biblioteca de ícones
- **Chart.js** - Gráficos interativos
- **DataTables** - Tabelas avançadas

### Ferramentas de Desenvolvimento
- **Composer** - Gerenciador de dependências PHP
- **NPM** - Gerenciador de pacotes Node.js
- **Vite** - Build tool e dev server
- **Git** - Controle de versão

---

## 📁 Estrutura do Projeto

```
tekmanager/
├── laravel-json-api/          # Backend (API Laravel)
│   ├── app/
│   │   ├── Console/           # Comandos Artisan
│   │   ├── Http/
│   │   │   ├── Controllers/   # Controladores da API
│   │   │   └── Middleware/    # Middlewares
│   │   ├── JsonApi/           # Recursos JSON:API
│   │   ├── Models/            # Modelos Eloquent
│   │   ├── Policies/          # Políticas de autorização
│   │   └── Providers/         # Service Providers
│   ├── config/                # Arquivos de configuração
│   ├── database/
│   │   ├── migrations/        # Migrações do banco
│   │   └── seeders/           # Seeds
│   ├── routes/
│   │   ├── api.php            # Rotas da API
│   │   └── web.php            # Rotas web
│   ├── storage/               # Arquivos e logs
│   └── tests/                 # Testes automatizados
│
├── vue-soft-ui-dashboard-laravel/  # Frontend (Vue.js)
│   ├── src/
│   │   ├── assets/            # Recursos estáticos
│   │   ├── components/        # Componentes Vue
│   │   ├── examples/          # Exemplos de componentes
│   │   ├── middlewares/       # Middlewares de roteamento
│   │   ├── router/            # Configuração de rotas
│   │   ├── services/          # Serviços API
│   │   ├── store/             # Estado Vuex
│   │   └── views/             # Views/Páginas
│   ├── public/                # Arquivos públicos
│   └── package.json           # Dependências Node
│
├── doc/                       # Documentação completa
│   ├── QUICKSTART.md          # Guia de início rápido
│   ├── LOCAL-DEV.md           # Desenvolvimento local
│   ├── DEPLOY.md              # Guia de deploy completo
│   └── DEPLOY-QUICK.md        # Comandos rápidos de deploy
│
├── run-local.sh              # Script para rodar localmente
├── stop-local.sh             # Script para parar servidores
├── deploy.sh                 # Script de deploy automatizado
├── manage.sh                 # Script de gerenciamento remoto
├── fix-permissions.sh        # Correção de permissões
├── help.sh                   # Menu de ajuda
└── README.md                 # Este arquivo
```

---

## 🚀 Início Rápido

### Pré-requisitos

- **PHP 8.1+** (testado com 8.3.10)
- **Composer** 2.x
- **Node.js 16+** (testado com v16.20.2)
- **NPM** ou **Yarn**
- **MySQL/MariaDB** 8.0+
- **Git**

### Instalação Local em 3 Passos

#### 1️⃣ Clone o repositório
```bash
git clone https://github.com/TekSea/tekmanager.git
cd tekmanager
```

#### 2️⃣ Execute o script automatizado
```bash
./run-local.sh
```

O script irá:
- ✅ Verificar todos os pré-requisitos
- ✅ Instalar dependências do backend (Composer)
- ✅ Instalar dependências do frontend (NPM)
- ✅ Configurar variáveis de ambiente
- ✅ Iniciar servidor Laravel (porta 8000)
- ✅ Iniciar servidor Vue.js (porta 8080)

#### 3️⃣ Acesse no navegador
- **Frontend:** http://localhost:8080
- **Backend API:** http://localhost:8000/api/v2

### Para parar os servidores:
```bash
./stop-local.sh
```

---

## 🔧 Configuração Manual

### Backend (Laravel)

```bash
# Navegar para o diretório do backend
cd laravel-json-api

# Copiar arquivo de configuração
cp .env.local .env

# Instalar dependências
composer install

# Gerar chave da aplicação
php artisan key:generate

# Configurar banco de dados no .env
# DB_HOST=127.0.0.1
# DB_DATABASE=tekmanager
# DB_USERNAME=root
# DB_PASSWORD=sua_senha

# Executar migrações
php artisan migrate

# Limpar caches
php artisan config:clear
php artisan route:clear
php artisan cache:clear

# Iniciar servidor
php artisan serve
```

### Frontend (Vue.js)

```bash
# Navegar para o diretório do frontend
cd vue-soft-ui-dashboard-laravel

# Copiar arquivo de configuração
cp .env.local .env

# Instalar dependências
npm install

# Iniciar servidor de desenvolvimento
npm run serve

# Build para produção
npm run build
```

---

## 🌐 API REST

### Documentação da API

A API segue o padrão **JSON:API** e está documentada com **Swagger**.

- **URL Base:** `http://localhost:8000/api/v2`
- **Autenticação:** OAuth2 (Laravel Passport)

### Principais Endpoints

#### Autenticação
```http
POST   /api/v2/login              # Login
POST   /api/v2/logout             # Logout
POST   /api/v2/register           # Registro
POST   /api/v2/password-forgot    # Recuperar senha
POST   /api/v2/password-reset     # Resetar senha
```

#### Clientes
```http
GET    /api/v2/clientes           # Listar clientes
POST   /api/v2/clientes           # Criar cliente
GET    /api/v2/clientes/{id}      # Obter cliente
PUT    /api/v2/clientes/{id}      # Atualizar cliente
DELETE /api/v2/clientes/{id}      # Deletar cliente
GET    /api/v2/busca/cliente      # Buscar cliente
```

#### Produtos
```http
GET    /api/v2/produtos           # Listar produtos
POST   /api/v2/produtos           # Criar produto
GET    /api/v2/produtos/{id}      # Obter produto
PUT    /api/v2/produtos/{id}      # Atualizar produto
DELETE /api/v2/produtos/{id}      # Deletar produto
GET    /api/v2/busca/produto      # Buscar produto
```

#### Rastreabilidade
```http
GET    /api/v2/rastreabilidades           # Listar rastreabilidades
POST   /api/v2/rastreabilidades           # Criar rastreabilidade
GET    /api/v2/rastreabilidades/{id}      # Obter rastreabilidade
PUT    /api/v2/rastreabilidades/{id}      # Atualizar rastreabilidade
DELETE /api/v2/rastreabilidades/{id}      # Deletar rastreabilidade
GET    /api/v2/rastreabilidade_friendly   # Listagem amigável (view)
```

#### Usuários
```http
GET    /api/v2/user_manager       # Listar usuários
GET    /api/v2/me                 # Perfil do usuário logado
PATCH  /api/v2/me                 # Atualizar perfil
```

#### Arquivos
```http
GET    /api/v2/files              # Listar arquivos
POST   /api/v2/files              # Upload de arquivo
GET    /api/v2/files/{id}         # Obter arquivo
DELETE /api/v2/files/{id}         # Deletar arquivo
```

---

## 📖 Documentação

A documentação completa está disponível no diretório `/doc`:

- 📘 **[QUICKSTART.md](doc/QUICKSTART.md)** - Início rápido (3 passos)
- 📗 **[LOCAL-DEV.md](doc/LOCAL-DEV.md)** - Guia completo de desenvolvimento local
- 📕 **[DEPLOY.md](doc/DEPLOY.md)** - Processo completo de deploy
- 📙 **[DEPLOY-QUICK.md](doc/DEPLOY-QUICK.md)** - Comandos rápidos de deploy
- 📓 **[FILTROS-ARQUIVO-RASTREABILIDADE.md](doc/FILTROS-ARQUIVO-RASTREABILIDADE.md)** - Implementação de filtros de arquivos

### Scripts Auxiliares

```bash
./help.sh              # Menu de ajuda interativo
./manage.sh            # Gerenciamento remoto do servidor
./deploy.sh            # Deploy automatizado
./fix-permissions.sh   # Corrigir permissões
```

---

## 🚀 Deploy

### Deploy com SSH (Servidor VPS)

O TekManager possui um sistema de deploy automatizado via script:

```bash
# Deploy completo (backend + frontend)
./deploy.sh

# Deploy apenas do backend
./deploy.sh --backend-only

# Deploy apenas do frontend
./deploy.sh --frontend-only

# Deploy rápido (sem backup)
./deploy.sh --no-backup
```

**Servidor de Produção:**
- **Host:** 54.89.226.28
- **Porta:** 8000
- **Usuário:** admin
- **Diretórios:**
  - Backend: `/home/admin/teklegacy/backend`
  - Frontend: `/home/admin/teklegacy/frontend`
  - Backups: `/home/admin/backups`

**URLs de Produção:**
- **Aplicação:** http://54.89.226.28:8000
- **API:** http://54.89.226.28:8000/api/v2

📖 **Documentação:** [DEPLOY.md](doc/DEPLOY.md) | [DEPLOY-QUICK.md](doc/DEPLOY-QUICK.md)

---

### Deploy no HostGator (Hospedagem Compartilhada)

Para deploy em hospedagem compartilhada **SEM SSH** (HostGator, Locaweb, etc.):

```bash
# Gerar pacote ZIP pré-compilado
./deploy.sh --production

# Resultado: build/tekmanager_hostgator_YYYYMMDD_HHMMSS.zip
```

O pacote ZIP contém:
- ✅ Backend Laravel completo (com dependências do Composer)
- ✅ Frontend Vue já compilado dentro de `public/`
- ✅ Chaves do Passport geradas
- ✅ Caches otimizados do Laravel
- ✅ Manifesto com instruções de instalação

**Próximos passos:**
1. Acesse o cPanel da hospedagem
2. Configure PHP 8.1+ e extensões necessárias
3. Crie o banco de dados MySQL
4. Envie e extraia o ZIP via File Manager
5. Configure o arquivo `.env`
6. Ajuste permissões de `storage/` e `bootstrap/cache/`
7. **⚠️ IMPORTANTE - Limpar Caches:**
   - Delete o arquivo `bootstrap/cache/config.php`
   - Isso força o PHP a recarregar as variáveis do `.env`
   - Evita carregar paths desencontrados (erro comum em migração de servidores)

📖 **Guias Completos:**
- 🚀 **[DEPLOY-HOSTGATOR-QUICKSTART.md](doc/DEPLOY-HOSTGATOR-QUICKSTART.md)** - Início rápido (10 passos)
- 📘 **[DEPLOY-HOSTGATOR.md](doc/DEPLOY-HOSTGATOR.md)** - Documentação completa
- 🔧 **[HOSTGATOR-TROUBLESHOOTING.md](doc/HOSTGATOR-TROUBLESHOOTING.md)** - Resolução de problemas
- ⚠️ **[HOSTGATOR-FIX-CACHE-PATHS.md](doc/HOSTGATOR-FIX-CACHE-PATHS.md)** - Correção de erro 500 (paths no cache)

---

## 🗄️ Banco de Dados

### Estrutura Principal

#### Tabela: `rastreabilidades`
Armazena informações de rastreabilidade de produtos.

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | INT | ID único (número de série) |
| data_geracao | DATE | Data de geração |
| responsavel_criacao | VARCHAR | Responsável pela criação |
| responsavel_modificacao | VARCHAR | Responsável pela modificação |
| cliente_id | INT | FK para clientes |
| produto_id | INT | FK para produtos |
| pv | VARCHAR | PV associado |
| op | VARCHAR | Ordem de produção |
| of | VARCHAR | Ordem de fabricação |
| codigo_net | INT | Código NET |
| ref_sistema | VARCHAR | Referência do sistema |
| obra_alocada | VARCHAR | Obra alocada |
| n_fatura | VARCHAR | Número da fatura |
| data_enviado | DATE | Data de envio |
| garantia_dias | INT | Dias de garantia |
| expira_garantia | DATE | Data de expiração da garantia |
| status_garantia | VARCHAR | Status da garantia |
| condicao_garantia | TEXT | Condições da garantia |

#### Outras Tabelas

- `clientes` - Cadastro de clientes
- `produtos` - Catálogo de produtos
- `rastreabilidades_files` - Arquivos vinculados à rastreabilidade
- `rastreabilidades_logs` - Logs de alterações
- `rastreabilidades_drafts` - Rascunhos de rastreabilidade
- `users` - Usuários do sistema
- `roles` - Perfis de usuário
- `permissions` - Permissões

### Configuração do Banco

**Ambiente de Desenvolvimento (Local):**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tekmanager_local
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

**Ambiente de Produção:**
```env
DB_CONNECTION=mysql
DB_HOST=54.89.226.28
DB_PORT=3306
DB_DATABASE=TEKMANAGER
DB_USERNAME=root
DB_PASSWORD=***
```

---

## 🔐 Segurança

### Autenticação e Autorização

- **Sistema de autenticação:** Laravel Passport (OAuth2)
- **Tokens de acesso:** Personal Access Tokens
- **Controle de acesso:** Baseado em roles e policies
- **Middleware de autorização:** Verificação em cada endpoint

### Políticas de Segurança

```php
// Exemplo de policy para Rastreabilidade
$this->authorize('view', Rastreabilidade::class);
$this->authorize('create', Rastreabilidade::class);
```

### Proteção CORS

Configurado em `config/cors.php` para permitir apenas origens confiáveis.

---

## 🐛 Troubleshooting

### Problemas Comuns

#### Porta já em uso
```bash
# Verificar processo na porta 8000
lsof -i :8000

# Matar processo
kill -9 <PID>

# Ou usar o script
./stop-local.sh
```

#### Erro de permissão (Laravel)
```bash
cd laravel-json-api
chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

#### Dependências não instaladas
```bash
# Backend
cd laravel-json-api
composer install

# Frontend
cd vue-soft-ui-dashboard-laravel
npm install
```

#### Cache do Laravel
```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
php artisan view:clear
```

#### Erro de CORS
Verifique o arquivo `config/cors.php` e certifique-se de que o frontend está na lista de origens permitidas.

---

## 📊 Logs

### Backend (Laravel)
```bash
# Log principal do Laravel
tail -f laravel-json-api/storage/logs/laravel.log

# Log do servidor local
tail -f /tmp/tekmanager-backend.log
```

### Frontend (Vue.js)
```bash
# Log do servidor local
tail -f /tmp/tekmanager-frontend.log

# Console do navegador (F12)
```

### Produção (Apache)
```bash
ssh -i ~/.ssh/k2on_2025_a.pem admin@54.89.226.28
sudo tail -f /var/log/apache2/teklegacy-error.log
sudo tail -f /var/log/apache2/teklegacy-access.log
```

---

## 🧪 Testes

### Backend (PHPUnit)
```bash
cd laravel-json-api
php artisan test
```

### Frontend (Jest)
```bash
cd vue-soft-ui-dashboard-laravel
npm run test
```

---

## 📝 Changelog

Veja [CHANGELOG.md](CHANGELOG.md) para histórico de versões.

### Versões

- **v1.1.0** - Atualização para Laravel 11.x
- **v1.0.0** - Release inicial
  - Vue Soft UI Dashboard
  - Sistema de Login/Register
  - Gestão de Usuários
  - Gestão de Clientes
  - Gestão de Produtos
  - Rastreabilidade de Produtos

---

## 🤝 Contribuindo

Este é um projeto proprietário da **TekSea**. Para contribuições, entre em contato com a equipe de desenvolvimento.

---

## 📄 Licença

**Propriedade de TekSea ©**

Este software é proprietário e confidencial. Uso não autorizado é estritamente proibido.

---

## 👥 Equipe

**Desenvolvido por:**
- **César Daltoé Berci** - Desenvolvimento Full Stack
- **TekSea Team** - Gestão e Suporte

---

## 🆘 Suporte

### Contato

- **Website:** [https://teksea.net](https://teksea.net)
- **Email:** suporte@teksea.net
- **GitHub:** [TekSea/tekmanager](https://github.com/TekSea/tekmanager)

### Documentação Online

Acesse a documentação completa através do menu lateral da aplicação ou consulte os arquivos markdown no diretório `/doc`.

---

## 🎯 Roadmap

### Próximas Funcionalidades

- [ ] Módulo de Relatórios Avançados
- [ ] Dashboard analítico com BI
- [ ] Integração com ERPs externos
- [ ] App Mobile (React Native)
- [ ] Sistema de notificações em tempo real
- [ ] Módulo de Compras e Fornecedores
- [ ] Gestão Financeira
- [ ] Controle de Estoque Avançado
- [ ] API Gateway e Microserviços

---

## 🌟 Recursos Adicionais

### Ferramentas Integradas

- **L5 Swagger** - Documentação automática da API
- **Laravel Passport** - Autenticação OAuth2
- **Vue Router** - SPA Routing
- **Vuex** - State Management
- **Axios** - HTTP Client
- **DataTables** - Tabelas interativas
- **Chart.js** - Gráficos

### Bibliotecas de UI

- **Soft UI Dashboard** - Template profissional
- **Font Awesome** - Ícones
- **Element Plus** - Componentes Vue
- **Sweet Alert 2** - Alertas bonitos

---

<div align="center">

**Desenvolvido por TekSea**

![TekSea](https://img.shields.io/badge/TekSea-2025-blue?style=for-the-badge)

[⬆ Voltar ao topo](#-tekmanager)

</div>
