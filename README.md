# 💰 Finanzas API

> **ES** | [EN](#-finanzas-api-english)

---

## 💰 Finanzas API

API REST desarrollada en Laravel 10 como backend de una aplicación de finanzas personales. Gestiona autenticación, cuentas, categorías, transacciones y presupuestos, con endpoints de reportes para alimentar gráficas en el frontend.

🔗 **Frontend:** [finanzas-app](https://github.com/anahigalindo/finanzas-app)

---

### 🛠️ Stack

- PHP 8.1 + Laravel 10
- MySQL
- Laravel Sanctum (autenticación por tokens)
- Eloquent ORM
- Policies (autorización por recurso)
- Form Requests (validación)
- DB::transaction (operaciones atómicas)

---

### ✨ Funcionalidades

- 🔐 Autenticación completa con tokens Sanctum (registro, login, logout)
- 🏦 CRUD de cuentas (efectivo, banco, crédito) con actualización automática de saldos
- 🏷️ CRUD de categorías con color e ícono
- 💸 CRUD de transacciones (ingresos, gastos y transferencias) usando transacciones de base de datos atómicas
- 🎯 CRUD de presupuestos con cálculo de porcentaje de uso por período
- 📊 Endpoints de reportes: resumen mensual, gastos por categoría y evolución en el tiempo
- 🛡️ Protección de recursos: cada usuario solo accede a sus propios datos mediante Policies

---

### 📁 Estructura del proyecto

```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── AuthController.php
│   │   ├── AccountController.php
│   │   ├── CategoryController.php
│   │   ├── TransactionController.php
│   │   ├── BudgetController.php
│   │   └── ReportController.php
│   └── Requests/
│       └── Auth/
│           ├── RegisterRequest.php
│           └── LoginRequest.php
├── Models/
│   ├── User.php
│   ├── Account.php
│   ├── Category.php
│   ├── Transaction.php
│   └── Budget.php
└── Policies/
    ├── AccountPolicy.php
    ├── CategoryPolicy.php
    ├── TransactionPolicy.php
    └── BudgetPolicy.php

database/migrations/
routes/
└── api.php
```

---

### 🔌 Endpoints

#### Autenticación (públicos)
| Método | Endpoint | Descripción |
|--------|----------|-------------|
| POST | `/api/auth/register` | Registro de usuario |
| POST | `/api/auth/login` | Login — devuelve token |

#### Autenticación (protegidos)
| Método | Endpoint | Descripción |
|--------|----------|-------------|
| POST | `/api/auth/logout` | Cerrar sesión |
| GET | `/api/auth/me` | Usuario autenticado |

#### Cuentas
| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/accounts` | Listar cuentas |
| POST | `/api/accounts` | Crear cuenta |
| GET | `/api/accounts/{id}` | Ver cuenta |
| PUT | `/api/accounts/{id}` | Editar cuenta |
| DELETE | `/api/accounts/{id}` | Eliminar cuenta |

#### Categorías
| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/categories` | Listar categorías |
| POST | `/api/categories` | Crear categoría |
| GET | `/api/categories/{id}` | Ver categoría |
| PUT | `/api/categories/{id}` | Editar categoría |
| DELETE | `/api/categories/{id}` | Eliminar categoría |

#### Transacciones
| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/transactions` | Listar con filtros (type, from, to, category_id, account_id) |
| POST | `/api/transactions` | Crear transacción |
| GET | `/api/transactions/{id}` | Ver transacción |
| PUT | `/api/transactions/{id}` | Editar transacción |
| DELETE | `/api/transactions/{id}` | Eliminar transacción |

#### Presupuestos
| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/budgets` | Listar presupuestos |
| POST | `/api/budgets` | Crear presupuesto |
| GET | `/api/budgets/{id}` | Ver presupuesto |
| PUT | `/api/budgets/{id}` | Editar presupuesto |
| DELETE | `/api/budgets/{id}` | Eliminar presupuesto |
| GET | `/api/budgets-status` | Estado de uso por presupuesto |

#### Reportes
| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/reports/summary` | Resumen mensual (ingresos, gastos, balance, ahorro) |
| GET | `/api/reports/by-category` | Gastos agrupados por categoría |
| GET | `/api/reports/timeline` | Evolución de los últimos N meses |

---

### 🚀 Instalación

```bash
# Clonar el repositorio
git clone https://github.com/anahigalindo/finanzas-api.git
cd finanzas-api

# Instalar dependencias
composer install

# Configurar variables de entorno
cp .env.example .env
# Editar .env con tus credenciales de base de datos

# Generar clave de la aplicación
php artisan key:generate

# Instalar Sanctum
php artisan install:api

# Correr migraciones
php artisan migrate

# Levantar el servidor
php artisan serve
```

---

### ⚙️ Variables de entorno

```env
APP_NAME="Finanzas API"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=finanzas_db
DB_USERNAME=root
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=localhost:5173
FRONTEND_URL=http://localhost:5173
```

---

### 👤 Autora

Desarrollado por **Anahi Galindo**  
🔗 GitHub: [@anahigalindo](https://github.com/anahigalindo)

---
---

## 💰 Finanzas API (English)

REST API built with Laravel 10 as the backend for a personal finance application. Handles authentication, accounts, categories, transactions and budgets, with reporting endpoints to feed charts on the frontend.

🔗 **Frontend:** [finanzas-app](https://github.com/anahigalindo/finanzas-app)

---

### 🛠️ Stack

- PHP 8.1 + Laravel 10
- MySQL
- Laravel Sanctum (token-based authentication)
- Eloquent ORM
- Policies (resource-level authorization)
- Form Requests (validation)
- DB::transaction (atomic operations)

---

### ✨ Features

- 🔐 Full authentication with Sanctum tokens (register, login, logout)
- 🏦 Account CRUD (cash, bank, credit) with automatic balance updates
- 🏷️ Category CRUD with color and icon
- 💸 Transaction CRUD (income, expenses and transfers) using atomic database transactions
- 🎯 Budget CRUD with usage percentage calculation per period
- 📊 Reporting endpoints: monthly summary, expenses by category and timeline
- 🛡️ Resource protection: each user only accesses their own data via Policies

---

### 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── AuthController.php
│   │   ├── AccountController.php
│   │   ├── CategoryController.php
│   │   ├── TransactionController.php
│   │   ├── BudgetController.php
│   │   └── ReportController.php
│   └── Requests/
│       └── Auth/
│           ├── RegisterRequest.php
│           └── LoginRequest.php
├── Models/
│   ├── User.php
│   ├── Account.php
│   ├── Category.php
│   ├── Transaction.php
│   └── Budget.php
└── Policies/
    ├── AccountPolicy.php
    ├── CategoryPolicy.php
    ├── TransactionPolicy.php
    └── BudgetPolicy.php

database/migrations/
routes/
└── api.php
```

---

### 🔌 Endpoints

#### Auth (public)
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/auth/register` | User registration |
| POST | `/api/auth/login` | Login — returns token |

#### Auth (protected)
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/auth/logout` | Logout |
| GET | `/api/auth/me` | Authenticated user |

#### Accounts
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/accounts` | List accounts |
| POST | `/api/accounts` | Create account |
| GET | `/api/accounts/{id}` | Get account |
| PUT | `/api/accounts/{id}` | Update account |
| DELETE | `/api/accounts/{id}` | Delete account |

#### Categories
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/categories` | List categories |
| POST | `/api/categories` | Create category |
| GET | `/api/categories/{id}` | Get category |
| PUT | `/api/categories/{id}` | Update category |
| DELETE | `/api/categories/{id}` | Delete category |

#### Transactions
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/transactions` | List with filters (type, from, to, category_id, account_id) |
| POST | `/api/transactions` | Create transaction |
| GET | `/api/transactions/{id}` | Get transaction |
| PUT | `/api/transactions/{id}` | Update transaction |
| DELETE | `/api/transactions/{id}` | Delete transaction |

#### Budgets
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/budgets` | List budgets |
| POST | `/api/budgets` | Create budget |
| GET | `/api/budgets/{id}` | Get budget |
| PUT | `/api/budgets/{id}` | Update budget |
| DELETE | `/api/budgets/{id}` | Delete budget |
| GET | `/api/budgets-status` | Budget usage status |

#### Reports
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/reports/summary` | Monthly summary (income, expenses, balance, savings) |
| GET | `/api/reports/by-category` | Expenses grouped by category |
| GET | `/api/reports/timeline` | Evolution over the last N months |

---

### 🚀 Installation

```bash
# Clone the repository
git clone https://github.com/anahigalindo/finanzas-api.git
cd finanzas-api

# Install dependencies
composer install

# Set up environment variables
cp .env.example .env
# Edit .env with your database credentials

# Generate application key
php artisan key:generate

# Install Sanctum
php artisan install:api

# Run migrations
php artisan migrate

# Start the server
php artisan serve
```

---

### ⚙️ Environment Variables

```env
APP_NAME="Finanzas API"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=finanzas_db
DB_USERNAME=root
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=localhost:5173
FRONTEND_URL=http://localhost:5173
```

---

### 👤 Author

Developed by **Anahi Galindo**  
🔗 GitHub: [@anahigalindo](https://github.com/anahigalindo)
