<?php
/**
 * Path Fixing Script
 * This script updates all PHP files to use the new centralized path system
 */

$rootPath = __DIR__;
$updatedFiles = [];
$errors = [];

// Function to recursively get all PHP files
function getPhpFiles($dir) {
    $files = [];
    $items = scandir($dir);
    
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        
        $path = $dir . '/' . $item;
        
        if (is_dir($path)) {
            // Skip vendor and node_modules directories
            if ($item === 'vendor' || $item === 'node_modules') continue;
            
            $files = array_merge($files, getPhpFiles($path));
        } elseif (pathinfo($path, PATHINFO_EXTENSION) === 'php') {
            $files[] = $path;
        }
    }
    
    return $files;
}

// Function to calculate relative path depth
function getRelativePath($file, $root) {
    $filePath = str_replace('\\', '/', $file);
    $rootPath = str_replace('\\', '/', $root);
    $relativePath = str_replace($rootPath . '/', '', $filePath);
    
    $depth = substr_count($relativePath, '/');
    
    if ($depth === 0) {
        return './';
    }
    
    return str_repeat('../', $depth);
}

// Function to update file paths
function updateFilePaths($file) {
    global $rootPath, $updatedFiles, $errors;
    
    $content = file_get_contents($file);
    $originalContent = $content;
    $updated = false;
    
    // Skip if already using app_config
    if (strpos($content, 'app_config.php') !== false) {
        return false;
    }
    
    // Calculate relative path to config
    $relativePath = getRelativePath($file, $rootPath);
    $configPath = $relativePath . 'config/app_config.php';
    
    // Pattern replacements
    $replacements = [
        // Update require/include statements for config/database.php
        '/require_once\s+__DIR__\s*\.\s*[\'"]\/\.\.\/\.\.\/config\/database\.php[\'"]/i' => "require_once __DIR__ . '/../../config/database.php'",
        '/require_once\s+[\'"]\.\.\/\.\.\/config\/database\.php[\'"]/i' => "require_once __DIR__ . '/../../config/database.php'",
        
        // Update header redirects
        '/header\s*\(\s*[\'"]Location:\s*login\.php[\'"]\s*\)/i' => "redirect(LOGIN_URL)",
        '/header\s*\(\s*[\'"]Location:\s*\/login\.php[\'"]\s*\)/i' => "redirect(LOGIN_URL)",
        '/header\s*\(\s*[\'"]Location:\s*\.\.\/login\.php[\'"]\s*\)/i' => "redirect(LOGIN_URL)",
        '/header\s*\(\s*[\'"]Location:\s*\.\.\/\.\.\/login\.php[\'"]\s*\)/i' => "redirect(LOGIN_URL)",
        
        // Update sidebar includes
        '/include\s+[\'"]\.\.\/\.\.\/includes\/sidebar\.php[\'"]/i' => "includeFile('includes/sidebar.php')",
        '/require_once\s+[\'"]\.\.\/\.\.\/includes\/sidebar\.php[\'"]/i' => "includeFile('includes/sidebar.php')",
        
        // Update theme includes
        '/include\s+[\'"]\.\.\/\.\.\/includes\/theme\.php[\'"]/i' => "includeFile('includes/theme.php')",
        '/require_once\s+[\'"]\.\.\/\.\.\/includes\/theme\.php[\'"]/i' => "includeFile('includes/theme.php')",
        
        // Update asset paths in HTML
        '/href=[\'"]\.\.\/\.\.\/assets\/css\//i' => 'href="<?php echo CSS_URL; ?>/',
        '/src=[\'"]\.\.\/\.\.\/assets\/js\//i' => 'src="<?php echo JS_URL; ?>/',
        '/href=[\'"]assets\/css\//i' => 'href="<?php echo CSS_URL; ?>/',
        '/src=[\'"]assets\/js\//i' => 'src="<?php echo JS_URL; ?>/',
    ];
    
    // Apply replacements
    foreach ($replacements as $pattern => $replacement) {
        $newContent = preg_replace($pattern, $replacement, $content);
        if ($newContent !== $content) {
            $content = $newContent;
            $updated = true;
        }
    }
    
    // Add app_config include at the beginning of the file if needed
    if ($updated && strpos($content, 'app_config.php') === false) {
        // Check if file starts with <?php
        if (strpos($content, '<?php') === 0) {
            // Add after <?php
            $content = str_replace('<?php', "<?php\nrequire_once __DIR__ . '/$configPath';", $content);
        }
    }
    
    // Save the file if updated
    if ($updated && $content !== $originalContent) {
        if (file_put_contents($file, $content)) {
            $updatedFiles[] = str_replace($rootPath . '/', '', $file);
            return true;
        } else {
            $errors[] = "Failed to update: " . str_replace($rootPath . '/', '', $file);
            return false;
        }
    }
    
    return false;
}

// Main execution
echo "Starting path fix process...\n\n";

// Get all PHP files in pages directory
$pagesDir = $rootPath . '/pages';
$phpFiles = getPhpFiles($pagesDir);

echo "Found " . count($phpFiles) . " PHP files in pages directory\n\n";

// Update each file
foreach ($phpFiles as $file) {
    if (updateFilePaths($file)) {
        echo "✓ Updated: " . str_replace($rootPath . '/', '', $file) . "\n";
    }
}

// Update root files
$rootFiles = ['login.php', 'index.php', 'logout.php'];
foreach ($rootFiles as $file) {
    $filePath = $rootPath . '/' . $file;
    if (file_exists($filePath)) {
        if (updateFilePaths($filePath)) {
            echo "✓ Updated: " . $file . "\n";
        }
    }
}

echo "\n" . str_repeat('-', 50) . "\n";
echo "Path fix process completed!\n";
echo "Updated files: " . count($updatedFiles) . "\n";

if (count($errors) > 0) {
    echo "\nErrors encountered:\n";
    foreach ($errors as $error) {
        echo "✗ " . $error . "\n";
    }
}

echo "\nIMPORTANT: Please test your application to ensure all paths are working correctly.\n";
?>
