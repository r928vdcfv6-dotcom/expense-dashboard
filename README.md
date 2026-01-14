# Expense Dashboard

Simple Expense Management System.

## Requirements
- PHP 8+
- MySQL / MariaDB

## Quick start
1. Create the database and import sample data:

   mysql -u root -p < sql/expense_system.sql

2. Copy the sample config and set credentials:

   cp config/db.example.php config/db.php
   # Edit config/db.php with your DB credentials

3. Start the PHP dev server:

   cd /path/to/expense-dashboard
   php -S 127.0.0.1:8000

4. Open the app:

   http://127.0.0.1:8000/

### Default admin credentials
- Username: `admin`
- Password: `admin123`

---

Note: `config/db.php` is excluded from version control. Use `config/db.example.php` as a template to create your local config.
