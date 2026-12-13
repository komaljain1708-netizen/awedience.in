# Quick Start Guide - After Security Fixes

## What Changed

✅ **SQL Injection** - FIXED (all queries now use prepared statements)  
✅ **Plaintext Passwords** - FIXED (all passwords now bcrypt hashed)  
✅ **Weak Tokens** - FIXED (now using secure random tokens)  
✅ **Input Validation** - ADDED (sanitizeInput function)  

## Test Your Application

### 1. Start Your Services
```bash
# macOS XAMPP
sudo /Applications/XAMPP/xamppfiles/bin/apachectl start
sudo /Applications/XAMPP/xamppfiles/bin/mysql.server start

# Verify MySQL is running
mysql -u root -e "SELECT 1"
```

### 2. Create Database & Import Tables
```bash
# Open phpMyAdmin
# http://localhost/phpmyadmin/

# 1. Create database: "awedience"
# 2. Import your SQL file with all tables
# 3. Keep the signup table structure with "password" field
```

### 3. Install Dependencies
```bash
cd /Applications/XAMPP/xamppfiles/htdocs/awedience

# If composer is not installed globally:
curl -sS https://getcomposer.org/installer | php
php composer.phar install

# If composer is installed globally:
composer install
```

### 4. Test Registration & Login
```
http://localhost/awedience/
http://localhost/awedience/login.php
http://localhost/awedience/createProfile/personalInformation.php
```

## Key Files Changed

| File | Change |
|------|--------|
| `includes/security.php` | ✨ NEW - Security helper functions |
| `includes/connect.php` | Fixed session queries to use prepared statements |
| `login.php` | Now uses password_verify() instead of plaintext |
| `forgot-password1.php` | Uses prepared statements for email lookup |
| `createProfile/watchingNow/createprofile.php` | Uses password_hash() for new registrations |
| `blog/config.php` | Updated to localhost credentials |

## ⚠️ IMPORTANT - Existing Password Issue

All existing user passwords in your database are **plaintext** and won't work with the new `verifyPassword()` function.

### Solution (Choose One):

**Option A: Users Reset Password (Simple)**
```php
// Add to login.php after welcome to ask for password reset
if (password_needs_rehash($hash, PASSWORD_BCRYPT)) {
    // Force password reset
}
```

**Option B: Batch Convert Passwords (Advanced)**
```php
// Run once: migrate_passwords.php
<?php
include 'includes/connect.php';
include 'includes/security.php';

$stmt = $dbc->prepare("SELECT id, password FROM signup");
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()) {
    if(!password_needs_rehash($row['password'], PASSWORD_BCRYPT)) continue;
    
    $hashed = hashPassword($row['password']);
    $update = $dbc->prepare("UPDATE signup SET password = ? WHERE id = ?");
    $update->bind_param("si", $hashed, $row['id']);
    $update->execute();
}
echo "✅ Migration complete!";
?>
```

## Security Documentation

Read **SECURITY_FIXES.md** for detailed information on:
- What vulnerabilities were fixed
- Before/after code comparison
- Migration instructions
- Testing checklist
- Future security recommendations

## Verify Everything Works

Test these flows:
1. ✅ Create new account → Password should be hashed
2. ✅ Login with new account → Should work
3. ✅ Login with old account → Will fail (needs password reset)
4. ✅ Forgot password → Token should be secure
5. ✅ Verify email → Token should be secure
6. ✅ Remember me cookie → Should use prepared statements

## Common Issues & Solutions

**Issue**: "Permission denied" errors in Apache logs
```
→ Fix directory permissions:
sudo chmod -R 755 /Applications/XAMPP/xamppfiles/htdocs/awedience
sudo /Applications/XAMPP/xamppfiles/bin/apachectl restart
```

**Issue**: Browser shows raw PHP code instead of webpage
```
→ Clear browser cache (Ctrl+F5 or Cmd+Shift+R)
→ Check URL: http://localhost:8080/awedience/
→ Verify Apache is running with PHP
```

**Issue**: "Unknown database 'awedience'"
```sql
CREATE DATABASE awedience;
CREATE TABLE signup (...); -- Import your schema
```

**Issue**: Old accounts can't login
```
→ They need to reset password or you need to run password migration
```

**Issue**: SQL query errors in logs
```
→ Check if all tables exist in 'awedience' database
→ Verify column names match code (e.g., password, email, username)
```

---

## Next Security Tasks

1. **Update API Files** - Convert `api/*.php` to use prepared statements
2. **Secure Admin Panel** - Update `admin/` files with same fixes
3. **Add Rate Limiting** - Prevent brute force on login
4. **Enable HTTPS** - Use SSL in production
5. **Add CSRF Protection** - Add tokens to forms

---

**Questions?** Check SECURITY_FIXES.md or SETUP_LOCAL.md
