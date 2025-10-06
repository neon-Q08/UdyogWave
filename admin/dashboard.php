<?php
require_once __DIR__ . '/../config/config.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('/auth/login.php');
}

$user = getCurrentUser();

// Fetch dashboard statistics
$totalUsers = fetchSingle("SELECT COUNT(*) as count FROM users WHERE role = 'user'", [], '');
$totalOrders = fetchSingle("SELECT COUNT(*) as count FROM orders", [], '');
$totalRevenue = fetchSingle("SELECT SUM(amount) as total FROM orders WHERE status = 'paid'", [], '');
$totalCourses = fetchSingle("SELECT COUNT(*) as count FROM courses", [], '');

// Recent orders
$recentOrders = fetchResults(
    "SELECT o.*, u.name as user_name, c.name as course_name 
     FROM orders o 
     JOIN users u ON o.user_id = u.id 
     JOIN courses c ON o.course_id = c.id 
     ORDER BY o.created_at DESC 
     LIMIT 10",
    [],
    ''
);

// Recent users
$recentUsers = fetchResults(
    "SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC LIMIT 5",
    [],
    ''
);

$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
    /* 🏆 Award-Winning Design System - Admin Dashboard */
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
    
    .admin-container {
        display: flex;
        min-height: calc(100vh - 120px);
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }
    
    .admin-sidebar {
        width: 280px;
        background: var(--premium-gradient);
        color: white;
        padding: 2rem 0;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-xl);
    }
    
    .admin-sidebar::before {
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
    
    .admin-sidebar > * {
        position: relative;
        z-index: 1;
    }
    
    .sidebar-header {
        padding: 0 1.5rem;
        margin-bottom: 2rem;
        text-align: center;
    }
    
    .admin-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: var(--accent-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        font-weight: 700;
        margin: 0 auto 1rem;
    }
    
    .sidebar-nav {
        list-style: none;
    }
    
    .sidebar-nav li {
        margin-bottom: 0.5rem;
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
        padding: 3rem;
        background: transparent;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: var(--surface);
        padding: 2.5rem;
        border-radius: var(--radius-2xl);
        box-shadow: var(--shadow-xl);
        border: 2px solid var(--border);
        text-align: center;
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        transition: all var(--transition-normal);
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: var(--accent-gradient);
        border-radius: var(--radius-2xl) var(--radius-2xl) 0 0;
    }
    
    .stat-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: var(--shadow-2xl), var(--shadow-glow);
        border-color: #667eea;
    }
    
    .stat-icon {
        font-size: 48px;
        margin-bottom: 1rem;
    }
    
    .stat-number {
        font-size: 3rem;
        font-weight: 900;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.75rem;
        line-height: 1;
    }
    
    .stat-label {
        color: var(--text-secondary);
        font-weight: 600;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
    }
    
    .card {
        background: var(--surface);
        border-radius: var(--radius-2xl);
        box-shadow: var(--shadow-xl);
        border: 2px solid var(--border);
        overflow: hidden;
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        transition: all var(--transition-normal);
    }
    
    .card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-2xl);
        border-color: #667eea;
    }
    
    .card-header {
        padding: 2rem;
        border-bottom: 2px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.5) 0%, rgba(255, 255, 255, 0.1) 100%);
    }
    
    .card-header h3 {
        font-weight: 800;
        font-size: 1.25rem;
        color: var(--text-primary);
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .card-header a {
        color: #667eea !important;
        text-decoration: none !important;
        font-size: 14px !important;
        font-weight: 600;
        padding: 0.5rem 1rem;
        background: rgba(102, 126, 234, 0.1);
        border-radius: var(--radius-lg);
        transition: all var(--transition-normal);
        border: 1px solid rgba(102, 126, 234, 0.2);
    }
    
    .card-header a:hover {
        background: rgba(102, 126, 234, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.2);
        border-color: rgba(102, 126, 234, 0.4);
    }
    
    .card-content {
        padding: 2rem;
    }
    
    .order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem 0;
        border-bottom: 1px solid var(--border);
        transition: all var(--transition-normal);
        border-radius: var(--radius-lg);
        margin-bottom: 0.5rem;
    }
    
    .order-item:hover {
        background: rgba(102, 126, 234, 0.05);
        padding-left: 1rem;
        padding-right: 1rem;
        transform: translateX(4px);
    }
    
    .order-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }
    
    .order-details h5 {
        margin-bottom: 0.5rem;
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-primary);
    }
    
    .order-details p {
        color: var(--text-secondary);
        font-size: 0.875rem;
        margin: 0;
        font-weight: 500;
    }
    
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: var(--radius-full);
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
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
    
    .user-item {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        padding: 1.5rem 0;
        border-bottom: 1px solid var(--border);
        transition: all var(--transition-normal);
        border-radius: var(--radius-lg);
        margin-bottom: 0.5rem;
    }
    
    .user-item:hover {
        background: rgba(102, 126, 234, 0.05);
        padding-left: 1rem;
        padding-right: 1rem;
        transform: translateX(4px);
    }
    
    .user-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }
    
    .user-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: var(--accent-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 18px;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        transition: all var(--transition-normal);
    }
    
    .user-item:hover .user-avatar {
        transform: scale(1.1);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
    }
    
    .user-info {
        flex: 1;
    }
    
    .user-info h5 {
        margin-bottom: 0.35rem;
        font-size: 15px;
        font-weight: 600;
        color: var(--text-primary);
    }
    
    .user-info p {
        color: var(--text-secondary);
        font-size: 13px;
        margin: 0.2rem 0;
        line-height: 1.4;
    }
    
    .user-info p:last-child {
        color: var(--text-light);
        font-size: 12px;
    }
    
    @media (max-width: 768px) {
        .admin-container {
            flex-direction: column;
        }
        
        .admin-sidebar {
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

<div class="admin-container">
    <!-- Admin Sidebar -->
    <!-- Universal Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="main-content">
        <div style="margin-bottom: 2rem;">
            <h1>Admin Dashboard</h1>
            <p style="color: var(--text-light);">Welcome back! Here's what's happening with UdyogWave today.</p>
        </div>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-number"><?php echo number_format($totalUsers['count']); ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">🛒</div>
                <div class="stat-number"><?php echo number_format($totalOrders['count']); ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-number"><?php echo formatPrice($totalRevenue['total'] ?? 0); ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <div class="stat-number"><?php echo number_format($totalCourses['count']); ?></div>
                <div class="stat-label">Active Courses</div>
            </div>
        </div>
        
        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Recent Orders -->
            <div class="card">
                <div class="card-header">
                    <h3>Recent Orders</h3>
                    <a href="<?php echo SITE_URL; ?>/admin/orders.php">View All</a>
                </div>
                <div class="card-content">
                    <?php if (empty($recentOrders)): ?>
                        <p style="color: var(--text-light); text-align: center;">No orders yet</p>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $order): ?>
                            <div class="order-item">
                                <div class="order-details">
                                    <h5><?php echo htmlspecialchars($order['user_name']); ?></h5>
                                    <p><?php echo htmlspecialchars($order['course_name']); ?></p>
                                    <p><?php echo timeAgo($order['created_at']); ?></p>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-weight: 600; margin-bottom: 0.25rem;">
                                        <?php echo formatPrice($order['amount']); ?>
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
            
            <!-- Recent Users -->
            <div class="card">
                <div class="card-header">
                    <h3>Recent Users</h3>
                    <a href="<?php echo SITE_URL; ?>/admin/users.php">View All</a>
                </div>
                <div class="card-content">
                    <?php if (empty($recentUsers)): ?>
                        <p style="color: var(--text-light); text-align: center;">No users yet</p>
                    <?php else: ?>
                        <?php foreach ($recentUsers as $recentUser): ?>
                            <div class="user-item">
                                <div class="user-avatar">
                                    <?php echo strtoupper(substr($recentUser['name'], 0, 1)); ?>
                                </div>
                                <div class="user-info">
                                    <h5><?php echo htmlspecialchars($recentUser['name']); ?></h5>
                                    <p><?php echo htmlspecialchars($recentUser['email']); ?></p>
                                    <p>Joined <?php echo timeAgo($recentUser['created_at']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
