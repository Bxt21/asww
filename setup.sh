#!/bin/bash

# LARSS Setup Script
# This script automates the initial setup process

echo "========================================="
echo "  LARSS - Laravel Repair System Setup"
echo "========================================="
echo ""

# Check if .env exists
if [ ! -f .env ]; then
    echo "📝 Creating .env file from .env.example..."
    cp .env.example .env
    echo "✅ .env file created"
else
    echo "⚠️  .env file already exists, skipping..."
fi

echo ""
echo "📦 Installing Composer dependencies..."
composer install

echo ""
echo "🔑 Generating application key..."
php artisan key:generate

echo ""
echo "📊 Running database migrations..."
read -p "⚠️  This will create database tables. Continue? (y/n): " -n 1 -r
echo ""
if [[ $REPLY =~ ^[Yy]$ ]]
then
    php artisan migrate
    echo "✅ Migrations completed"
fi

echo ""
echo "========================================="
echo "  Setup Complete!"
echo "========================================="
echo ""
echo "📋 Next Steps:"
echo "1. Update your .env file with database credentials"
echo "2. Create an admin user (see README.md)"
echo "3. Run: php artisan serve"
echo "4. Visit: http://127.0.0.1:8000"
echo ""
echo "📖 For detailed instructions, see README.md"
echo ""
