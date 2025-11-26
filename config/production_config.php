<?php
/**
 * Production Configuration Override
 * 
 * This file should be edited on the production server to match your production environment.
 * Copy this file to config/production_config.php on your server and update the values.
 */

// Production Database Configuration
// Edit these values on your production server
$production_config = [
    'db_host' => 'localhost',
    'db_name' => 'your_production_db_name',
    'db_user' => 'your_production_db_user',
    'db_pass' => 'your_production_db_password'
];

// This file will be included by database.php
// The database.php file will check if this file exists and use these values

// Production URL Configuration (if your site is in a subdirectory)
// Uncomment and modify if needed:
// define('PRODUCTION_BASE_PATH', '/gym'); // e.g., if your site is at example.com/gym

/**
 * Instructions for deployment:
 * 
 * 1. Upload all files to your web server
 * 2. Edit this file with your production database credentials
 * 3. Import the database schema (schema.sql) to your production database
 * 4. Ensure the following directories have write permissions:
 *    - /uploads (if you have file uploads)
 *    - /logs (if you have logging)
 * 5. Test the application
 * 
 * Security recommendations:
 * - Move the config directory outside of the web root if possible
 * - Set appropriate file permissions (644 for files, 755 for directories)
 * - Enable HTTPS on your production server
 * - Keep database backups regularly
 */
?>
