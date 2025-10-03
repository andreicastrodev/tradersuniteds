# Tradersunited - Laravel Project

## Setup Instructions

Follow these steps after cloning the repository:

### 1. Navigate to the project folder

cd tru-international

### 2. Install PHP dependencies
composer -V
composer install

### 3. Install Node.js dependencies
npm install

### 4. Clear Laravel caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

### 5. Run the application
cd ../www
php -S localhost:8000
