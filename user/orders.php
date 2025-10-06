<?php
require_once __DIR__ . '/../config/config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('/auth/login.php');
}

if (isAdmin()) {
    redirect('/admin/dashboard.php');
}

$user = getCurrentUser();

// Fetch user's orders
$orders = fetchResults(
    "SELECT o.*, c.name as course_name, c.short_description 
     FROM orders o 
     JOIN courses c ON o.course_id = c.id 
     WHERE o.user_id = ? 
     ORDER BY o.created_at DESC",
    [$user['id']],
    'i'
);

$pageTitle = 'My Orders';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
    .dashboard-container {
        display: flex;
        min-height: calc(100vh - 120px);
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
    
    .sidebar-header {
        padding: 0 1.5rem;
        margin-bottom: 2rem;
        text-align: center;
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
        padding: 2rem;
        background: var(--card-bg);
    }
    
    .orders-table {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    
    .table-header {
        background: var(--card-bg);
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .order-item {
        padding: 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        display: grid;
        grid-template-columns: 1fr auto auto;
        gap: 2rem;
        align-items: center;
    }
    
    .order-item:last-child {
        border-bottom: none;
    }
    
    .order-details h4 {
        margin-bottom: 0.5rem;
        color: var(--text-dark);
    }
    
    .order-details p {
        color: var(--text-light);
        font-size: 14px;
        margin-bottom: 0.25rem;
    }
    
    .order-id {
        font-family: monospace;
        background: var(--card-bg);
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 12px;
    }
    
    .order-amount {
        text-align: right;
    }
    
    .amount {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
    }
    
    .payment-method {
        font-size: 12px;
        color: var(--text-light);
        text-transform: uppercase;
    }
    
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        text-align: center;
        min-width: 80px;
    }
    
    .status-paid {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-failed {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .status-refunded {
        background: #e0e7ff;
        color: #3730a3;
    }
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--text-light);
    }
    
    .order-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }
    
    .btn-small {
        padding: 0.25rem 0.75rem;
        font-size: 12px;
        border-radius: 6px;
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
        
        .order-item {
            grid-template-columns: 1fr;
            gap: 1rem;
            text-align: left;
        }
        
        .order-amount {
            text-align: left;
        }
    }
</style>

<div class="dashboard-container">
    <!-- Sidebar -->
    <!-- Universal Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="main-content">
        <div style="margin-bottom: 2rem;">
            <h1>My Orders</h1>
            <p style="color: var(--text-light);">View your order history and payment details</p>
        </div>
        
        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <div style="font-size: 64px; margin-bottom: 1rem;">🛒</div>
                <h2>No Orders Yet</h2>
                <p style="margin-bottom: 2rem;">You haven't made any purchases yet. Browse our packages to get started!</p>
                <a href="<?php echo SITE_URL; ?>/pages/packages.php" class="btn btn-primary">Browse Packages</a>
            </div>
        <?php else: ?>
            <div class="orders-table">
                <div class="table-header">
                    <h3>Order History</h3>
                    <p style="color: var(--text-light); margin: 0;">Total Orders: <?php echo count($orders); ?></p>
                </div>
                
                <?php foreach ($orders as $order): ?>
                    <div class="order-item">
                        <div class="order-details">
                            <h4><?php echo htmlspecialchars($order['course_name']); ?></h4>
                            <p><?php echo htmlspecialchars($order['short_description']); ?></p>
                            <p>Order ID: <span class="order-id">#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></span></p>
                            <p>Date: <?php echo date('M d, Y \a\t g:i A', strtotime($order['created_at'])); ?></p>
                            
                            <?php if ($order['status'] === 'paid'): ?>
                                <div class="order-actions">
                                    <a href="#" class="btn btn-outline btn-small">Download Invoice</a>
                                    <?php if ($order['payment_method']): ?>
                                        <span class="payment-method"><?php echo htmlspecialchars($order['payment_method']); ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="order-amount">
                            <div class="amount"><?php echo formatPrice($order['amount']); ?></div>
                            <?php if ($order['payment_method']): ?>
                                <div class="payment-method"><?php echo htmlspecialchars($order['payment_method']); ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div>
                            <div class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Order Summary -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
                <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); text-align: center;">
                    <h3 style="color: var(--brand-1); margin-bottom: 0.5rem;">
                        <?php 
                        $totalSpent = 0;
                        foreach ($orders as $order) {
                            if ($order['status'] === 'paid') {
                                $totalSpent += $order['amount'];
                            }
                        }
                        echo formatPrice($totalSpent);
                        ?>
                    </h3>
                    <p style="color: var(--text-light); font-size: 14px; margin: 0;">Total Spent</p>
                </div>
                
                <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); text-align: center;">
                    <h3 style="color: var(--brand-1); margin-bottom: 0.5rem;">
                        <?php 
                        $paidOrders = 0;
                        foreach ($orders as $order) {
                            if ($order['status'] === 'paid') {
                                $paidOrders++;
                            }
                        }
                        echo $paidOrders;
                        ?>
                    </h3>
                    <p style="color: var(--text-light); font-size: 14px; margin: 0;">Successful Orders</p>
                </div>
                
                <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); text-align: center;">
                    <h3 style="color: var(--brand-1); margin-bottom: 0.5rem;">
                        <?php 
                        $pendingOrders = 0;
                        foreach ($orders as $order) {
                            if ($order['status'] === 'pending') {
                                $pendingOrders++;
                            }
                        }
                        echo $pendingOrders;
                        ?>
                    </h3>
                    <p style="color: var(--text-light); font-size: 14px; margin: 0;">Pending Orders</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
