<?php
// 🏆 Universal Sidebar Component - Award-Winning Design System
// This ensures perfect consistency across ALL dashboard pages

// Determine if user is admin or regular user
$isAdmin = isAdmin();
$currentPage = basename($_SERVER['PHP_SELF']);

// Get current user info
$user = getCurrentUser();
?>

<style>
/* 🏆 Award-Winning Universal Sidebar Styles */
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    --secondary-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 50%, #10b981 100%);
    --accent-gradient: linear-gradient(135deg, #f59e0b 0%, #ef4444 50%, #ec4899 100%);
    --premium-gradient: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4c1d95 100%);
    --glass-bg: rgba(255, 255, 255, 0.1);
    --glass-border: rgba(255, 255, 255, 0.2);
    --surface: #ffffff;
    --surface-elevated: #f8fafc;
    --text-primary: #0f172a;
    --text-secondary: #475569;
    --border: #e2e8f0;
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    --shadow-glow: 0 0 20px rgba(59, 130, 246, 0.3);
    --radius-xl: 1rem;
    --radius-2xl: 1.5rem;
    --transition-normal: 300ms cubic-bezier(0.4, 0, 0.2, 1);
}

.universal-sidebar {
    width: 280px;
    background: var(--premium-gradient);
    color: white;
    padding: 0;
    min-height: 100vh;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-xl);
}

.universal-sidebar::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 20%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.1) 0%, transparent 50%);
    z-index: 0;
}

.universal-sidebar > * {
    position: relative;
    z-index: 1;
}

.sidebar-logo {
    text-align: center;
    padding: 2rem 1.5rem 1.5rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar-logo img {
    height: 50px;
    width: auto;
}

.sidebar-header {
    padding: 2rem 1.5rem;
    text-align: center;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.user-avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: var(--accent-gradient);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 28px;
    font-weight: 700;
    margin: 0 auto 1rem;
    box-shadow: var(--shadow-lg);
}

.sidebar-header h4 {
    font-size: 1.25rem;
    font-weight: 700;
    color: white;
    margin: 0 0 0.25rem 0;
}

.sidebar-header p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.875rem;
    margin: 0;
}

.nav-section {
    padding: 0;
    margin-bottom: 0;
}

.nav-section-title {
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 0.75rem;
    font-weight: 700;
    padding: 1.5rem 1.5rem 0.5rem;
}

.sidebar-nav {
    list-style: none;
    padding: 0 1rem 1rem;
    margin: 0;
}

.sidebar-nav li {
    margin-bottom: 0.25rem;
}

.sidebar-nav a {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.5rem;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: all var(--transition-normal);
    border-radius: var(--radius-lg);
    margin: 0;
    font-weight: 500;
    position: relative;
    overflow: hidden;
    font-size: 0.875rem;
}

.sidebar-nav a::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
    transition: left 0.6s ease;
}

.sidebar-nav a:hover::before {
    left: 100%;
}

.sidebar-nav a:hover,
.sidebar-nav a.active {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    transform: translateX(8px);
    box-shadow: var(--shadow-lg);
}

.nav-icon {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .universal-sidebar {
        width: 100%;
        min-height: auto;
    }
    
    .sidebar-nav {
        display: flex;
        overflow-x: auto;
        padding: 0 1rem;
    }
    
    .sidebar-nav li {
        margin-right: 1rem;
        margin-bottom: 0;
        flex-shrink: 0;
    }
}
</style>

<div class="universal-sidebar">
    <!-- Logo Section -->
    <div class="sidebar-logo">
        <a href="<?php echo SITE_URL; ?>">
            <img src="<?php echo ASSETS_PATH; ?>/logo-tranparent.png" alt="<?php echo SITE_NAME; ?>">
        </a>
    </div>
    
    <!-- User Header -->
    <div class="sidebar-header">
        <div class="user-avatar">
            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
        </div>
        <h4><?php echo htmlspecialchars($user['name']); ?></h4>
        <p><?php echo $isAdmin ? 'Administrator' : 'Student'; ?></p>
    </div>
    
    <?php if ($isAdmin): ?>
        <!-- Admin Navigation -->
        <div class="nav-section">
            <div class="nav-section-title">Administration</div>
            <ul class="sidebar-nav">
                <li><a href="<?php echo SITE_URL; ?>/admin/dashboard.php" <?php echo ($currentPage == 'dashboard.php') ? 'class="active"' : ''; ?>>
                    <span class="nav-icon">📊</span> Dashboard
                </a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/users.php" <?php echo ($currentPage == 'users.php') ? 'class="active"' : ''; ?>>
                    <span class="nav-icon">👥</span> Users
                </a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/orders.php" <?php echo ($currentPage == 'orders.php') ? 'class="active"' : ''; ?>>
                    <span class="nav-icon">🛒</span> Orders
                </a></li>
                <li><a href="<?php echo SITE_URL; ?>/admin/messages.php" <?php echo ($currentPage == 'messages.php') ? 'class="active"' : ''; ?>>
                    <span class="nav-icon">💬</span> Messages
                </a></li>
            </ul>
        </div>
        
    <?php else: ?>
        <!-- User Navigation -->
        <div class="nav-section">
            <div class="nav-section-title">Main</div>
            <ul class="sidebar-nav">
                <li><a href="<?php echo SITE_URL; ?>/user/dashboard.php" <?php echo ($currentPage == 'dashboard.php') ? 'class="active"' : ''; ?>>
                    <span class="nav-icon">📊</span> Dashboard
                </a></li>
                <li><a href="<?php echo SITE_URL; ?>/user/profile.php" <?php echo ($currentPage == 'profile.php') ? 'class="active"' : ''; ?>>
                    <span class="nav-icon">👤</span> My Profile
                </a></li>
                <li><a href="<?php echo SITE_URL; ?>/user/courses.php" <?php echo ($currentPage == 'courses.php') ? 'class="active"' : ''; ?>>
                    <span class="nav-icon">📚</span> My Courses
                </a></li>
                <li><a href="<?php echo SITE_URL; ?>/user/orders.php" <?php echo ($currentPage == 'orders.php') ? 'class="active"' : ''; ?>>
                    <span class="nav-icon">🛒</span> Orders
                </a></li>
            </ul>
        </div>
        
        <div class="nav-section">
            <div class="nav-section-title">Business</div>
            <ul class="sidebar-nav">
                <li><a href="<?php echo SITE_URL; ?>/user/affiliate.php" <?php echo ($currentPage == 'affiliate.php') ? 'class="active"' : ''; ?>>
                    <span class="nav-icon">🔗</span> Affiliate Link
                </a></li>
                <li><a href="<?php echo SITE_URL; ?>/user/earning-target.php" <?php echo ($currentPage == 'earning-target.php') ? 'class="active"' : ''; ?>>
                    <span class="nav-icon">🎯</span> Earning Target
                </a></li>
                <li><a href="<?php echo SITE_URL; ?>/user/leaderboard.php" <?php echo ($currentPage == 'leaderboard.php') ? 'class="active"' : ''; ?>>
                    <span class="nav-icon">🏆</span> Leaderboard
                </a></li>
                <li><a href="<?php echo SITE_URL; ?>/user/reports.php" <?php echo ($currentPage == 'reports.php') ? 'class="active"' : ''; ?>>
                    <span class="nav-icon">📊</span> Reports
                </a></li>
            </ul>
        </div>
        
        <div class="nav-section">
            <div class="nav-section-title">Growth</div>
            <ul class="sidebar-nav">
                <li><a href="<?php echo SITE_URL; ?>/user/upgrade.php" <?php echo ($currentPage == 'upgrade.php') ? 'class="active"' : ''; ?>>
                    <span class="nav-icon">⬆️</span> Upgrade
                </a></li>
            </ul>
        </div>
    <?php endif; ?>
    
    <!-- Support & Logout -->
    <div class="nav-section">
        <div class="nav-section-title">Support</div>
        <ul class="sidebar-nav">
            <li><a href="<?php echo SITE_URL; ?>/pages/contact.php">
                <span class="nav-icon">💬</span> Support
            </a></li>
            <li><a href="<?php echo SITE_URL; ?>/auth/logout.php">
                <span class="nav-icon">🚪</span> Logout
            </a></li>
        </ul>
    </div>
</div>
