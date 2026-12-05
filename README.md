# Student Records Management System

A PHP MVC web application for managing student records. It provides a dashboard, searchable student directory, and validated create, edit, and delete workflows backed by MySQL or MariaDB.

## Features

- Dashboard with the total number of students and recently added records.
- Student directory with search by first, middle, or last name.
- Add, edit, and delete student records.
- Server-side validation for required names, field lengths, sex, and valid, non-future birth dates.
- CSRF protection for changes made through forms.
- Prepared database queries, escaped output, and friendly handling of missing records and application errors.
- Responsive dark navy and gold interface.

## Technologies

- PHP 8.1 or later
- MySQL or MariaDB with PDO MySQL
- HTML5 and CSS3
- Bootstrap 5.3 (loaded from a CDN)
- Apache `mod_rewrite` and `.htaccess` support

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
├── .env
└── .env.example
```

`public/index.php` is the front controller. `app/core/App.php` dispatches routes to controllers, controllers use the `Student` model for database operations, and views render the interface.

## XAMPP Setup

1. Install XAMPP with PHP 8+ and MySQL or MariaDB.
2. Place this project directly in `C:\xampp\htdocs\StudentRecords`.
3. In the XAMPP Control Panel, start **Apache** and **MySQL**.
4. Ensure Apache has `mod_rewrite` enabled and permits `.htaccess` overrides (`AllowOverride All`) for the project directory.
5. Open the application at:

   `http://localhost/StudentRecords/public/`

Apache must be configured to honor the `.htaccess` file inside the `public` directory for clean application routes to work.

## Database Setup

The application expects a database named `student_records_db` and a `students` table with the schema in [`Database/school_db.sql`](Database/school_db.sql).

Database connection settings are read from a local `.env` file in the project root. This file is ignored by Git and must not be committed.

For a fresh local setup, copy `.env.example` to `.env` and set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` to match your local MySQL or MariaDB account.

Example:

```powershell
Copy-Item .env.example .env
```

The password may be left blank when the local account has no password. Never put real passwords in `.env.example` or commit `.env`.

If the database and table already exist, leave them in place; **do not drop, recreate, or reset them**. For a fresh local installation, open phpMyAdmin at `http://localhost/phpmyadmin/`, select **Import**, and import `Database/school_db.sql`.

The SQL uses `CREATE DATABASE IF NOT EXISTS` and `CREATE TABLE IF NOT EXISTS`; it does not drop existing tables.

For command-line setup on a fresh installation, from **Command Prompt (CMD)** run:

```cmd
C:\xampp\mysql\bin\mysql.exe --user=YOUR_DB_USER --password < C:\xampp\htdocs\StudentRecords\Database\school_db.sql
```

Do not import or alter the database just to launch an installation where the required database and table already exist.

## Running the Application

1. Start Apache and MySQL in XAMPP.
2. Confirm `student_records_db` and its `students` table exist.
3. Ensure the project-root `.env` contains your local database connection settings.
4. Visit `http://localhost/StudentRecords/public/` and use **Student records** to search and manage entries.
5. Bootstrap assets are served by jsDelivr, so an internet connection is needed to load Bootstrap from the CDN.

## Group Members

Add your group members' names before submission:

1. ______________________________
2. ______________________________
3. ______________________________
4. ______________________________