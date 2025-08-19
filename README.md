# 📋 Sistema de Gestão de Usuários e Produtos

Sistema full-stack desenvolvido com **Laravel** (backend) e **Vue.js** (frontend) para gerenciamento de usuários e produtos, com sistema de autenticação e relatórios avançados.

## 🚀 Funcionalidades

### 🔐 **Autenticação**
- Login com email e senha
- Proteção de rotas com Laravel Sanctum
- Middleware de autenticação no frontend

### 👥 **Gestão de Usuários**
- CRUD completo (Criar, Listar, Editar, Excluir)
- Validação de CPF e força de senha
- Filtros por nome e CPF
- Formatação automática de datas

### 📦 **Gestão de Produtos**
- CRUD completo de produtos
- Relacionamento 1:N com usuários
- Filtro por nome do produto
- Formatação automática de preços

### 📊 **Relatórios e Análises**
- Relatório SQL completo via API
- Consultas SQL otimizadas para análises
- Dashboard com estatísticas
- Queries para usuários com mais produtos, produtos mais caros, etc.

---

## 🛠️ Tecnologias Utilizadas

### **Backend (Laravel)**
- **PHP 8.2+**
- **Laravel 11**
- **PostgreSQL** (banco de dados)
- **Laravel Sanctum** (autenticação API)
- **Docker** (containerização)

### **Frontend (Vue.js)**
- **Vue.js 3** (Composition API)
- **Vuetify 3** (Material Design)
- **Vue Router** (roteamento)
- **Axios** (requisições HTTP)
- **SweetAlert2** (notificações)

---

## 📋 Pré-requisitos

- **Docker** e **Docker Compose**
- **Git**
- **Node.js 18+** e **npm/yarn**

---

## ⚡ Instalação e Execução

### **1. Clone o Repositório**
```bash
git clone <url-do-repositorio>
cd PRODUTOS
```

### **2. Configure o Backend (Laravel)**

#### **2.1. Suba os containers Docker:**
```bash
docker-compose up -d
```

#### **2.2. Acesse o container do backend:**
```bash
docker exec -it backend bash
```

#### **2.3. Instale as dependências do Composer:**
```bash
composer install
```

#### **2.4. Configure o arquivo .env:**
```bash
cp .env.example .env
php artisan key:generate
```

#### **2.5. Execute as migrações:**
```bash
php artisan migrate
```

#### **2.6. Popule o banco com dados de teste:**
```bash
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=ProductSeeder
```

### **3. Configure o Frontend (Vue.js)**

#### **3.1. Navegue para a pasta frontend:**
```bash
cd frontend
```

#### **3.2. Instale as dependências:**
```bash
npm install
```

#### **3.3. Execute o servidor de desenvolvimento:**
```bash
npm run dev
```

---

## 🌐 Acessando a Aplicação

### **URLs Principais:**
- **Frontend**: http://localhost:5173
- **Backend API**: http://localhost:8000/api
- **Relatório SQL**: http://localhost:8000/api/relatorio-sql

### **Credenciais de Teste:**
- **Email**: `joao.silva@email.com`
- **Senha**: `123456789`

---

## 📚 Estrutura do Projeto

```
PRODUTOS/
├── backend/                 
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── UserController.php
│   │   │   ├── ProductController.php
│   │   │   └── RelatorioController.php
│   │   ├── Models/
│   │   │   ├── User.php
│   │   │   └── Product.php
│   │   └── Services/Validation/
│   ├── database/
│   │   ├── migrations/
│   │   ├── seeders/
│   │   └── consultas.sql     
│   └── routes/api.php
├── frontend/             
│   ├── src/
│   │   ├── views/
│   │   │   ├── Home.vue
│   │   │   ├── Login.vue
│   │   │   ├── Users.vue
│   │   │   └── Products.vue
│   │   ├── components/
│   │   │   └── Navbar.vue
│   │   ├── router/
│   │   └── services/
│   └── package.json
├── docker-compose.yml      
└── README.md
```

---

## 📊 Funcionalidades Detalhadas

### **🔐 Sistema de Autenticação**
- Login protegido com validação
- Tokens JWT via Laravel Sanctum
- Logout seguro com limpeza de tokens
- Proteção automática de rotas

### **👥 Gestão de Usuários**
- **Validações**: CPF, email único, senha forte
- **Filtros**: Nome e CPF com busca em tempo real
- **CRUD completo**: Create, Read, Update, Delete
- **Formatação**: Datas em formato brasileiro (DD/MM/YYYY)

### **📦 Gestão de Produtos**
- **Relacionamento**: Cada produto pertence a um usuário
- **Validações**: Nome, preço, descrição
- **Filtros**: Busca por nome do produto
- **Formatação**: Preços em formato brasileiro (R$ X.XXX,XX)

### **📈 Dashboard e Relatórios**
- **Estatísticas**: Total de usuários e produtos
- **Relatório SQL**: Endpoint público `/relatorio-sql`
- **Queries avançadas**: Análises de usuários, produtos e preços
- **Dados em tempo real**: Atualizados automaticamente

---

## 🗃️ Banco de Dados

### **Tabelas Principais:**
- **users**: Usuários do sistema
- **produtos**: Produtos cadastrados
- **personal_access_tokens**: Tokens de autenticação

### **Relacionamentos:**
- **User hasMany Products** (1:N)
- **Product belongsTo User** (N:1)

---

## 🔍 Endpoints da API

### **Autenticação:**
- `POST /api/login` - Login do usuário
- `POST /api/logout` - Logout (protegido)
- `GET /api/me` - Dados do usuário logado (protegido)

### **Usuários (protegido):**
- `GET /api/users` - Listar usuários
- `POST /api/users` - Criar usuário
- `GET /api/users/{id}` - Buscar usuário
- `PUT /api/users/{id}` - Atualizar usuário
- `DELETE /api/users/{id}` - Excluir usuário

### **Produtos (protegido):**
- `GET /api/products` - Listar produtos
- `POST /api/products` - Criar produto
- `GET /api/products/{id}` - Buscar produto
- `PUT /api/products/{id}` - Atualizar produto
- `DELETE /api/products/{id}` - Excluir produto

### **Relatórios (público):**
- `GET /api/relatorio-sql` - Relatório completo em JSON

---

## 🧪 Testando as Queries SQL

### **Via Tinker (Laravel):**
```bash
# Acesse o container
docker exec -it backend php artisan tinker

# Execute as queries
DB::select("SELECT * FROM users");
```

### **Queries Disponíveis em `/database/consultas.sql`:**
1. **Query A**: Usuários com mais produtos
2. **Query B**: Produto mais caro por usuário
3. **Query C**: Produtos por faixa de preço

---

## 🐳 Comandos Docker Úteis

```bash
# Subir containers
docker-compose up -d

# Ver logs
docker-compose logs -f backend

# Parar containers
docker-compose down

# Rebuild containers
docker-compose up --build -d

# Acessar container do backend
docker exec -it backend bash

# Acessar PostgreSQL
docker exec -it postgres psql -U root -d produtos_db
```

---

## 🛠️ Comandos Laravel Úteis

```bash
# Gerar nova migration
php artisan make:migration create_table_name

# Executar migrações
php artisan migrate

# Executar seeders
php artisan db:seed

# Limpar cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Ver rotas
php artisan route:list
```

---

## 🎨 Comandos Frontend Úteis

```bash
# Instalar dependências
npm install

# Servidor de desenvolvimento
npm run dev

# Build para produção
npm run build

# Preview da build
npm run preview
```

---

## 🐛 Solução de Problemas

### **Container não sobe:**
```bash
docker-compose down
docker-compose up --build -d
```

### **Erro de conexão com banco:**
```bash
# Verifique se o PostgreSQL está rodando
docker ps
docker-compose logs postgres
```

### **Erro de CORS:**
- Verifique se o backend está rodando na porta 8000
- Confirme as configurações de CORS no Laravel

### **Erro de dependências:**
```bash
# Backend
docker exec -it backend composer install

# Frontend
cd frontend && npm install
```

---

## 👨‍💻 Desenvolvedor

Desenvolvido com ❤️ usando Laravel + Vue.js

---