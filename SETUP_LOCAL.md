# Awedience - Local Development Setup Guide

## Prerequisites
- XAMPP (or MySQL + PHP installed separately)
- MySQL Server running
- Composer installed

## Setup Steps

### 1. Start XAMPP Services
```bash
# On macOS/Linux
sudo /Applications/XAMPP/xamppfiles/bin/apachectl start
sudo /Applications/XAMPP/xamppfiles/bin/mysql.server start

# Or use XAMPP Control Panel GUI
```

### 2. Create Database
Open phpMyAdmin at `http://localhost/phpmyadmin/` and:
1. Click "New" to create a new database
2. Database name: **`awedience`**
3. Collation: **`utf8_general_ci`**
4. Click "Create"

### 3. Import Database Tables
You said tables are already connected. If you have a SQL dump file:
1. Go to phpMyAdmin → Select `awedience` database
2. Click "Import"
3. Select your SQL file and click "Go"

If no SQL file exists, create the main table:
```sql
-- Inside phpMyAdmin, paste and execute this:
CREATE TABLE signup (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone_number VARCHAR(20),
    remember_token VARCHAR(255),
    delete_status INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 4. Update Database Credentials (Already Done)
The configuration files have been updated to use localhost defaults:
- Database: `awedience`
- Username: `root`
- Password: `` (empty - XAMPP default)

**If your MySQL credentials are different**, edit:
- `/includes/connect.php` (Lines 6-7)
- `/blog/config.php` (Lines 7-8)

### 5. Install Dependencies
```bash
cd /Applications/XAMPP/xamppfiles/htdocs/awedience
composer install
```

### 6. Access Your Application
```
http://localhost/awedience/
http://localhost/awedience/home.php
http://localhost/awedience/login.php
```

### 7. Verify Installation
- ✅ Homepage loads without database errors
- ✅ Blog pages load (no missing config.php errors)
- ✅ Images load from relative paths (not awedience.in)

---

## Troubleshooting

### "Access denied for user 'root'@'localhost'"
→ Update credentials in connect.php and blog/config.php

### "Unknown database 'awedience'"
→ Create the database in phpMyAdmin as shown in Step 2

### "Failed to open stream" errors
→ Ensure all PHP files have correct include paths (uses relative paths)

### "Cannot load images from awedience.in"
→ Already fixed! URLs now use `http://localhost/awedience/` dynamically

---

## Security Recommendations (IMPORTANT!)

⚠️ **Critical Issues Found:**

1. **SQL Injection Vulnerabilities** - Files using direct SQL
   - Locations: login.php, various API files
   - Solution: Use prepared statements with `mysqli_prepare()` and `bind_param()`

2. **Password Storage** - Passwords stored as plaintext
   - Solution: Use `password_hash()` and `password_verify()`

3. **Database Credentials** - Exposed in files
   - Solution: Use environment variables (.env file)

---

## Next Steps
1. Test login functionality
2. Create test user account
3. Fix SQL injection vulnerabilities
4. Implement proper password hashing
5. Add input validation

---

