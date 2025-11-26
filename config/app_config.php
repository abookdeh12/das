<?php
/**
 * Application Configuration File
 * This file handles all path configurations for both local and production environments
 */

// Detect environment (local vs production)
$is_local = (
    $_SERVER['SERVER_NAME'] === 'localhost' || 
    $_SERVER['SERVER_NAME'] === '127.0.0.1' ||
    strpos($_SERVER['SERVER_NAME'], '.local') !== false
);

// Get the base directory dynamically
$script_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$base_path = rtrim($script_dir, '/');

// Remove any subdirectory from base path if we're in a subfolder
if (strpos($base_path, '/pages') !== false) {
    $base_path = substr($base_path, 0, strpos($base_path, '/pages'));
} elseif (strpos($base_path, '/config') !== false) {
    $base_path = substr($base_path, 0, strpos($base_path, '/config'));
} elseif (strpos($base_path, '/includes') !== false) {
    $base_path = substr($base_path, 0, strpos($base_path, '/includes'));
} elseif (strpos($base_path, '/assets') !== false) {
    $base_path = substr($base_path, 0, strpos($base_path, '/assets'));
}

// Ensure base path starts with /
if (empty($base_path)) {
    $base_path = '';
}

// Define base URL
define('BASE_URL', $base_path);

// Define absolute paths
define('ROOT_PATH', dirname(__DIR__));
define('CONFIG_PATH', ROOT_PATH . '/config');
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('PAGES_PATH', ROOT_PATH . '/pages');
define('ASSETS_PATH', ROOT_PATH . '/assets');

// Define URL paths
define('ASSETS_URL', BASE_URL . '/assets');
define('CSS_URL', ASSETS_URL . '/css');
define('JS_URL', ASSETS_URL . '/js');
define('IMAGES_URL', ASSETS_URL . '/images');

// Define page URLs
define('LOGIN_URL', BASE_URL . '/login.php');
define('LOGOUT_URL', BASE_URL . '/logout.php');
define('DASHBOARD_URL', BASE_URL . '/pages/dashboard/');
define('CLIENTS_URL', BASE_URL . '/pages/clients/');
define('ADMIN_URL', BASE_URL . '/pages/admin/');
define('PACKAGES_URL', BASE_URL . '/pages/packages/');
define('REPORTS_URL', BASE_URL . '/pages/reports/');
define('SOCIAL_URL', BASE_URL . '/pages/social/');
define('GYM_URL', BASE_URL . '/pages/gym');
define('POS_URL', BASE_URL . '/pages/pos');
define('SETTINGS_URL', BASE_URL . '/pages/settings');

// Helper function to get correct include path
function getIncludePath($file) {
    $paths = [
        ROOT_PATH . '/' . $file,
        CONFIG_PATH . '/' . $file,
        INCLUDES_PATH . '/' . $file,
        PAGES_PATH . '/' . $file
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            return $path;
        }
    }
    
    // Return the first path if file not found (will trigger error)
    return ROOT_PATH . '/' . $file;
}

// Helper function to generate URL
function url($path = '') {
    if (empty($path)) {
        return BASE_URL;
    }
    
    // Remove leading slash if present
    $path = ltrim($path, '/');
    
    return BASE_URL . '/' . $path;
}

// Helper function to generate asset URL
function asset($path) {
    return ASSETS_URL . '/' . ltrim($path, '/');
}

// Helper function for redirects
function redirect($url, $permanent = false) {
    if (headers_sent()) {
        echo '<script>window.location.href="' . $url . '";</script>';
    } else {
        header('Location: ' . $url, true, $permanent ? 301 : 302);
    }
    exit();
}

// Helper function to include files safely
function includeFile($file) {
    $path = getIncludePath($file);
    if (file_exists($path)) {
        require_once $path;
        return true;
    }
    return false;
}

// Set default timezone
date_default_timezone_set('Asia/Beirut');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
