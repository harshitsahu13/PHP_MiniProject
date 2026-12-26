# PHP Mini Project - Student Management System

A PHP & MySQL (XAMPP) mini project for student registration, student login/profile viewing, and admin management (view, edit, delete students).

## Features
- **Student Registration** (`index.html` → `add_student.php`)
- **Student Login & Profile** (`students_login.html` → `students_auth.php` → `students_profile.php`)
- **Student Logout** (`student_logout.php`)
- **Admin Login & Dashboard** (`admin_login.html` → `admin_auth.php` → `admin_dashboard.php`)
- **Student Management Table** (`students_datatable.php`, `update_student.php`, `delete_student.php`)
- **Admin Logout** (`admin_logout.php`)

## Requirements
- [XAMPP](https://www.apachefriends.org/) (tested with PHP 8.1 & MariaDB 10.4)

## Setup Instructions (XAMPP)
1. Clone or extract this repository into your XAMPP `htdocs` folder:
   ```text
   C:\xampp\htdocs\PHP_MiniProject
   ```
2. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Create a new database named **`student_mgmt`**.
5. Import both SQL files from the `DB_students_data/` folder into `student_mgmt`:
   - `DB_students_data/students_data.sql`
   - `DB_students_data/admin.sql`
6. Check `db.php` for your local MySQL connection settings:
   - Default host: `localhost`
   - Default user: `root`
   - Default password: `""` (empty)
   - Database: `student_mgmt`
   - If your XAMPP MySQL runs on a custom port (e.g., `3307`), pass it as the 5th argument to `mysqli_connect`.

## Running the Project
- **Student Registration:** `http://localhost/PHP_MiniProject/`
- **Student Login:** `http://localhost/PHP_MiniProject/students_login.html`
- **Admin Login:** `http://localhost/PHP_MiniProject/admin_login.html`

> If your XAMPP Apache runs on a custom port (e.g., `8080`), use `http://localhost:8080/PHP_MiniProject/`.

## Test Credentials (from SQL dump)
- **Admin:** `admin1@gmail.com` / `12345` (or `admin2@gmail.com` / `12345`)
- **Student:** `rahulgupta001@gmail.com` / `Rahul@1234`

## Fixes Included
- Removed stray markdown backticks in `students_auth.php` and `student_logout.php` that caused `headers already sent` errors on login/logout redirects.
- Fixed the broken `student_profile.php` navbar link in `students_profile.php` to point to `students_profile.php`.
- Added missing `DB_students_data/admin.sql` table dump required by `admin_auth.php`.
