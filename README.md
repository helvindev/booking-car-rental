# 🚗 Booking Car Rental

This project is a **Laravel-based Booking Car Rental System**. It features cars list, user bookings, scheduled reporting, and background processing using Redis.

---

## 📦 Project Features

- Car listing and rental booking system
- Database seeding with sample data
- Daily booking report generation via artisan command
- Background queue processing using Redis
- Clean code structure using Service Repository Pattern following Laravel 9 best practices

---

## 🛠️ Installation & Setup

Follow the steps below to set up and run the project locally.

---

## System Requirements
- PHP 8.2
- Composer
- MySQL
- Redis
- Laravel 9

---

## Code Quality
- Follows Laravel coding standards
- Modular structure (Service Repository Pattern)
- Code is documented and cleanly written
- Commands and jobs are separated for clarity and scalability

---

## Default Login Credentials (if seeded)
- Email: check field email from mst_users
- Password: default using "password"

---

```bash
### 1. Clone the Repository

git clone https://github.com/helvindev/booking-car-rental.git
cd booking-car-rental

### 2. Install Composer Dependencies
composer install

### 3. Create Environment File
cp .env.example .env

### 4. Generate Application Key
php artisan key:generate

### 5. Run Database Migrations & Seeders
php artisan migrate:fresh --seed

### 6. Running the Application
php artisan serve

### 7. Running Background Queue (Redis)
php artisan queue:work redis

### 8. Generate Daily Booking Report
php artisan report:daily-bookings