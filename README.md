# LARSS - Laravel Repair System for RPH

A comprehensive repair request management system built with Laravel for the Regional Police Headquarters (RPH) and its sub-units.

## 📋 Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Database Setup](#database-setup)
- [Default Admin Account](#default-admin-account)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [Troubleshooting](#troubleshooting)

## ✨ Features

### User Features
- Submit repair requests for various equipment types (Cellphone, Tablet, Laptop, Desktop PC, Printer, Scanner, Projector, Monitor, Keyboard, Mouse, etc.)
- View all personal repair requests and their status
- Track repair progress (Pending, In Progress, Completed, Declined)
- Update profile information (Name, Rank, Department)

### Admin Features
- View all repair requests from all users
- Accept or decline repair requests
- Update repair status and add diagnosis/recommendations
- Manage users (Create, Edit, Delete)
- Assign ranks and departments to users
- Print individual repair reports
- Print complete repair history
- Track which admin received each repair

### System Features
- Role-based access control (Admin/User)
- Unit and Sub-Unit organization (RPH with 11 police divisions)
- Automatic unit assignment based on user department
- Clean, modern Bootstrap 5 UI
- Responsive design

## 🔧 Requirements

Before installing, make sure you have the following installed on your system:

- **PHP** >= 8.1
- **Composer** (latest version)
- **MySQL** >= 5.7 or **MariaDB** >= 10.3
- **Node.js** >= 16.x and **npm** (for asset compilation, optional)
- **Git** (for cloning the repository)

### PHP Extensions Required
- OpenSSL
- PDO
- Mbstring
- Tokenizer
- XML
- Ctype
- JSON
- BCMath

## 📥 Installation

### Step 1: Clone the Repository

```bash
git clone <your-github-repo-url>
cd larss
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Create Environment File

Copy the example environment file and configure it:

```bash
# On Windows (PowerShell)
copy .env.example .env

# On macOS/Linux
cp .env.example .env
```

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

### Step 5: Configure Database

Open the `.env` file and update the database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=larss_db
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

### Step 6: Create Database

Create a new database in MySQL/MariaDB:

```sql
CREATE DATABASE larss_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or use your database management tool (phpMyAdmin, MySQL Workbench, etc.)

## 🗄️ Database Setup

### Step 1: Run Migrations

This will create all necessary tables:

```bash
php artisan migrate
```

The migrations will automatically:
- Create users table
- Create repairs table
- Create units table (with RPH)
- Create sub_units table (with 11 police divisions)
- Set up all relationships

### Step 2: Seed Database (Optional)

If you want to create a default admin user and sample data:

```bash
php artisan db:seed
```

**Note:** If you don't have seeders set up, you'll need to manually create an admin user (see below).

## 👤 Default Admin Account

### Creating an Admin User Manually

If you don't have seeders, create an admin account using Tinker:

```bash
php artisan tinker
```

Then run this code:

```php
$admin = new App\Models\User();
$admin->name = 'Admin';
$admin->email = 'admin@rph.gov.ph';
$admin->password = Hash::make('password123');
$admin->is_admin = true;
$admin->first_name = 'System';
$admin->last_name = 'Administrator';
$admin->department = 'RPRMD';
$admin->rank = 'Chief';
$admin->save();
```

Press `Ctrl+C` to exit Tinker.

**Default Login Credentials:**
- Email: `admin@rph.gov.ph`
- Password: `password123`

**⚠️ IMPORTANT:** Change the admin password immediately after first login!

## 🚀 Usage

### Starting the Development Server

```bash
php artisan serve
```

The application will be available at: `http://127.0.0.1:8000`

### Accessing the Application

1. **Login Page:** `http://127.0.0.1:8000/login`
2. **Admin Dashboard:** Automatically redirected after admin login
3. **User Dashboard:** Automatically redirected after user login

### Creating Additional Users

Admins can create new users through:
1. Login as admin
2. Navigate to "Manage Users"
3. Click "Add New User"
4. Fill in user details and assign department

## 📁 Project Structure

```
larss/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php      # Authentication logic
│   │       ├── RepairController.php    # Repair management
│   │       └── UserController.php      # User management (admin)
│   └── Models/
│       ├── User.php                    # User model
│       ├── Repair.php                  # Repair model
│       ├── Unit.php                    # Unit model (RPH)
│       └── SubUnit.php                 # Sub-unit model (Divisions)
├── database/
│   └── migrations/                     # Database migrations
├── resources/
│   └── views/
│       ├── auth/                       # Login views
│       ├── admin/                      # Admin views
│       │   ├── repairs/                # Admin repair management
│       │   └── users/                  # User management
│       ├── repairs/                    # User repair views
│       └── layouts/
│           └── app.blade.php           # Main layout
├── routes/
│   └── web.php                         # Application routes
└── .env                                # Environment configuration
```

## 🏢 Police Divisions (Sub-Units)

The system includes the following RPH divisions:

1. **RPRMD** - Regional Personnel and Records Management Division
2. **RID** - Regional Intelligence Division
3. **ROMD** - Regional Operation Management Division
4. **RLRDD** - Regional Logistics and Research and Development Division
5. **RCADD** - Regional Community Affairs and Development Division
6. **RCD** - Regional Comptrollership Division
7. **RIDMD** - Regional Investigation and Detective Management Division
8. **RPSMD** - Regional Plans and Strategy Management Division
9. **RLDDD** - Regional Learning and Doctrine Development Division
10. **RICTMD** - Regional Information and Communication Technology Management Division
11. **RHSU** - Regional Headquarters Support Unit

## 🔍 Troubleshooting

### Common Issues

#### 1. "No application encryption key has been specified"

**Solution:**
```bash
php artisan key:generate
```

#### 2. Database connection errors

**Solution:**
- Verify database credentials in `.env`
- Ensure MySQL/MariaDB is running
- Check if database exists

#### 3. Permission errors (Linux/macOS)

**Solution:**
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### 4. Migration errors

**Solution:**
```bash
# Reset database and re-run migrations
php artisan migrate:fresh
```

**⚠️ WARNING:** `migrate:fresh` will delete all data!

#### 5. "Class not found" errors

**Solution:**
```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

## 🔐 Security Notes

1. **Change default admin password** immediately after installation
2. **Never commit `.env` file** to version control (already in `.gitignore`)
3. **Use strong passwords** for all accounts
4. **Keep Laravel and dependencies updated**
5. **Enable HTTPS** in production
6. **Set `APP_DEBUG=false`** in production `.env`

## 📝 Additional Configuration

### Email Configuration (Optional)

To enable email notifications, update `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Production Deployment

For production deployment:

1. Set environment to production:
```env
APP_ENV=production
APP_DEBUG=false
```

2. Optimize application:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev
```

3. Set proper file permissions
4. Configure web server (Apache/Nginx)
5. Set up SSL certificate

## 📞 Support

For issues or questions:
- Create an issue on GitHub
- Contact the development team

## 📄 License

This project is proprietary software for Regional Police Headquarters (RPH).

---

**Built with ❤️ using Laravel Framework**
