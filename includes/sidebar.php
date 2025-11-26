<div class="sidebar">
    <div class="logo">
        <h2>🏋️ AB System</h2>
    </div>
    
    <nav class="nav-menu">
        <ul>
            <?php if (hasPermission('dashboard')): ?>
            <li><a href="<?php echo DASHBOARD_URL; ?>" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/dashboard') !== false ? 'active' : ''; ?>">
                <span class="icon">📊</span> Dashboard
            </a></li>
            <?php endif; ?>
            
            <?php if (hasPermission('clients')): ?>
            <li><a href="<?php echo CLIENTS_URL; ?>" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/clients') !== false ? 'active' : ''; ?>">
                <span class="icon">👥</span> Clients
            </a></li>
            <?php endif; ?>
            
            <?php if (hasPermission('gym')): ?>
            <li><a href="<?php echo GYM_URL; ?>" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/gym') !== false ? 'active' : ''; ?>">
                <span class="icon">🏋️</span> Gym
            </a></li>
            <?php endif; ?>
            
            <?php if (hasPermission('pos')): ?>
            <li><a href="<?php echo POS_URL; ?>" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/pos') !== false ? 'active' : ''; ?>">
                <span class="icon">🛒</span> POS
            </a></li>
            <?php endif; ?>
            
            <?php if (hasPermission('reports')): ?>
            <li><a href="<?php echo REPORTS_URL; ?>" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/reports') !== false ? 'active' : ''; ?>">
                <span class="icon">📈</span> Reports
            </a></li>
            <?php endif; ?>
            
            <?php if (hasPermission('packages')): ?>
            <li><a href="<?php echo PACKAGES_URL; ?>" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/packages') !== false ? 'active' : ''; ?>">
                <span class="icon">📦</span> Packages & Items
            </a></li>
            <?php endif; ?>
            
            <?php if (hasPermission('social')): ?>
            <li><a href="<?php echo SOCIAL_URL; ?>" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/social') !== false ? 'active' : ''; ?>">
                <span class="icon">💬</span> Social Media
            </a></li>
            <?php endif; ?>
            
            <?php if (hasPermission('settings')): ?>
            <li><a href="<?php echo SETTINGS_URL; ?>" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/settings') !== false ? 'active' : ''; ?>">
                <span class="icon">⚙️</span> Settings
            </a></li>
            <?php endif; ?>
        </ul>
    </nav>
    
    <div class="user-info">
        <p>Welcome, <?php echo $_SESSION['username']; ?></p>
        <a href="<?php echo LOGOUT_URL; ?>" class="btn-logout">Logout</a>
    </div>
</div>
