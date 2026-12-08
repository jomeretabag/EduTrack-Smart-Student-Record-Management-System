# EduTrack: Smart Student Record Management System

EduTrack is a responsive web-based student information management system for organizing and maintaining student records in schools and colleges.

## Project Background

School administrators often manage student information across separate spreadsheets or paper records. EduTrack provides a centralized, structured database and an easy-to-use dashboard for registration, searching, updating, viewing, and deletion of student records.

## Objectives

- Centralize student information in MySQL.
- Provide complete student record CRUD operations.
- Allow administrators to search and filter records efficiently.
- Present registration statistics through a responsive dashboard.
- Apply server-side validation, CSRF protection, and secure PDO database access.

## System Features

- Dynamic dashboard totals for all, male, and female students
- Registration overview for the latest six months
- Recently registered student list
- Student record creation and server-side validation
- Student profile page
- Student record editing
- POST-based record deletion with confirmation
- Search by first name, middle name, last name, or student ID
- Filter by sex
- Pagination
- Flash notifications
- Responsive desktop, tablet, and mobile interface

## Technologies

- PHP 8.2 or 8.3
- MySQL or MariaDB
- PDO
- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- Font Awesome
- Apache / XAMPP
- Custom PHP MVC architecture

## MVC Architecture

- `app/core/` contains routing, autoloading, configuration, controller support, database connection, and base model behavior.
- `app/controllers/` processes HTTP requests and validation.
- `app/models/` performs PDO database operations.
- `app/views/` contains the layouts and student interface.
- `public/` is the Apache-facing directory containing the front controller and assets.
- `database/` contains the SQL database export.

## Database Structure

Database: `edutrack_db`

Main table: `students`

| Column | Type | Description |
|---|---|---|
| id | BIGINT UNSIGNED, AUTO_INCREMENT | Unique student ID |
| first_name | VARCHAR(100), NOT NULL | Student first name |
| middle_name | VARCHAR(100), NULL | Student middle name |
| last_name | VARCHAR(100), NOT NULL | Student last name |
| suffix | VARCHAR(20), NULL | Optional suffix |
| sex | ENUM('Male','Female') | Student sex |
| birth_day | DATE, NOT NULL | Student birth date |
| created_at | TIMESTAMP | Registration timestamp |
| updated_at | TIMESTAMP | Last update timestamp |

## Project Structure

```text
app/
  controllers/
  core/
  models/
  views/
    layouts/
    students/
database/
public/
  assets/
    css/
    js/
    images/
  .htaccess
  index.php
.gitignore
index.php
README.md
```

## XAMPP Installation

1. Install XAMPP with Apache and MySQL/MariaDB.
2. Copy this project folder into `C:\xampp\htdocs\`.
3. Open XAMPP Control Panel and start Apache and MySQL.
4. Open `http://localhost/phpmyadmin`.
5. Import `database/edutrack_db.sql`.
6. Confirm the MySQL credentials in `app/core/Config.php`:
   - Host: `localhost`
   - Port: `3307` (matching the current XAMPP MySQL configuration in `C:\xampp\mysql\bin\my.ini`)
   - Database: `edutrack_db`
   - Username: `root`
   - Password: empty

## Running the Application

Open:

```text
http://localhost/EduTrack Smart Student Record Management System/public/
```

You may also open the project root:

```text
http://localhost/EduTrack Smart Student Record Management System/
```

The root entry file redirects to `public/`.

## Apache Configuration

Apache URL rewriting is configured in `public/.htaccess`. The project should run under XAMPP with `mod_rewrite` enabled. If mod_rewrite is disabled, enable it in `C:\xampp\apache\conf\httpd.conf` by removing the comment marker from `LoadModule rewrite_module modules/mod_rewrite.so`, then restart Apache.

## Testing Procedure

1. Start Apache and MySQL.
2. Import `database/edutrack_db.sql`.
3. Open the dashboard and confirm dynamic totals.
4. Register a valid student.
5. Submit an incomplete or future-dated form and confirm validation.
6. Search by name and student ID.
7. Filter by Male or Female.
8. Open a student profile.
9. Edit and save a student record.
10. Delete a record and confirm the browser confirmation dialog.
11. Test navigation and pagination.
12. Resize the browser to mobile and tablet widths.
13. Confirm that direct routes work in the browser.

## Security

- Prepared statements protect PDO queries.
- Student identifiers are validated before database operations.
- Form submissions are protected with CSRF tokens.
- Record deletion requires POST and CSRF validation.
- Dynamic output is escaped with `htmlspecialchars()`.
- Session cookies use HTTP-only and SameSite settings.
- Database credentials are centralized in `app/core/Config.php`.

## Group Members

Replace these placeholders with the actual final project members before submission:

- Member 1
- Member 2
- Member 3
- Member 4
- Member 5

## Future Enhancements

- Administrator login and role-based access
- CSV or PDF report exports
- Student photo uploads
- Audit logs for record changes
- Advanced class and course management
- Email notifications
