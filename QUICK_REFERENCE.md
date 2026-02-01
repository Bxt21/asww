# LARSS - Quick Reference Guide

## 🚀 Common Commands

### Development Server
```bash
# Start development server
php artisan serve

# Start on specific port
php artisan serve --port=8080

# Start on specific host
php artisan serve --host=0.0.0.0
```

### Database Commands
```bash
# Run migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Reset database (⚠️ DELETES ALL DATA)
php artisan migrate:fresh

# Check migration status
php artisan migrate:status
```

### Cache Commands
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Cache for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### User Management (via Tinker)
```bash
# Open Tinker
php artisan tinker

# Create admin user
$admin = new App\Models\User();
$admin->name = 'Admin Name';
$admin->email = 'admin@example.com';
$admin->password = Hash::make('password');
$admin->is_admin = true;
$admin->first_name = 'First';
$admin->last_name = 'Last';
$admin->department = 'RPRMD';
$admin->save();

# Create regular user
$user = new App\Models\User();
$user->name = 'User Name';
$user->email = 'user@example.com';
$user->password = Hash::make('password');
$user->is_admin = false;
$user->first_name = 'First';
$user->last_name = 'Last';
$user->department = 'RID';
$user->save();

# Exit Tinker
exit
```

### Maintenance Commands
```bash
# Put application in maintenance mode
php artisan down

# Bring application back online
php artisan up

# Generate application key
php artisan key:generate
```

## 📊 Database Queries (Tinker)

```bash
php artisan tinker
```

### View all users
```php
App\Models\User::all();
```

### View all repairs
```php
App\Models\Repair::all();
```

### View all units
```php
App\Models\Unit::with('subUnits')->get();
```

### View all sub-units
```php
App\Models\SubUnit::all();
```

### Count repairs by status
```php
App\Models\Repair::where('diagnosis_status', 'pending')->count();
App\Models\Repair::where('diagnosis_status', 'in_progress')->count();
App\Models\Repair::where('diagnosis_status', 'completed')->count();
```

### Find user by email
```php
App\Models\User::where('email', 'admin@example.com')->first();
```

### Update user password
```php
$user = App\Models\User::where('email', 'admin@example.com')->first();
$user->password = Hash::make('newpassword');
$user->save();
```

## 🔧 Troubleshooting Commands

### Fix permissions (Linux/macOS)
```bash
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

### Regenerate autoload files
```bash
composer dump-autoload
```

### Clear compiled files
```bash
php artisan clear-compiled
```

### Optimize for production
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 📁 Important File Locations

- **Environment Config:** `.env`
- **Routes:** `routes/web.php`
- **Controllers:** `app/Http/Controllers/`
- **Models:** `app/Models/`
- **Views:** `resources/views/`
- **Migrations:** `database/migrations/`
- **Public Assets:** `public/`

## 🔐 Default Credentials

**Admin Account:**
- Email: `admin@rph.gov.ph`
- Password: `password123`

⚠️ **Change immediately after first login!**

## 📞 Quick Links

- [Laravel Documentation](https://laravel.com/docs)
- [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.0)
- [PHP Documentation](https://www.php.net/docs.php)

---

**For detailed setup instructions, see [README.md](README.md)**
