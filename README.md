# Student Records Management System

A PHP MVC web application for managing student records. It provides a dashboard, searchable student directory, and validated create, edit, and delete operations backed by MySQL or MariaDB.

## Features

- Dashboard displaying total students, male students, female students, and recent records.
- Student directory with search by first, middle, or last name.
- Add, edit, and delete student records.
- Server-side validation for required names, field lengths, sex, and valid, non-future birth dates.
- CSRF protection for form submissions that modify records.
- Prepared database queries and escaped output.
- Friendly handling of missing records and application errors.
- Responsive dark navy and gold interface.

## Technologies

- PHP 8.3
- MySQL or MariaDB
- PDO for database connectivity
- HTML5 and CSS3
- Bootstrap 5.3
- Apache with `mod_rewrite` and `.htaccess` support

## MVC Structure

```text
StudentRecords/
├── app/
│   ├── controllers/
│   │   ├── Home.php
│   │   └── Students.php
│   ├── core/
│   │   ├── App.php
│   │   ├── Autoload.php
│   │   ├── Config.php
│   │   ├── Controller.php
│   │   ├── ControllerError.php
│   │   ├── Database.php
│   │   └── Model.php
│   ├── models/
│   │   └── Student.php
│   └── views/
│       ├── error.php
│       ├── home.php
│       ├── index.php
│       └── students/
│           ├── create.php
│           ├── index.php
│           ├── student-form-fields.php
│           └── update.php
├── css/
│   └── style.css
├── Database/
│   └── school_db.sql
├── public/
│   ├── .htaccess
│   └── index.php
├── .gitignore
├── .env.example
└── README.md
```

`public/index.php` is the front controller. `app/core/App.php` handles application routes, controllers process requests, the `Student` model handles database operations, and views display the interface.

## XAMPP Setup

1. Install XAMPP with PHP and MySQL or MariaDB.
2. Place the project in `C:\xampp\htdocs\StudentRecords`.
3. Open XAMPP Control Panel and start Apache and MySQL.
4. Make sure Apache has `mod_rewrite` enabled and allows `.htaccess` overrides.
5. Open the application:

   `http://localhost/StudentRecords/public/`

Apache must honor the `.htaccess` file inside the `public` directory for clean routes to work.

## Database Setup

The application uses a database named `student_records_db` and a `students` table.

The database schema is provided in `Database/school_db.sql`.

Database connection settings are read from a local `.env` file in the project root.

For a fresh installation:

1. Copy `.env.example` to `.env`.
2. Configure `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS`.
3. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
4. Select Import and import `Database/school_db.sql`.

Example PowerShell command for creating the local environment file:

```powershell
Copy-Item .env.example .env
```

Example local database settings:

```dotenv
DB_HOST=localhost
DB_NAME=student_records_db
DB_USER=root
DB_PASS=
```

The password can remain blank if your local MySQL account has no password.

**Important:** Do not drop, recreate, or reset an existing database containing student records. The `.env` file contains local configuration and must never be committed to GitHub.

The SQL script uses `CREATE DATABASE IF NOT EXISTS` and `CREATE TABLE IF NOT EXISTS`.

## Running the Application

1. Start Apache and MySQL in XAMPP.
2. Confirm that `student_records_db` and its `students` table exist.
3. Confirm that the project-root `.env` file contains the correct database settings.
4. Visit `http://localhost/StudentRecords/public/`.
5. Open Student records to search, add, edit, and delete records.

Bootstrap is loaded through a CDN, so an internet connection is required for the Bootstrap assets.

## Group Members

Add the names of all group members before submission.

1. ______________________________
2. ______________________________
3. ______________________________
4. ______________________________
5. ______________________________

## Project Information

**Project:** Student Records Management System  
**Architecture:** Model-View-Controller (MVC)  
**Backend:** PHP  
**Database:** MySQL  
**Development Environment:** XAMPP