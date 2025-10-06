<?php
require_once __DIR__ . '/../config/config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('/auth/login.php');
}

// Redirect admin to admin dashboard
if (isAdmin()) {
    redirect('/admin/dashboard.php');
}

$user = getCurrentUser();

// Fetch user's enrollments
$enrollments = fetchResults(
    "SELECT e.*, c.name as course_name, c.short_description, c.price, o.created_at as enrolled_date 
     FROM enrollments e 
     JOIN courses c ON e.course_id = c.id 
     JOIN orders o ON e.order_id = o.id 
     WHERE e.user_id = ? 
     ORDER BY e.enrolled_at DESC",
    [$user['id']],
    'i'
);

// Fetch earnings data
$todayEarning = fetchSingle(
    "SELECT COALESCE(SUM(amount * 0.1), 0) as earning FROM orders WHERE user_id = ? AND status = 'paid' AND DATE(created_at) = CURDATE()",
    [$user['id']],
    'i'
);

$weeklyEarning = fetchSingle(
    "SELECT COALESCE(SUM(amount * 0.1), 0) as earning FROM orders WHERE user_id = ? AND status = 'paid' AND WEEK(created_at) = WEEK(CURDATE())",
    [$user['id']],
    'i'
);

$monthlyEarning = fetchSingle(
    "SELECT COALESCE(SUM(amount * 0.1), 0) as earning FROM orders WHERE user_id = ? AND status = 'paid' AND MONTH(created_at) = MONTH(CURDATE())",
    [$user['id']],
    'i'
);

$allTimeEarning = fetchSingle(
    "SELECT COALESCE(SUM(amount * 0.1), 0) as earning FROM orders WHERE user_id = ? AND status = 'paid'",
    [$user['id']],
    'i'
);

// Fetch 7 days sales data for graph
$salesData = fetchResults(
    "SELECT DATE(created_at) as date, COALESCE(SUM(amount * 0.1), 0) as earning 
     FROM orders 
     WHERE user_id = ? AND status = 'paid' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
     GROUP BY DATE(created_at)
     ORDER BY date ASC",
    [$user['id']],
    'i'
);

// Fetch recent orders
$orders = fetchResults(
    "SELECT o.*, c.name as course_name 
     FROM orders o 
     JOIN courses c ON o.course_id = c.id 
     WHERE o.user_id = ? 
     ORDER BY o.created_at DESC 
     LIMIT 5",
    [$user['id']],
    'i'
);

$pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
    /* 🏆 Award-Winning Design System - User Dashboard */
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
    
    .dashboard-container {
        display: flex;
        min-height: calc(100vh - 120px);
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }
    
    .sidebar {
        width: 280px;
        background: var(--premium-gradient);
        color: white;
        padding: 0;
        min-height: 100vh;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-xl);
    }
    
    .sidebar::before {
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
    
    .sidebar > * {
        position: relative;
        z-index: 1;
    }
    
    .sidebar-logo {
        text-align: center;
        padding: 2rem;
        border-bottom: 2px solid rgba(255, 255, 255, 0.1);
    }
    
    .sidebar-logo img {
        height: 40px;
        width: auto;
    }
    
    .top-header {
        background: white;
        padding: 1rem 2rem;
        border-bottom: 1px solid var(--border-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 100;
    }
    
    .header-title h1 {
        font-size: 24px;
        margin-bottom: 0.25rem;
    }
    
    .header-title p {
        color: var(--text-light);
        font-size: 14px;
        margin: 0;
    }
    
    .profile-dropdown {
        position: relative;
    }
    
    .profile-trigger {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.5rem 1rem;
        background: var(--card-bg);
        border: 1px solid var(--border-light);
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .profile-trigger:hover {
        background: white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    .profile-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 14px;
        font-weight: 600;
    }
    
    .profile-info {
        display: flex;
        flex-direction: column;
    }
    
    .profile-name {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .profile-role {
        font-size: 12px;
        color: var(--text-light);
    }
    
    .dropdown-arrow {
        font-size: 12px;
        color: var(--text-light);
        transition: transform 0.3s ease;
    }
    
    .profile-dropdown.active .dropdown-arrow {
        transform: rotate(180deg);
    }
    
    .dropdown-menu {
        position: absolute;
        top: 100%;
        right: 0;
        background: white;
        border: 1px solid var(--border-light);
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        min-width: 200px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 1000;
        margin-top: 0.5rem;
    }
    
    .profile-dropdown.active .dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    
    .dropdown-menu a {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        color: var(--text-dark);
        text-decoration: none;
        transition: background 0.3s ease;
        font-size: 14px;
    }
    
    .dropdown-menu a:hover {
        background: var(--card-bg);
    }
    
    .dropdown-menu a:first-child {
        border-radius: 12px 12px 0 0;
    }
    
    .dropdown-menu a:last-child {
        border-radius: 0 0 12px 12px;
        color: #dc2626;
    }
    
    .dropdown-divider {
        height: 1px;
        background: var(--border-light);
        margin: 0.5rem 0;
    }
    
    .sidebar-nav {
        list-style: none;
        padding: 1.5rem 0;
    }
    
    .sidebar-nav li {
        margin-bottom: 0.25rem;
    }
    
    .nav-section {
        padding: 0 1rem;
        margin-bottom: 1rem;
    }
    
    .nav-section-title {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 0.75rem;
        font-weight: 700;
        padding-left: 1.5rem;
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
        margin: 0 1rem;
        font-weight: 500;
        position: relative;
        overflow: hidden;
        font-size: 0.875rem;
    }
    
    .sidebar-nav a .nav-icon {
        width: 16px;
        height: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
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
    
    .main-content {
        flex: 1;
        background: var(--card-bg);
    }
    
    .content-wrapper {
        padding: 2rem;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        border: 2px solid transparent;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(59, 130, 246, 0.2);
        border-color: rgba(59, 130, 246, 0.3);
    }
    
    .stat-card:hover::before {
        transform: scaleX(1);
    }
    
    .stat-number {
        font-size: 32px;
        font-weight: 700;
        background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }
    
    .stat-label {
        color: var(--text-light);
        font-size: 14px;
    }
    
    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
    }
    
    .card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }
    
    .card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        border-color: rgba(59, 130, 246, 0.2);
    }
    
    .card-header {
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .card-content {
        padding: 1.5rem;
    }
    
    .course-item {
        display: flex;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .course-item:last-child {
        border-bottom: none;
    }
    
    .course-icon {
        width: 60px;
        height: 60px;
        background: var(--accent-gradient);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        flex-shrink: 0;
    }
    
    .course-details h4 {
        margin-bottom: 0.5rem;
        font-size: 16px;
    }
    
    .course-details p {
        color: var(--text-light);
        font-size: 14px;
        margin-bottom: 0.5rem;
    }
    
    .progress-bar {
        background: #e2e8f0;
        border-radius: 10px;
        height: 8px;
        overflow: hidden;
        margin-bottom: 0.5rem;
    }
    
    .progress-fill {
        background: var(--accent-gradient);
        height: 100%;
        transition: width 0.3s ease;
    }
    
    .order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .order-item:last-child {
        border-bottom: none;
    }
    
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .status-paid {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }
    
    @media (max-width: 768px) {
        .dashboard-container {
            flex-direction: column;
        }
        
        .sidebar {
            width: 100%;
            padding: 1rem 0;
        }
        
        .sidebar-nav {
            display: flex;
            overflow-x: auto;
            padding: 0 1rem;
        }
        
        .sidebar-nav li {
            margin-right: 1rem;
            margin-bottom: 0;
        }
        
        .main-content {
            padding: 1rem;
        }
        
        .content-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-container">
    <!-- Sidebar -->
    <!-- Universal Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Header -->
        <div class="top-header">
            <div class="header-title">
                <h1>Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h1>
                <p>Track your learning progress and manage your courses</p>
            </div>
            
            <div class="profile-dropdown" id="profileDropdown">
                <div class="profile-trigger" onclick="toggleDropdown()">
                    <div class="profile-avatar">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <div class="profile-info">
                        <div class="profile-name"><?php echo htmlspecialchars($user['name']); ?></div>
                        <div class="profile-role">Student</div>
                    </div>
                    <div class="dropdown-arrow">▼</div>
                </div>
                
                <div class="dropdown-menu">
                    <a href="<?php echo SITE_URL; ?>/user/profile.php">
                        <span>👤</span> My Profile
                    </a>
                    <a href="<?php echo SITE_URL; ?>/user/courses.php">
                        <span>📚</span> My Courses
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="<?php echo SITE_URL; ?>/auth/logout.php">
                        <span>🚪</span> Logout
                    </a>
                </div>
            </div>
        </div>
        
        <div class="content-wrapper">
        
        <!-- Welcome Section -->
        <div style="background: linear-gradient(135deg, var(--text-dark) 0%, var(--brand-secondary) 100%); color: white; padding: 2rem; border-radius: 16px; margin-bottom: 2rem; display: flex; align-items: center; gap: 1.5rem;">
            <div class="user-avatar" style="width: 80px; height: 80px; font-size: 32px;">
                <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
            </div>
            <div>
                <h2 style="color: white; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($user['name']); ?></h2>
                <div style="background: rgba(255, 255, 255, 0.2); color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block;">
                    <?php 
                    // Get user's highest package
                    $highestPackage = fetchSingle(
                        "SELECT c.name FROM orders o JOIN courses c ON o.course_id = c.id WHERE o.user_id = ? AND o.status = 'paid' ORDER BY c.price DESC LIMIT 1",
                        [$user['id']],
                        'i'
                    );
                    echo $highestPackage ? $highestPackage['name'] : 'Basic Package';
                    ?>
                </div>
            </div>
        </div>
        
        <!-- Earnings Stats -->
        <div class="stats-grid">
            <div class="stat-card" style="background: linear-gradient(135deg, var(--text-dark) 0%, var(--brand-secondary) 100%); color: white;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <div style="font-size: 32px;">₹</div>
                    <div style="font-size: 24px;">💰</div>
                </div>
                <div class="stat-number" style="color: white;">₹<?php echo number_format($todayEarning['earning'], 2); ?></div>
                <div class="stat-label" style="color: rgba(255,255,255,0.8);">Today's Earning</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, var(--brand-secondary) 0%, var(--brand-accent) 100%); color: white;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <div style="font-size: 32px;">₹</div>
                    <div style="font-size: 24px;">💎</div>
                </div>
                <div class="stat-number" style="color: white;">₹<?php echo number_format($weeklyEarning['earning'], 2); ?></div>
                <div class="stat-label" style="color: rgba(255,255,255,0.8);">Weekly Earning</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, var(--brand-accent) 0%, var(--muted) 100%); color: white;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <div style="font-size: 32px;">₹</div>
                    <div style="font-size: 24px;">📊</div>
                </div>
                <div class="stat-number" style="color: white;">₹<?php echo number_format($monthlyEarning['earning'], 2); ?></div>
                <div class="stat-label" style="color: rgba(255,255,255,0.8);">Monthly Earning</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, var(--success) 0%, #047857 100%); color: white;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <div style="font-size: 32px;">₹</div>
                    <div style="font-size: 24px;">🏆</div>
                </div>
                <div class="stat-number" style="color: white;">₹<?php echo number_format($allTimeEarning['earning'], 2); ?></div>
                <div class="stat-label" style="color: rgba(255,255,255,0.8);">All Time Earning</div>
            </div>
        </div>
        
        <!-- Sales Graph -->
        <div class="card" style="margin-bottom: 2rem;">
            <div class="card-header">
                <h3>7 Days Sales Graph</h3>
            </div>
            <div class="card-content">
                <div style="height: 300px; display: flex; align-items: end; gap: 1rem; padding: 1rem 0;">
                    <?php 
                    // Create 7 days data array
                    $chartData = [];
                    for ($i = 6; $i >= 0; $i--) {
                        $date = date('Y-m-d', strtotime("-$i days"));
                        $chartData[$date] = 0;
                    }
                    
                    // Fill with actual data
                    foreach ($salesData as $data) {
                        $chartData[$data['date']] = $data['earning'];
                    }
                    
                    $maxEarning = max($chartData) ?: 1;
                    
                    foreach ($chartData as $date => $earning):
                        $height = ($earning / $maxEarning) * 200;
                    ?>
                        <div style="flex: 1; display: flex; flex-direction: column; align-items: center;">
                            <div style="background: linear-gradient(135deg, var(--text-dark) 0%, var(--brand-secondary) 100%); width: 100%; height: <?php echo $height; ?>px; border-radius: 4px 4px 0 0; margin-bottom: 0.5rem;"></div>
                            <div style="font-size: 12px; color: var(--text-light); text-align: center;">
                                <?php echo date('M j', strtotime($date)); ?>
                            </div>
                            <div style="font-size: 10px; color: var(--text-light); text-align: center;">
                                ₹<?php echo number_format($earning, 0); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Active Courses -->
            <div class="card">
                <div class="card-header">
                    <h3>My Courses</h3>
                    <a href="<?php echo SITE_URL; ?>/user/courses.php" style="color: var(--brand-1); text-decoration: none; font-size: 14px;">View All</a>
                </div>
                <div class="card-content">
                    <?php if (empty($enrollments)): ?>
                        <div style="text-align: center; padding: 2rem; color: var(--text-light);">
                            <div style="font-size: 48px; margin-bottom: 1rem;">📚</div>
                            <p>No courses enrolled yet</p>
                            <a href="<?php echo SITE_URL; ?>/pages/packages.php" class="btn btn-primary" style="margin-top: 1rem;">Explore Packages</a>
                        </div>
                    <?php else: ?>
                        <?php foreach (array_slice($enrollments, 0, 3) as $enrollment): ?>
                            <div class="course-item">
                                <div class="course-icon">📖</div>
                                <div class="course-details" style="flex: 1;">
                                    <h4><?php echo htmlspecialchars($enrollment['course_name']); ?></h4>
                                    <p><?php echo htmlspecialchars($enrollment['short_description']); ?></p>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: <?php echo $enrollment['progress']; ?>%"></div>
                                    </div>
                                    <p><?php echo $enrollment['progress']; ?>% Complete</p>
                                </div>
                                <a href="#" class="btn btn-outline" style="align-self: flex-start;">Continue</a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div>
                <!-- Recent Orders -->
                <div class="card" style="margin-bottom: 1.5rem;">
                    <div class="card-header">
                        <h3>Recent Orders</h3>
                    </div>
                    <div class="card-content">
                        <?php if (empty($orders)): ?>
                            <p style="color: var(--text-light); text-align: center;">No orders yet</p>
                        <?php else: ?>
                            <?php foreach (array_slice($orders, 0, 3) as $order): ?>
                                <div class="order-item">
                                    <div>
                                        <h5 style="margin-bottom: 0.25rem;"><?php echo htmlspecialchars($order['course_name']); ?></h5>
                                        <p style="color: var(--text-light); font-size: 12px; margin: 0;"><?php echo timeAgo($order['created_at']); ?></p>
                                    </div>
                                    <div>
                                        <div style="text-align: right; margin-bottom: 0.25rem;">
                                            <span style="font-weight: 600;"><?php echo formatPrice($order['amount']); ?></span>
                                        </div>
                                        <span class="status-badge status-<?php echo $order['status']; ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-header">
                        <h3>Quick Actions</h3>
                    </div>
                    <div class="card-content">
                        <a href="<?php echo SITE_URL; ?>/pages/packages.php" class="btn btn-primary" style="width: 100%; margin-bottom: 1rem;">Browse Courses</a>
                        <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-outline" style="width: 100%; margin-bottom: 1rem;">Contact Support</a>
                        <a href="<?php echo SITE_URL; ?>/user/profile.php" class="btn btn-outline" style="width: 100%;">Update Profile</a>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>

<script>
function toggleDropdown() {
    const dropdown = document.getElementById('profileDropdown');
    dropdown.classList.toggle('active');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('profileDropdown');
    if (!dropdown.contains(event.target)) {
        dropdown.classList.remove('active');
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
