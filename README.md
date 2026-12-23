# Employee Management System (Laravel)

A simple, MVC-structured Employee Management System built with Laravel 12 and Bootstrap 5.

## Features

- **Admin Authentication**: Login and Logout with session protection (`auth` middleware on all employee and department routes).
- **Department Management**: Separate `departments` table with full CRUD and protection against deleting departments with assigned employees.
- **Employee Management**: Full CRUD (Register, List, View, Edit, Delete) with:
  - Name, Email, Phone Number, Date of Birth, Gender, Address, Profile Photo upload, and Department dropdown populated from the database.
  - Employee list displaying **Name, Phone Number, Age, Date of Birth, and Department Name**.
  - Search by name, email, phone number, or department name, plus department filter and pagination.
- **Validation & Relationships**: FormRequest validation and Eloquent `Department hasMany Employee` / `Employee belongsTo Department` relationships.

## Default Admin Credentials

- **Email**: `admin@admin.com`
- **Password**: `password`

## Setup Instructions

1. **Install dependencies** (if cloned fresh):
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

2. **Database configuration**:
   - **MySQL (default)**: Create a database named `emp_management` (or let Laravel create/use it) and ensure `.env` has:
     `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=emp_management`, `DB_USERNAME=root`, `DB_PASSWORD=`.

3. **Run migrations, seeders, and storage link**:
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

4. **Start the development server**:
   ```bash
   php artisan serve
   ```
   Then open `http://127.0.0.1:8000` in your browser.

5. **Run tests**:
   ```bash
   php artisan test
   ```
