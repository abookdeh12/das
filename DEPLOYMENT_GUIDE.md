# Deployment Guide for AB Gym Management System

## Overview
This guide will help you deploy the AB Gym Management System to a production server. The system has been configured with a professional path management system that works on both local and production environments.

## Pre-Deployment Checklist

### 1. Server Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite enabled
- PDO PHP extension
- Session support enabled

### 2. Files Structure
```
/ab/
├── config/
│   ├── app_config.php (Main configuration)
│   ├── database.php (Database connection)
│   └── production_config.php (Production settings - edit on server)
├── pages/
│   ├── admin/
│   ├── clients/
│   ├── dashboard/
│   ├── packages/
│   ├── reports/
│   └── social/
├── assets/
│   ├── css/
│   └── js/
├── includes/
│   ├── sidebar.php
│   └── theme.php
├── .htaccess (URL routing)
├── index.php (Entry point)
├── login.php
└── schema.sql (Database structure)
```

## Deployment Steps

### Step 1: Prepare Files for Upload

1. **DO NOT upload** the following files to production:
   - `fix_paths.php`
   - `SETUP_XAMPP.md`
   - `install_xampp.php`
   - Any `.ps1` files
   - Development/test files

2. **Ensure** these files are included:
   - All files in `/config/`
   - All files in `/pages/`
   - All files in `/assets/`
   - All files in `/includes/`
   - `.htaccess`
   - `index.php`
   - `login.php`
   - `logout.php`
   - `schema.sql`

### Step 2: Upload Files to Server

1. Connect to your server via FTP/SFTP
2. Upload all files to your web directory (e.g., `public_html` or `www`)
3. Maintain the directory structure exactly as it is

### Step 3: Configure Database

1. **Create a MySQL database** on your server
2. **Import the database schema**:
   ```sql
   mysql -u your_username -p your_database < schema.sql
   ```
   Or use phpMyAdmin to import `schema.sql`

3. **Edit production configuration**:
   - Open `/config/production_config.php` on the server
   - Update with your database credentials:
   ```php
   $production_config = [
       'db_host' => 'localhost',  // Usually localhost
       'db_name' => 'your_db_name',
       'db_user' => 'your_db_user',
       'db_pass' => 'your_db_password'
   ];
   ```

### Step 4: Set Permissions

Set appropriate permissions for security:

```bash
# Set directory permissions
find /path/to/your/site -type d -exec chmod 755 {} \;

# Set file permissions
find /path/to/your/site -type f -exec chmod 644 {} \;

# Make sure .htaccess is readable
chmod 644 .htaccess
```

### Step 5: Configure Apache (if needed)

Ensure your Apache configuration allows `.htaccess` overrides:

```apache
<Directory /path/to/your/site>
    AllowOverride All
    Require all granted
</Directory>
```

### Step 6: Test the Application

1. Navigate to your website URL
2. You should be redirected to the login page
3. Create an admin user by running this SQL:
   ```sql
   INSERT INTO users (username, password, role) VALUES 
   ('admin', '$2y$10$YourHashedPasswordHere', 'admin');
   ```
   
   To generate a password hash, create a temporary PHP file:
   ```php
   <?php echo password_hash('your_password', PASSWORD_DEFAULT); ?>
   ```

### Step 7: Security Hardening

1. **Remove installation files** if any exist
2. **Protect sensitive directories**:
   - The `.htaccess` file already blocks direct access to `/config/` and `/includes/`
3. **Enable HTTPS** on your server
4. **Regular backups**: Set up automated database and file backups

## Troubleshooting

### Issue: 404 Errors on all pages
**Solution**: Ensure mod_rewrite is enabled and `.htaccess` is being read

### Issue: Database connection failed
**Solution**: 
1. Verify credentials in `/config/production_config.php`
2. Check if MySQL service is running
3. Verify database exists and user has permissions

### Issue: Blank white page
**Solution**: 
1. Check PHP error logs
2. Enable error reporting temporarily:
   ```php
   ini_set('display_errors', 1);
   error_reporting(E_ALL);
   ```

### Issue: CSS/JS not loading
**Solution**: 
1. Check browser console for 404 errors
2. Verify `/assets/` directory was uploaded
3. Check if paths in `app_config.php` are correct

### Issue: Login redirects don't work
**Solution**: 
1. Ensure sessions are enabled on server
2. Check if session save path is writable
3. Verify `app_config.php` is being included

## Path Configuration

The system automatically detects whether it's running on localhost or production and adjusts paths accordingly. The main configuration file `/config/app_config.php` handles:

- Dynamic base URL detection
- Automatic path resolution
- URL generation helpers
- Redirect functions

No manual path changes are needed when moving from development to production!

## Subdirectory Installation

If installing in a subdirectory (e.g., `example.com/gym/`):

1. Upload files to the subdirectory
2. The system will automatically detect the subdirectory
3. No configuration changes needed!

## Support Files

- `schema.sql` - Database structure
- `README.md` - General documentation
- `DEPLOYMENT_GUIDE.md` - This file

## Final Checklist

- [ ] All files uploaded
- [ ] Database created and schema imported
- [ ] Production config updated with database credentials
- [ ] Admin user created
- [ ] Login tested successfully
- [ ] All pages accessible
- [ ] HTTPS enabled
- [ ] Backup system configured
- [ ] Installation files removed

## Need Help?

If you encounter issues:
1. Check server error logs
2. Verify all steps were followed
3. Ensure server meets all requirements
4. Test with a simple PHP info file to verify PHP is working

Good luck with your deployment!
