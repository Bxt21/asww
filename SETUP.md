# Complete Setup Guide for New Computer

This guide will help you set up the Repair Management System on a new computer after cloning from GitHub.

## Prerequisites

Before starting, ensure you have the following installed on your computer:

### Required Software

1. **PHP 8.2 or Higher**
   - Download from: https://www.php.net/downloads
   - Windows: Download and install from php.net or use XAMPP/WAMP
   - macOS: `brew install php@8.2`
   - Linux: `sudo apt install php8.2` (Ubuntu/Debian) or `sudo yum install php82` (CentOS/RHEL)
   - Verify installation: `php -v`

2. **Composer (PHP Dependency Manager)**
   - Download from: https://getcomposer.org/download/
   - Windows: Download Composer-Setup.exe and install
   - macOS/Linux: 
     ```bash
     curl -sS https://getcomposer.org/installer | php
     sudo mv composer.phar /usr/local/bin/composer
     ```
   - Verify installation: `composer --version`

3. **SQLite 3** (Default - Included with PHP)
   - Usually included with PHP
   - Verify: `php -m | grep sqlite`
   - If not installed, install SQLite extension for PHP

### Optional Software

- **MySQL/PostgreSQL** (if not using SQLite)
- **Git** (for cloning the repository)
- **Code Editor** (VS Code, PhpStorm, etc.)

### Required PHP Extensions

Ensure these PHP extensions are enabled (check with `php -m`):

- BCMath
- Ctype
- cURL
- DOM
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PCRE
- PDO
- PDO_SQLite (for SQLite)
- Tokenizer
- XML

**To enable extensions on Windows:**
- Edit `php.ini` and uncomment the required extensions
- Restart web server

**To enable extensions on Linux:**
```bash
sudo apt install php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip php8.2-gd php8.2-sqlite3
```

## Step-by-Step Installation

### Step 1: Clone the Repository from GitHub

```bash
# Clone the repository
git clone <your-repository-url>
cd larss
```

**If you downloaded as ZIP:**
- Extract the ZIP file
- Open terminal/command prompt in the extracted folder
- Navigate to the `larss` directory

### Step 2: Install PHP Dependencies

```bash
# Install all PHP dependencies using Composer
composer install
```

**Note:** This may take a few minutes. If you encounter memory issues:
```bash
php -d memory_limit=-1 /usr/local/bin/composer install
```

### Step 3: Set Up Environment Configuration

```bash
# Copy the example environment file
cp .env.example .env
```

**For Windows (PowerShell):**
```powershell
Copy-Item .env.example .env
```

**For Windows (Command Prompt):**
```cmd
copy .env.example .env
```

### Step 4: Generate Application Key

```bash
# Generate a unique application encryption key
php artisan key:generate
```

**Important:** This command automatically updates your `.env` file with a new `APP_KEY`. Never commit the `.env` file to Git.

### Step 5: Configure Database

#### Option A: Using SQLite (Default - Recommended for Quick Setup)

1. **Ensure SQLite database file exists:**
   ```bash
   # On Windows (PowerShell)
   New-Item -Path "database\database.sqlite" -ItemType File -Force
   
   # On macOS/Linux
   touch database/database.sqlite
   ```

2. **Verify `.env` has correct database configuration:**
   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=/absolute/path/to/database/database.sqlite
   ```
   
   Or use relative path:
   ```env
   DB_CONNECTION=sqlite
   # DB_HOST=127.0.0.1
   # DB_PORT=3306
   # DB_DATABASE=laravel
   # DB_USERNAME=root
   # DB_PASSWORD=
   ```

   **Important:** For SQLite, you need to specify the absolute path. Update `.env`:
   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=C:/Users/YourName/Projects/larss/database/database.sqlite
   ```
   (Adjust path according to your system)

#### Option B: Using MySQL

1. **Create a MySQL database:**
   ```sql
   CREATE DATABASE repair_management;
   ```

2. **Update `.env` file:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=repair_management
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

#### Option C: Using PostgreSQL

1. **Create a PostgreSQL database:**
   ```sql
   CREATE DATABASE repair_management;
   ```

2. **Update `.env` file:**
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=repair_management
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

### Step 6: Run Database Migrations

```bash
# Create all database tables
php artisan migrate
```

This will create all necessary tables:
- `users` table (with role field)
- `repairs` table (with all repair-related fields)
- `cache`, `jobs`, `sessions` tables (Laravel defaults)

### Step 7: Seed the Database (Create Default Accounts)

```bash
# Populate database with default admin and user accounts
php artisan db:seed
```

This creates the following accounts:

**Admin Accounts:**
- Email: `admin@example.com` | Password: `password`
- Email: `kenn@email.com` | Password: `lark123`

**User Account:**
- Email: `user@example.com` | Password: `password`

**Note:** These are default accounts for testing. Change passwords in production.

### Step 8: Create Storage Symbolic Link

```bash
# Create symbolic link for storage (required for file uploads)
php artisan storage:link
```

**Important:** This command creates a symbolic link from `public/storage` to `storage/app/public`. This is required for:
- Photo uploads (repair items)
- Shipping receipts

**If the command fails:**

**On Windows:**
- Run Command Prompt or PowerShell **as Administrator**
- Or enable Developer Mode in Windows 10/11:
  1. Open Settings → Update & Security → For developers
  2. Enable "Developer Mode"
  3. Run `php artisan storage:link` again

**On macOS/Linux:**
- Ensure you have write permissions in the `public` directory
- If needed: `sudo php artisan storage:link`

### Step 9: Set File Permissions (macOS/Linux)

```bash
# Set proper permissions for storage and cache directories
chmod -R 775 storage bootstrap/cache
chown -R $USER:www-data storage bootstrap/cache  # Adjust group as needed
```

**For Apache:**
```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

**For Nginx:**
```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Step 10: Start the Development Server

```bash
# Start Laravel development server
php artisan serve
```

The application will be available at: **http://localhost:8000**

**To run on a different port:**
```bash
php artisan serve --port=8080
```

**To run on a specific host:**
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

## Accessing the Application

1. Open your web browser
2. Navigate to: `http://localhost:8000`
3. You will see the welcome page with login options

### First Login

Use one of these accounts:

**Admin Login:**
- Email: `admin@example.com`
- Password: `password`

**User Login:**
- Email: `user@example.com`
- Password: `password`

## Complete Installation Checklist

- [ ] PHP 8.2+ installed and verified
- [ ] Composer installed and verified
- [ ] Repository cloned/downloaded
- [ ] `composer install` completed successfully
- [ ] `.env` file created from `.env.example`
- [ ] `APP_KEY` generated (`php artisan key:generate`)
- [ ] Database configured (SQLite/MySQL/PostgreSQL)
- [ ] Database file created (for SQLite)
- [ ] Migrations run (`php artisan migrate`)
- [ ] Database seeded (`php artisan db:seed`)
- [ ] Storage link created (`php artisan storage:link`)
- [ ] File permissions set (macOS/Linux)
- [ ] Development server started (`php artisan serve`)
- [ ] Application accessible at http://localhost:8000
- [ ] Can log in with default credentials

## Troubleshooting

### Issue: "Composer not found"

**Solution:**
- Ensure Composer is installed and in your system PATH
- Verify with: `composer --version`
- Restart your terminal/command prompt

### Issue: "Vite manifest not found"

**Solution:**
- This is **normal** and **expected**. The application uses Bootstrap CDN, not Vite.
- This error can be safely ignored.
- The application will work correctly with Bootstrap CDN.

### Issue: "SQLSTATE[HY000] [14] unable to open database file"

**Solution:**
- Ensure the SQLite database file exists: `database/database.sqlite`
- Check file permissions (should be readable/writable)
- Verify the absolute path in `.env` is correct
- Try using relative path or create the database manually:
  ```bash
  touch database/database.sqlite
  chmod 664 database/database.sqlite
  ```

### Issue: "Class 'PDO' not found"

**Solution:**
- Enable PDO extension in `php.ini`
- For SQLite: Enable `php_pdo_sqlite` extension
- For MySQL: Enable `php_pdo_mysql` extension
- Restart web server

### Issue: "The stream or file could not be opened"

**Solution:**
- Check file permissions for `storage` and `bootstrap/cache` directories
- Ensure these directories are writable
- Run: `chmod -R 775 storage bootstrap/cache`

### Issue: "Storage link already exists"

**Solution:**
- Delete the existing link first:
  ```bash
  # Windows
  rmdir public\storage
  
  # macOS/Linux
  rm public/storage
  ```
- Then run: `php artisan storage:link` again

### Issue: "Migration errors"

**Solution:**
- If tables already exist, you may need to reset:
  ```bash
  php artisan migrate:fresh --seed
  ```
  **Warning:** This will delete all existing data!

### Issue: "Cannot connect to database"

**Solution:**
- Verify database credentials in `.env` file
- Test database connection:
  ```bash
  php artisan tinker
  >>> DB::connection()->getPdo();
  ```
- For MySQL/PostgreSQL: Ensure database server is running
- For SQLite: Ensure database file path is correct

### Issue: "Class 'Illuminate\Support\Facades\Crypt' not found"

**Solution:**
- Run: `composer dump-autoload`
- Ensure all dependencies are installed: `composer install`

### Issue: "Call to undefined method"

**Solution:**
- Clear all caches:
  ```bash
  php artisan config:clear
  php artisan cache:clear
  php artisan route:clear
  php artisan view:clear
  ```
- Re-run: `composer dump-autoload`

### Issue: Port 8000 already in use

**Solution:**
- Use a different port:
  ```bash
  php artisan serve --port=8080
  ```
- Or find and stop the process using port 8000:
  ```bash
  # Windows
  netstat -ano | findstr :8000
  taskkill /PID <PID> /F
  
  # macOS/Linux
  lsof -ti:8000 | xargs kill -9
  ```

## Important Notes

1. **Never commit `.env` file** - It contains sensitive information
2. **Never commit `storage/` files** - User uploads and application files
3. **Never commit `vendor/`** - PHP dependencies (install with `composer install`)
4. **Always use `.env.example`** as a template for environment configuration
5. **Change default passwords** before deploying to production
6. **Backup your database** regularly, especially `database/database.sqlite`
7. **Keep dependencies updated**: `composer update` (be careful in production)

## File Structure Overview

```
larss/
├── app/                    # Application code
│   ├── Http/Controllers/   # Controllers
│   └── Models/             # Eloquent models
├── database/               # Database files
│   ├── migrations/         # Database migrations
│   ├── seeders/            # Database seeders
│   └── database.sqlite     # SQLite database (created)
├── public/                 # Public web directory
│   └── storage/            # Symbolic link (created)
├── resources/              # Views and assets
│   └── views/              # Blade templates
├── storage/                # Storage files
│   ├── app/                # Application storage
│   │   └── public/         # Public storage (files)
│   └── logs/               # Application logs
├── .env                    # Environment config (create from .env.example)
├── .env.example            # Environment template
├── composer.json           # PHP dependencies
└── requirements.txt        # System requirements
```

## Quick Commands Reference

```bash
# Start development server
php artisan serve

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Reset database (WARNING: deletes all data)
php artisan migrate:fresh --seed

# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Generate app key
php artisan key:generate

# Create storage link
php artisan storage:link

# List all routes
php artisan route:list

# Enter Tinker (Laravel REPL)
php artisan tinker
```

## Getting Help

If you encounter issues not covered in this guide:

1. Check Laravel documentation: https://laravel.com/docs
2. Check application logs: `storage/logs/laravel.log`
3. Enable debug mode in `.env`:
   ```env
   APP_DEBUG=true
   ```
4. Check PHP error logs
5. Verify all prerequisites are installed correctly

## Next Steps After Setup

1. **Change default passwords** - Update admin and user passwords
2. **Configure email** (if needed) - Update mail settings in `.env`
3. **Set up production environment** - Update `APP_ENV=production` in `.env`
4. **Disable debug mode** - Set `APP_DEBUG=false` in production
5. **Configure backup strategy** - Backup database regularly
6. **Set up web server** (optional) - Configure Apache/Nginx for production

---

**Happy Coding! 🚀**
