# Student Management System

A simple Student Management System built using Laravel.

## Setup Instructions

### 1. Install Dependencies

composer install

### 2. Copy Environment File

copy .env.example .env

### 3. Generate Application Key

php artisan key:generate

### 4. Configure Database

Update the following in .env:

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=information_student
DB_USERNAME=root
DB_PASSWORD=

### 5. Run Migrations

php artisan migrate

### 6. Start the Application

php artisan serve

### 7. Open Browser

http://127.0.0.1:8000

## Environment Configuration Checklist

Before running the project, verify:

- DB_CONNECTION
- DB_HOST
- DB_PORT
- DB_DATABASE
- DB_USERNAME
- DB_PASSWORD

are correctly configured in .env