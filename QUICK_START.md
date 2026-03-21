# SmartKasir - Quick Start Guide

## 🚀 Get Started in 5 Minutes

### Prerequisites Check
- [ ] XAMPP installed
- [ ] PHP 8.2+ available
- [ ] Composer installed
- [ ] Node.js 20.19+ installed

### Step 1: Start XAMPP
1. Open XAMPP Control Panel
2. Start **Apache**
3. Start **MySQL**

### Step 2: Create Database
Open phpMyAdmin (http://localhost/phpmyadmin) and:
1. Click "New"
2. Database name: `smartkasir`
3. Collation: `utf8mb4_unicode_ci`
4. Click "Create"

### Step 3: Install Dependencies
```bash
cd D:\xampp\htdocs\Kasir_PWA
composer install
npm install
```

### Step 4: Configure Environment
```bash
# If .env doesn't exist
copy .env.example .env

# Generate app key
php artisan key:generate
```

### Step 5: Run Migrations
```bash
php artisan migrate
```

### Step 6: Build Assets
```bash
npm run build
```

### Step 7: Start Server
```bash
php artisan serve
```

### Step 8: Access Application
Open browser: **http://localhost:8000**

1. Click "Register"
2. Fill in:
   - Name: Your name
   - Email: your@email.com
   - Business Name: Your business name
   - Password: your password
3. Click "Register"
4. You'll be logged in automatically!

---

## 📁 Project Structure

```
Kasir_PWA/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Request handlers
│   │   ├── Middleware/       # Business authorization
│   │   └── Requests/         # Form validation
│   ├── Models/               # Database models
│   ├── Policies/             # Authorization rules
│   ├── Services/             # Business logic
│   └── Traits/               # Reusable traits
├── database/
│   └── migrations/           # Database schema
├── public/
│   ├── manifest.json         # PWA manifest
│   └── sw.js                 # Service worker
├── resources/
│   └── views/                # Blade templates
└── routes/
    └── web.php               # Route definitions
```

---

## 🔐 Security Features

### Automatic Data Isolation
All queries are automatically filtered by `business_id`:
```php
// Returns only YOUR business's products
Product::all();
```

### Policy Authorization
Every resource is protected:
```php
// Only owner can access
if (!Gate::allows('view', $product)) {
    abort(403);
}
```

### Transaction Safety
All POS operations are atomic:
```php
DB::transaction(function () {
    // Create transaction
    // Create items
    // Update stock
    // All or nothing
});
```

---

## 🛠️ Common Commands

```bash
# Development
npm run dev              # Watch for changes
php artisan serve        # Start server

# Database
php artisan migrate      # Run migrations
php artisan migrate:fresh --seed  # Reset & seed

# Cache
php artisan cache:clear  # Clear cache
php artisan view:clear   # Clear view cache
php artisan config:clear # Clear config

# Create new files
php artisan make:model Product -m         # Model + migration
php artisan make:controller ProductController --resource
php artisan make:request StoreProductRequest
php artisan make:policy ProductPolicy --model=Product
```

---

## 🐛 Troubleshooting

### "Database connection refused"
- Ensure MySQL is running in XAMPP
- Check `.env` database credentials

### "Class not found"
```bash
composer dump-autoload
```

### "CSRF token mismatch"
- Clear browser cookies
- Ensure form has `@csrf`

### Service Worker not updating
- Hard refresh: Ctrl+Shift+R
- Clear browser cache

---

## 📱 PWA Installation

### Desktop (Chrome/Edge)
1. Open http://localhost:8000
2. Click install icon in address bar
3. App installs to desktop

### Mobile (Chrome Android)
1. Open in Chrome
2. Tap menu (⋮)
3. Tap "Add to Home screen"
4. App installs to home screen

---

## 📚 Next Steps

1. **Read README.md** - Full documentation
2. **Read SECURITY_AUDIT.md** - Security details
3. **Read MASTER_PLAN.md** - System architecture
4. **Start developing Phase 1 features**

---

## 🆘 Need Help?

1. Check README.md troubleshooting section
2. Review Laravel docs: https://laravel.com/docs
3. Check SECURITY_AUDIT.md for security details

---

**Happy Coding! 🎉**
