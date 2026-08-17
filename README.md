# Digital Library 22

BICTE-level academic project built with PHP 8+, MySQL, Bootstrap 5 and JavaScript.

## Technology
- Frontend: HTML5, CSS3, Bootstrap 5, JavaScript
- Backend: PHP 8+ (PDO)
- Database: MySQL/MariaDB
- Local server: XAMPP
- IDE: VS Code

## Main roles
1. Admin
   - Dashboard
   - Manage users/students/librarians
   - Manage books and categories
   - Manage borrowing rules
   - Reports
   - System settings
   - Audit logs
2. Librarian
   - Dashboard
   - Register students
   - Issue/return books
   - Manage reservations
   - Search books
   - Overdue tracking
   - Reports
3. Student
   - Personal dashboard
   - Search/view books
   - Reserve books
   - View borrowed books and due dates
   - Borrowing history
   - Profile

## Installation on XAMPP
1. Install XAMPP and start Apache + MySQL.
2. Copy this folder to `C:\xampp\htdocs\digital_library_22`.
3. Open phpMyAdmin and create/import the database:
   `database/Digital_Library_22.sql`
4. Check `config/config.php` and set DB credentials if required.
5. Visit:
   `http://localhost/Digital_Library_22/`
6. Login with:
   - Admin: `admin@library.local` / `admin123`
   - Librarian: `librarian@library.local` / `librarian123`
   - Student: `student@library.local` / `student123`

Passwords are stored using PHP password_hash().
For a real deployment, change all demo passwords immediately.

## Folder structure
config/       database and app configuration
database/     SQL schema + seed data
includes/     reusable layout/auth helpers
assets/       CSS and JavaScript
admin/        admin pages
librarian/    librarian pages
student/      student pages
actions/      POST actions
index.php     login
logout.php    logout

This project is designed as a clean academic starting point and can be extended with PDF upload/download, email notifications, QR codes and online fine payment.


## Naming convention — Digital Library 22
- Project/XAMPP folder: `Digital_Library_22`
- MySQL database: `digital_library_22`
- PHP connection file: `config/db.php`
- PHP application config: `config/config.php`
- Local URL: `http://localhost/Digital_Library_22/`

All PHP pages use `config/config.php`, which loads the single central
`config/db.php` connection. Do not create a second database connection file.
