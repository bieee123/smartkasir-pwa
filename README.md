# SmartKasir - Laravel POS System

> **A production-ready, multi-tenant SaaS Point of Sale (POS) web application**  
> Built with Laravel 12, Tailwind CSS, MySQL, and PWA capabilities.

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-38B2AC?style=flat&logo=tailwind-css)
![PWA](https://img.shields.io/badge/PWA-Enabled-5A0FC8?style=flat)

---

## 📋 Table of Contents

- [Overview](#overview)
- [Tech Stack](#tech-stack)
- [Features by Phase](#features-by-phase)
- [Architecture](#architecture)
- [Installation](#installation)
- [Database Setup](#database-setup)
- [Security Features](#security-features)
- [Multi-Tenant Design](#multi-tenant-design)
- [PWA Capabilities](#pwa-capabilities)
- [Development](#development)
- [API Reference](#api-reference)
- [Troubleshooting](#troubleshooting)

---

## 🎯 Overview

**SmartKasir** is a SaaS-based Point of Sale system designed for small and medium businesses. It features:

- **Multi-tenant architecture** - Each business's data is completely isolated
- **Progressive Web App** - Works offline, installable on mobile devices
- **Secure by default** - Built-in authorization, validation, and data protection
- **Scalable design** - Ready for growth from MVP to enterprise

### Key Benefits

| Feature | Benefit |
|---------|---------|
| Business Isolation | Each business sees only their own data |
| Transaction Safety | Atomic operations prevent data corruption |
| Offline Support | Continue working without internet |
| Mobile-First | Responsive design for all devices |

---

## 🛠️ Tech Stack

### Backend
- **Framework:** Laravel 12.55.1
- **Language:** PHP 8.2+
- **Database:** MySQL 8.0+ / MariaDB 10.6+
- **Authentication:** Laravel Breeze (Blade)
- **Authorization:** Laravel Policies

### Frontend
- **CSS Framework:** Tailwind CSS v4
- **Build Tool:** Vite 7
- **Blade Templates:** Laravel Blade
- **PWA:** Service Worker + Web App Manifest

### Infrastructure
- **Web Server:** Apache/Nginx
- **Session Driver:** Database
- **Cache Driver:** Database
- **Queue Driver:** Database

---

## 📦 Features by Phase

### Phase 1 - MVP (Current)
- ✅ User authentication (register, login, logout)
- ✅ Multi-tenant business setup
- ✅ Product management (CRUD)
- ✅ Category management (CRUD)
- ✅ POS transaction processing
- ✅ Transaction history
- ✅ Basic dashboard
- ✅ PWA offline support

### Phase 2 - Growth (Planned)
- 📋 Advanced reporting & analytics
- 📋 Customer management
- 📋 Inventory alerts
- 📋 Multi-user per business
- 📋 Role-based access control
- 📋 QRIS payment integration

### Phase 3 - Premium (Future)
- 🔮 WhatsApp integration
- 🔮 Cloud backup
- 🔮 Multi-outlet support
- 🔮 Advanced PWA (full offline mode)
- 🔮 API for third-party integrations

---

## 🏗️ Architecture

### Multi-Tenant Design

SmartKasir uses a **single-database, business_id scoping** approach:

```
┌─────────────────────────────────────────────────────────┐
│                     SmartKasir SaaS                      │
├─────────────────────────────────────────────────────────┤
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐     │
│  │ Business A  │  │ Business B  │  │ Business C  │     │
│  │  (users)    │  │  (users)    │  │  (users)    │     │
│  │  (products) │  │  (products) │  │  (products) │     │
│  │ (transactions)│ │ (transactions)│ │ (transactions)│  │
│  └─────────────┘  └─────────────┘  └─────────────┘     │
└─────────────────────────────────────────────────────────┘
                         │
                         ▼
              ┌─────────────────────┐
              │   Single Database   │
              │  (business_id FK)   │
              └─────────────────────┘
```

### Data Isolation Layers

1. **Global Scope (BelongsToBusiness Trait)**
   - Automatically filters all queries by `business_id`
   - Applied to: Product, Category, Transaction, TransactionItem

2. **Policy-Based Authorization**
   - Validates user owns the resource before any operation
   - Prevents IDOR (Insecure Direct Object Reference) attacks

3. **Automatic business_id Assignment**
   - On create, `business_id` is set from authenticated user
   - Cannot be changed via mass assignment

### Database Schema

```sql
businesses
├── id (PK)
├── name
└── timestamps

users
├── id (PK)
├── business_id (FK → businesses.id)
├── name
├── email
├── password
└── timestamps

categories
├── id (PK)
├── business_id (FK → businesses.id)
├── name
└── timestamps

products
├── id (PK)
├── business_id (FK → businesses.id)
├── category_id (FK → categories.id, nullable)
├── name
├── price (decimal)
├── stock (integer)
└── timestamps

transactions
├── id (PK)
├── business_id (FK → businesses.id)
├── total_price (decimal)
├── payment_method (string)
└── timestamps

transaction_items
├── id (PK)
├── business_id (FK → businesses.id)
├── transaction_id (FK → transactions.id)
├── product_id (FK → products.id)
├── quantity (integer)
├── price (decimal)
└── timestamps
```

---

## 🚀 Installation

### Prerequisites

- PHP 8.2 or higher
- Composer 2.0+
- Node.js 20.19+ or 22.12+
- MySQL 8.0+ or MariaDB 10.6+
- XAMPP (recommended for Windows development)

### Step-by-Step Installation

#### 1. Clone or Navigate to Project

```bash
cd D:\xampp\htdocs\Kasir_PWA
```

#### 2. Install PHP Dependencies

```bash
composer install
```

#### 3. Install Node.js Dependencies

```bash
npm install
```

#### 4. Configure Environment

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

#### 5. Configure Database

Edit `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartkasir
DB_USERNAME=root
DB_PASSWORD=
```

#### 6. Create Database

**Option A: Using MySQL CLI**
```bash
mysql -u root -e "CREATE DATABASE smartkasir CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

**Option B: Using phpMyAdmin**
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Click "New" in the left sidebar
3. Enter database name: `smartkasir`
4. Select collation: `utf8mb4_unicode_ci`
5. Click "Create"

#### 7. Run Migrations

```bash
php artisan migrate
```

#### 8. Build Frontend Assets

```bash
# Development (watch mode)
npm run dev

# Production build
npm run build
```

#### 9. Start Development Server

```bash
php artisan serve
```

#### 10. Access Application

Open your browser and navigate to: **http://localhost:8000**

---

## 🗄️ Database Setup

### Migration Commands

```bash
# Run all migrations
php artisan migrate

# Rollback last batch
php artisan migrate:rollback

# Reset all migrations
php artisan migrate:reset

# Refresh (reset + run all)
php artisan migrate:refresh

# Seed database (if seeders exist)
php artisan db:seed
```

### Creating New Migrations

```bash
# Create new migration
php artisan make:migration create_x_table

# Create migration for existing table
php artisan make:migration add_column_to_table --table=table_name
```

---

## 🔒 Security Features

### 1. Authentication & Authorization

| Feature | Implementation |
|---------|----------------|
| Authentication | Laravel Breeze (session-based) |
| Password Hashing | bcrypt (12 rounds) |
| CSRF Protection | Enabled on all forms |
| Authorization | Laravel Policies |

### 2. Data Isolation

**BelongsToBusiness Trait** - Applied to all multi-tenant models:

```php
// Automatic query scoping
Product::all(); // Only returns products for current user's business

// Automatic business_id assignment
Product::create(['name' => 'Item']); // business_id set automatically

// Prevents business_id tampering
// Throws exception if trying to assign to different business
```

### 3. Input Validation

**Form Request Classes:**
- `StoreProductRequest` - Product creation validation
- `UpdateProductRequest` - Product update validation
- `StoreCategoryRequest` - Category creation validation
- `StoreTransactionRequest` - Transaction validation

### 4. Transaction Safety

All POS transactions use database transactions:

```php
DB::transaction(function () {
    // Create transaction
    // Create items
    // Update stock
    // All or nothing
});
```

### 5. Mass Assignment Protection

All models use `$fillable` property:

```php
protected $fillable = ['name', 'price', 'stock', 'category_id'];
// business_id is NOT fillable - set automatically
```

---

## 🏢 Multi-Tenant Design

### How It Works

1. **User Registration**
   - User creates account with business name
   - System creates `Business` record
   - User is linked to business via `business_id`

2. **Query Scoping**
   - All queries automatically filtered by `business_id`
   - Users cannot see other businesses' data

3. **Authorization**
   - Policies validate ownership before each operation
   - Even with ID, users cannot access other businesses' resources

### Code Example

```php
// In Controller
public function index()
{
    // Automatically scoped to user's business
    $products = Product::all();
    return view('products.index', compact('products'));
}

public function store(StoreProductRequest $request)
{
    // business_id set automatically
    $product = Product::create($request->validated());
    return redirect()->route('products.index');
}
```

---

## 📱 PWA Capabilities

### Features

| Feature | Status |
|---------|--------|
| Installable | ✅ Yes |
| Offline Support | ✅ Basic caching |
| Push Notifications | 🔲 Future |
| Background Sync | 🔲 Future |

### Service Worker Strategies

| Request Type | Strategy |
|--------------|----------|
| Static Assets (CSS, JS, images) | Cache-first |
| API Requests | Network-first (5s timeout) |
| HTML Pages | Stale-while-revalidate |

### Install on Mobile

1. Open application in Chrome/Edge
2. Look for install icon in address bar
3. Click "Install"
4. App appears on home screen

---

## 💻 Development

### Available Commands

```bash
# Start development server
php artisan serve

# Watch for changes (CSS/JS)
npm run dev

# Build for production
npm run build

# Clear all caches
php artisan optimize:clear

# Run tests
php artisan test

# Create new controller
php artisan make:controller ProductController --resource

# Create new model
php artisan make:model Product -m

# Create new request
php artisan make:request StoreProductRequest

# Create new policy
php artisan make:policy ProductPolicy --model=Product
```

### Code Style

```bash
# Format code with Pint
./vendor/bin/pint

# Run PHPStan (if installed)
./vendor/bin/phpstan analyse
```

---

## 📚 API Reference

### Authentication Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/register` | Registration form |
| POST | `/register` | Create account |
| GET | `/login` | Login form |
| POST | `/login` | Authenticate |
| POST | `/logout` | Logout |

### Resource Endpoints (Planned)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/products` | List products |
| POST | `/products` | Create product |
| GET | `/products/{id}` | View product |
| PUT | `/products/{id}` | Update product |
| DELETE | `/products/{id}` | Delete product |

---

## 🐛 Troubleshooting

### Common Issues

#### 1. "Database connection refused"

**Solution:**
- Ensure MySQL/MariaDB is running
- Check `.env` database credentials
- Verify database exists

#### 2. "Class not found" errors

**Solution:**
```bash
composer dump-autoload
composer install
```

#### 3. "Permission denied" for storage

**Solution (Windows):**
```bash
# No action needed - XAMPP handles permissions
```

**Solution (Linux/Mac):**
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### 4. Service Worker not updating

**Solution:**
- Hard refresh: Ctrl+Shift+R (Windows) or Cmd+Shift+R (Mac)
- Clear browser cache
- Unregister service worker in DevTools

#### 5. "CSRF token mismatch"

**Solution:**
- Clear browser cookies
- Ensure `SESSION_DOMAIN` is correct in `.env`
- Check that form has `@csrf` directive

---

## 📄 License

This project is proprietary software. All rights reserved.

---

## 🤝 Contributing

This is a private project. For questions or issues, contact the development team.

---

## 📞 Support

For technical support or questions:
- Check this README
- Review Laravel documentation: https://laravel.com/docs
- Review the MASTER_PLAN.md for system architecture

---

**Built with ❤️ using Laravel**  
*SmartKasir POS System - Version 1.0*
