# Online Loan Application and Verification Portal

This project is a simple PHP-based loan application and verification system with two modules:
- **User module** for registration, login, loan application, and application tracking.
- **Admin module** for login, reviewing loan applications, approving or rejecting requests.

## Features
- User registration and login
- Loan application submission
- User dashboard with application history
- Admin login and application verification
- MySQL/MariaDB backend using `mysqli`
- Simple frontend using HTML, CSS, and JavaScript

## Folder Structure

```
/online_loan_application_and _verification
  /admin
    dashboard.php
    login.php
    logout.php
    verify.php
  /user
    apply.php
    dashboard.php
    login.php
    logout.php
    register.php
  /css
    style.css
  /js
    script.js
  /includes
    config.php
  database.sql
  index.php
  README.md
```

## Setup Instructions

1. Install PHP and MySQL/MariaDB.
2. Create a database named `loan_portal`.
3. Import the `database.sql` file into the database.
4. Update database credentials in `includes/config.php` if needed.
5. Copy the project to your web server root or run with PHP built-in server:

```bash
php -S localhost:8000
```

6. Open `http://localhost:8000` in your browser.

## Default Admin Credentials

- Username: `admin`
- Password: `admin123`

## Notes

- The project uses sessions to maintain login state.
- The admin module verifies loan applications and records an approval/rejection comment.
- For production deployments, change the default admin password and secure database credentials.
