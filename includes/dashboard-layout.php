<?php
// 🏆 Universal Dashboard Layout Component
// This ensures perfect consistency across ALL dashboard pages

$pageTitle = isset($pageTitle) ? $pageTitle : 'Dashboard';
require_once __DIR__ . '/../config/config.php';

// Check authentication
if (!isLoggedIn()) {
    redirect('/auth/login.php');
}

$user = getCurrentUser();

// Redirect admin users to admin dashboard if they're on user pages
if (isAdmin() && strpos($_SERVER['REQUEST_URI'], '/user/') !== false) {
    redirect('/admin/dashboard.php');
}

// Redirect regular users to user dashboard if they're on admin pages
if (!isAdmin() && strpos($_SERVER['REQUEST_URI'], '/admin/') !== false) {
    redirect('/user/dashboard.php');
}

require_once __DIR__ . '/header.php';
?>

<style>
/* 🏆 Universal Dashboard Layout Styles */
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

.universal-dashboard-container {
    display: flex;
    min-height: calc(100vh - 120px);
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
}

.universal-main-content {
    flex: 1;
    padding: 3rem;
    background: transparent;
    overflow-y: auto;
}

/* Content Cards */
.content-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-xl);
    border: 2px solid var(--glass-border);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    overflow: hidden;
    position: relative;
    transition: all var(--transition-normal);
    margin-bottom: 2rem;
}

.content-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--primary-gradient);
    z-index: 1;
}

.content-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-2xl);
}

.card-header {
    padding: 2rem 2rem 1.5rem;
    border-bottom: 1px solid rgba(226, 232, 240, 0.5);
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
    position: relative;
}

.card-header h1 {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0 0 0.5rem 0;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.card-header p {
    color: var(--text-secondary);
    font-size: 1rem;
    margin: 0;
}

.card-content {
    padding: 2rem;
    position: relative;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .universal-dashboard-container {
        flex-direction: column;
    }
    
    .universal-main-content {
        padding: 1rem;
    }
    
    .content-card {
        margin-bottom: 1rem;
    }
    
    .card-header {
        padding: 1.5rem;
    }
    
    .card-content {
        padding: 1.5rem;
    }
}
</style>

<div class="universal-dashboard-container">
    <!-- Universal Sidebar -->
    <?php include __DIR__ . '/sidebar.php'; ?>
    
    <!-- Main Content Area -->
    <div class="universal-main-content">
        <?php
        // Content will be included here by individual pages
        if (isset($content)) {
            echo $content;
        }
        ?>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
