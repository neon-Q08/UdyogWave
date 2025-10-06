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

// Get current section
$section = isset($_GET['section']) ? sanitizeInput($_GET['section']) : 'referrals';

$pageTitle = 'Reports';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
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
        color: #cbd5e1;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .sidebar-nav a:hover,
    .sidebar-nav a.active {
        background: rgba(59, 130, 246, 0.2);
        color: white;
    }
    
    .reports-submenu {
        background: rgba(0, 0, 0, 0.2);
        margin: 0.5rem 0;
    }
    
    .reports-submenu a {
        padding: 0.75rem 3rem;
        font-size: 14px;
    }
    
    .main-content {
        flex: 1;
        padding: 2rem;
        background: var(--card-bg);
    }
    
    .section-tabs {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        background: white;
        padding: 1rem;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .tab-btn {
        padding: 0.75rem 1.5rem;
        border: none;
        background: transparent;
        color: var(--text-light);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        font-weight: 500;
    }
    
    .tab-btn.active {
        background: var(--accent-gradient);
        color: white;
    }
    
    .report-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        margin-bottom: 2rem;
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
    }
    
    .stat-number {
        font-size: 24px;
        font-weight: 700;
        color: var(--brand-1);
        margin-bottom: 0.5rem;
    }
    
    .stat-label {
        color: var(--text-light);
        font-size: 14px;
    }
    
    .data-table {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .table-header {
        background: var(--card-bg);
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    th, td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid #f1f5f9;
    }
    
    th {
        background: var(--card-bg);
        font-weight: 600;
        color: var(--text-dark);
    }
    
    tr:hover {
        background: var(--card-bg);
    }
    
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: var(--text-light);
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
        
        .section-tabs {
            flex-direction: column;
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
            <h1>Reports</h1>
            <p style="color: var(--text-light);">Track your performance and earnings</p>
        </div>
        
        <!-- Section Tabs -->
        <div class="section-tabs">
            <a href="<?php echo SITE_URL; ?>/user/reports.php?section=referrals" class="tab-btn <?php echo $section === 'referrals' ? 'active' : ''; ?>">
                My Referrals
            </a>
            <a href="<?php echo SITE_URL; ?>/user/reports.php?section=payout" class="tab-btn <?php echo $section === 'payout' ? 'active' : ''; ?>">
                Payout History
            </a>
            <a href="<?php echo SITE_URL; ?>/user/reports.php?section=wallet" class="tab-btn <?php echo $section === 'wallet' ? 'active' : ''; ?>">
                Wallet History
            </a>
            <a href="<?php echo SITE_URL; ?>/user/reports.php?section=recharge" class="tab-btn <?php echo $section === 'recharge' ? 'active' : ''; ?>">
                Wallet Recharge Log
            </a>
        </div>
        
        <?php if ($section === 'referrals'): ?>
            <!-- My Referrals Section -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">0</div>
                    <div class="stat-label">Total Referrals</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">₹0.00</div>
                    <div class="stat-label">Total Earnings</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">0</div>
                    <div class="stat-label">Active Referrals</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">₹0.00</div>
                    <div class="stat-label">Pending Commission</div>
                </div>
            </div>
            
            <div class="data-table">
                <div class="table-header">
                    <h3>Referral History</h3>
                </div>
                <div class="empty-state">
                    <div style="font-size: 48px; margin-bottom: 1rem;">👥</div>
                    <h3>No Referrals Yet</h3>
                    <p>Start referring friends to earn commissions!</p>
                    <a href="<?php echo SITE_URL; ?>/user/affiliate.php" class="btn btn-primary" style="margin-top: 1rem;">Get Affiliate Link</a>
                </div>
            </div>
            
        <?php elseif ($section === 'payout'): ?>
            <!-- Payout History Section -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">₹0.00</div>
                    <div class="stat-label">Total Payouts</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">₹0.00</div>
                    <div class="stat-label">This Month</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">0</div>
                    <div class="stat-label">Payout Count</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">₹0.00</div>
                    <div class="stat-label">Available Balance</div>
                </div>
            </div>
            
            <div class="data-table">
                <div class="table-header">
                    <h3>Payout History</h3>
                </div>
                <div class="empty-state">
                    <div style="font-size: 48px; margin-bottom: 1rem;">💸</div>
                    <h3>No Payouts Yet</h3>
                    <p>Your payout history will appear here once you start earning commissions.</p>
                </div>
            </div>
            
        <?php elseif ($section === 'wallet'): ?>
            <!-- Wallet History Section -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">₹0.00</div>
                    <div class="stat-label">Current Balance</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">₹0.00</div>
                    <div class="stat-label">Total Credits</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">₹0.00</div>
                    <div class="stat-label">Total Debits</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">0</div>
                    <div class="stat-label">Transactions</div>
                </div>
            </div>
            
            <div class="data-table">
                <div class="table-header">
                    <h3>Wallet Transactions</h3>
                </div>
                <div class="empty-state">
                    <div style="font-size: 48px; margin-bottom: 1rem;">💰</div>
                    <h3>No Transactions Yet</h3>
                    <p>Your wallet transaction history will appear here.</p>
                </div>
            </div>
            
        <?php elseif ($section === 'recharge'): ?>
            <!-- Wallet Recharge Log Section -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">₹0.00</div>
                    <div class="stat-label">Total Recharges</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">₹0.00</div>
                    <div class="stat-label">This Month</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">0</div>
                    <div class="stat-label">Recharge Count</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">₹0.00</div>
                    <div class="stat-label">Average Recharge</div>
                </div>
            </div>
            
            <div class="data-table">
                <div class="table-header">
                    <h3>Recharge History</h3>
                </div>
                <div class="empty-state">
                    <div style="font-size: 48px; margin-bottom: 1rem;">🔋</div>
                    <h3>No Recharges Yet</h3>
                    <p>Your wallet recharge history will appear here.</p>
                    <button class="btn btn-primary" style="margin-top: 1rem;">Recharge Wallet</button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
