@echo off
REM LARSS Setup Script for Windows
REM This script automates the initial setup process

echo =========================================
echo   LARSS - Laravel Repair System Setup
echo =========================================
echo.

REM Check if .env exists
if not exist .env (
    echo Creating .env file from .env.example...
    copy .env.example .env
    echo .env file created
) else (
    echo .env file already exists, skipping...
)

echo.
echo Installing Composer dependencies...
call composer install

echo.
echo Generating application key...
call php artisan key:generate

echo.
echo Running database migrations...
set /p confirm="This will create database tables. Continue? (y/n): "
if /i "%confirm%"=="y" (
    call php artisan migrate
    echo Migrations completed
)

echo.
echo =========================================
echo   Setup Complete!
echo =========================================
echo.
echo Next Steps:
echo 1. Update your .env file with database credentials
echo 2. Create an admin user (see README.md)
echo 3. Run: php artisan serve
echo 4. Visit: http://127.0.0.1:8000
echo.
echo For detailed instructions, see README.md
echo.
pause
