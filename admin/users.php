<?php
require_once __DIR__ . '/../config/config.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('/auth/login.php');
}

$user = getCurrentUser();

// Fetch all users with their enrollment counts
$users = fetchResults(
    "SELECT u.*, 
            COUNT(DISTINCT e.id) as enrollment_count,
            COUNT(DISTINCT o.id) as order_count,
            SUM(CASE WHEN o.status = 'paid' THEN o.amount ELSE 0 END) as total_spent
     FROM users u 
     LEFT JOIN enrollments e ON u.id = e.user_id 
     LEFT JOIN orders o ON u.id = o.user_id 
     WHERE u.role = 'user'
     GROUP BY u.id 
     ORDER BY u.created_at DESC",
    [],
    ''
);

$pageTitle = 'Manage Users';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
    /* 🏆 Award-Winning Design System - Admin Users Page */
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
    
    .users-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
    }
    
    .user-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 1.5rem;
        transition: transform 0.3s ease;
    }
    
    .user-card:hover {
        transform: translateY(-2px);
    }
    
    .user-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    
    .user-avatar {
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
    }
    
    .user-info h4 {
        margin-bottom: 0.25rem;
        color: var(--text-dark);
    }
    
    .user-info p {
        color: var(--text-light);
        font-size: 14px;
        margin: 0;
    }
    
    .user-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1rem;
    }
    
    .stat-item {
        text-align: center;
        padding: 0.75rem;
        background: var(--card-bg);
        border-radius: 8px;
    }
    
    .stat-number {
        font-size: 18px;
        font-weight: 700;
        color: var(--brand-1);
        margin-bottom: 0.25rem;
    }
    
    .stat-label {
        font-size: 12px;
        color: var(--text-light);
    }
    
    .user-actions {
        display: flex;
        gap: 0.5rem;
    }
    
    .btn-small {
        padding: 0.5rem 1rem;
        font-size: 12px;
        border-radius: 6px;
        flex: 1;
        text-align: center;
    }
    
    .stats-summary {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
        text-align: center;
    }
    
    .summary-item h3 {
        font-size: 32px;
        color: var(--brand-1);
        margin-bottom: 0.5rem;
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
        
        .users-grid {
            grid-template-columns: 1fr;
        }
        
        .stats-summary {
            grid-template-columns: repeat(2, 1fr);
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
            <h1>Manage Users</h1>
            <p style="color: var(--text-light);">View and manage all registered users</p>
        </div>
        
        <!-- Summary Stats -->
        <div class="stats-summary">
            <div class="summary-item">
                <h3><?php echo count($users); ?></h3>
                <p style="color: var(--text-light);">Total Users</p>
            </div>
            <div class="summary-item">
                <h3>
                    <?php 
                    $activeUsers = 0;
                    foreach ($users as $u) {
                        if ($u['enrollment_count'] > 0) $activeUsers++;
                    }
                    echo $activeUsers;
                    ?>
                </h3>
                <p style="color: var(--text-light);">Active Users</p>
            </div>
            <div class="summary-item">
                <h3>
                    <?php 
                    $totalRevenue = 0;
                    foreach ($users as $u) {
                        $totalRevenue += $u['total_spent'];
                    }
                    echo formatPrice($totalRevenue);
                    ?>
                </h3>
                <p style="color: var(--text-light);">Total Revenue</p>
            </div>
        </div>
        
        <!-- Users Grid -->
        <?php if (empty($users)): ?>
            <div style="text-align: center; padding: 4rem; color: var(--text-light);">
                <div style="font-size: 64px; margin-bottom: 1rem;">👥</div>
                <h2>No Users Yet</h2>
                <p>Users will appear here once they register</p>
            </div>
        <?php else: ?>
            <div class="users-grid">
                <?php foreach ($users as $userData): ?>
                    <div class="user-card">
                        <div class="user-header">
                            <div class="user-avatar">
                                <?php echo strtoupper(substr($userData['name'], 0, 1)); ?>
                            </div>
                            <div class="user-info">
                                <h4><?php echo htmlspecialchars($userData['name']); ?></h4>
                                <p><?php echo htmlspecialchars($userData['email']); ?></p>
                                <p>Joined <?php echo date('M d, Y', strtotime($userData['created_at'])); ?></p>
                            </div>
                        </div>
                        
                        <div class="user-stats">
                            <div class="stat-item">
                                <div class="stat-number"><?php echo $userData['enrollment_count']; ?></div>
                                <div class="stat-label">Courses</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number"><?php echo $userData['order_count']; ?></div>
                                <div class="stat-label">Orders</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number"><?php echo formatPrice($userData['total_spent']); ?></div>
                                <div class="stat-label">Spent</div>
                            </div>
                        </div>
                        
                        <div class="user-actions">
                            <a href="mailto:<?php echo htmlspecialchars($userData['email']); ?>" class="btn btn-outline btn-small">Email</a>
                            <button class="btn btn-primary btn-small" onclick="viewUserDetails(<?php echo $userData['id']; ?>)">View Details</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function viewUserDetails(userId) {
    // In a real application, this would open a modal or navigate to a detailed view
    alert('User details functionality would be implemented here for user ID: ' + userId);
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
