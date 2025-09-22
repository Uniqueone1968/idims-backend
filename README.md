# Laravel Project - README

## Project Overview
This is a Laravel API project that provides user authentication, CRUD operations for users, customers, opportunities, tasks, and other related resources. It uses **Laravel Sanctum** for API authentication and supports SPA or token-based requests.

---

## Requirements
- PHP >= 8.1  
- Composer  
- Node.js >= 18  
- NPM  
- MySQL / MariaDB (or your preferred database)  
- Laragon / XAMPP / Valet (optional)

---

## Setup Instructions

### 1. Clone the Repository
```bash
git clone https://github.com/Uniqueone1968/idims-backend.git
cd idims-backend

### 2. Write below commands one by one
composer install
cp .env.example .env

### 3. Update environment variables
APP_NAME=Laravel
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=secret

SANCTUM_STATEFUL_DOMAINS=localhost:5173

### 4. Generate App Key
php artisan key:generate

### 5. Run migration
php artisan migrate

### 6. Run seeder
php artisan db:seed

php artisan serve


