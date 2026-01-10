# Repair Management System

A comprehensive repair management system built with Laravel 12, featuring user and admin roles for managing repair requests, tracking diagnosis status, and handling repair workflows.

## Features

### User Features
- Submit repair complaints with date/time
- Add item specifications
- Upload photos of items
- View diagnosis status (Pending, Declined, In Progress, Completed)
- View diagnosis and recommendations
- View date release
- Update items received after repair completion

### Admin Features
- View all repair complaints with date/time
- Accept or decline repair requests
- Write and update diagnosis
- View specifications
- Add recommendations
- Set date release
- View/update office concern
- View/update actual photo of the item
- Automatically set "Received By" when accepting repairs

## Requirements

- PHP >= 8.2
- Composer
- SQLite (default) or MySQL/PostgreSQL
- Node.js and npm (optional, for frontend assets)

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd larss
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Set up environment file**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   
   For SQLite (default):
   - The database file is already created at `database/database.sqlite`
   - No additional configuration needed
   
   For MySQL/PostgreSQL:
   - Update `.env` file with your database credentials:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=repair_management
     DB_USERNAME=your_username
     DB_PASSWORD=your_password
     ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Seed the database**
   ```bash
   php artisan db:seed
   ```
   
   This creates:
   - Admin User: `admin@example.com` / `password`
   - Admin User: `kenn@email.com` / `lark123`
   - Test User: `user@example.com` / `password`

7. **Create storage link**
   ```bash
   php artisan storage:link
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

9. **Access the application**
   - Open your browser and go to: `http://localhost:8000`
   - Use the login buttons on the landing page

## Project Structure

```
larss/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php      # Authentication logic
│   │   │   └── RepairController.php    # Repair management logic
│   │   └── Middleware/
│   │       └── AdminMiddleware.php     # Admin access control
│   └── Models/
│       ├── User.php                    # User model
│       └── Repair.php                  # Repair model
├── database/
│   ├── migrations/                     # Database migrations
│   └── seeders/
│       └── DatabaseSeeder.php          # Database seeder
├── resources/
│   └── views/
│       ├── auth/                       # Login/Register views
│       ├── repairs/                    # User repair views
│       ├── admin/                      # Admin views
│       └── layouts/
│           └── app.blade.php           # Main layout
└── routes/
    └── web.php                         # Application routes
```

## Database Schema

### Users Table
- `id` - Primary key
- `name` - User name
- `email` - User email (unique)
- `password` - Hashed password
- `role` - User role (user/admin)
- `timestamps`

### Repairs Table
- `id` - Primary key
- `user_id` - Foreign key to users
- `complaint` - Complaint description
- `complaint_date_time` - Date and time of complaint
- `specs` - Item specifications
- `diagnosis` - Diagnosis details
- `diagnosis_status` - Status (pending/declined/in_progress/completed)
- `recommendations` - Recommendations
- `date_release` - Release date
- `office_concern` - Office/department
- `received_by` - Admin who received the item
- `photo_path` - Path to uploaded photo
- `items_received` - Items received after repair
- `timestamps`

## Usage

### For Users

1. **Register/Login**: Create an account or login with existing credentials
2. **Submit Complaint**: Click "New Repair Request" and fill in the form
3. **Track Status**: View your repairs and their current status
4. **Update Items**: After repair is completed, update items received

### For Admins

1. **Login**: Use admin credentials to login
2. **View Requests**: See all repair requests in the admin dashboard
3. **Accept/Decline**: Accept or decline pending requests
4. **Manage Repairs**: Update diagnosis, status, recommendations, and other details
5. **Complete Repairs**: Mark repairs as completed and set release date

## Default Accounts

- **Admin 1**: `admin@example.com` / `password`
- **Admin 2**: `kenn@email.com` / `lark123`
- **User**: `user@example.com` / `password`

## Technologies Used

- **Backend**: Laravel 12
- **Frontend**: Bootstrap 5.3.0 (via CDN)
- **Database**: SQLite (default) / MySQL / PostgreSQL
- **Authentication**: Laravel Session-based Auth

## License

This project is open-sourced software licensed under the MIT license.

## Support

For issues and questions, please open an issue on the GitHub repository.
