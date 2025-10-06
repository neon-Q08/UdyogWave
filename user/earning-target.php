<?php
require_once __DIR__ . '/../config/config.php';

if (!isLoggedIn()) {
    redirect('/auth/login.php');
}

if (isAdmin()) {
    redirect('/admin/dashboard.php');
}

$user = getCurrentUser();

// Handle target setting
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $monthlyTarget = (float)$_POST['monthly_target'];
    $yearlyTarget = (float)$_POST['yearly_target'];
    
    // In a real app, save to database
    $_SESSION['monthly_target'] = $monthlyTarget;
    $_SESSION['yearly_target'] = $yearlyTarget;
    showSuccess('Earning targets updated successfully!');
}

$monthlyTarget = $_SESSION['monthly_target'] ?? 10000;
$yearlyTarget = $_SESSION['yearly_target'] ?? 120000;

// Get current earnings
$monthlyEarning = fetchSingle(
    "SELECT COALESCE(SUM(amount * 0.1), 0) as earning FROM orders WHERE user_id = ? AND status = 'paid' AND MONTH(created_at) = MONTH(CURDATE())",
    [$user['id']], 'i'
);

$yearlyEarning = fetchSingle(
    "SELECT COALESCE(SUM(amount * 0.1), 0) as earning FROM orders WHERE user_id = ? AND status = 'paid' AND YEAR(created_at) = YEAR(CURDATE())",
    [$user['id']], 'i'
);

$monthlyProgress = $monthlyTarget > 0 ? ($monthlyEarning['earning'] / $monthlyTarget) * 100 : 0;
$yearlyProgress = $yearlyTarget > 0 ? ($yearlyEarning['earning'] / $yearlyTarget) * 100 : 0;

$pageTitle = 'Earning Target';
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
    .sidebar-header { padding: 0 1.5rem; margin-bottom: 2rem; text-align: center; }
    .user-avatar { width: 60px; height: 60px; border-radius: 50%; background: var(--accent-gradient); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; font-weight: 700; margin: 0 auto 1rem; }
    .sidebar-nav { list-style: none; }
    .sidebar-nav li { margin-bottom: 0.5rem; }
    .sidebar-nav a { display: flex; align-items: center; gap: 1rem; padding: 1rem 1.5rem; color: #cbd5e1; text-decoration: none; transition: all 0.3s ease; }
    .sidebar-nav a:hover, .sidebar-nav a.active { background: rgba(59, 130, 246, 0.2); color: white; }
    .main-content { flex: 1; padding: 2rem; background: var(--card-bg); }
    .target-card { background: white; border-radius: 16px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1); padding: 2rem; margin-bottom: 2rem; }
    .progress-circle { width: 150px; height: 150px; border-radius: 50%; background: conic-gradient(var(--brand-1) 0deg, var(--brand-1) calc(var(--progress) * 3.6deg), #e2e8f0 calc(var(--progress) * 3.6deg)); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; position: relative; }
    .progress-inner { width: 120px; height: 120px; border-radius: 50%; background: white; display: flex; align-items: center; justify-content: center; flex-direction: column; }
    .form-group { margin-bottom: 1.5rem; }
    .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-dark); }
    .form-group input { width: 100%; padding: 0.875rem 1rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; }
    .form-group input:focus { outline: none; border-color: var(--brand-1); box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
    @media (max-width: 768px) { .dashboard-container { flex-direction: column; } .sidebar { width: 100%; padding: 1rem 0; } .sidebar-nav { display: flex; overflow-x: auto; padding: 0 1rem; } .sidebar-nav li { margin-right: 1rem; margin-bottom: 0; } .main-content { padding: 1rem; } }
</style>

<div class="dashboard-container">
    <!-- Universal Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div style="margin-bottom: 2rem;">
            <h1>💰 Earning Target</h1>
            <p style="color: var(--text-light);">Set and track your earning goals</p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <div class="target-card">
                <h3 style="text-align: center; margin-bottom: 2rem;">Monthly Target</h3>
                <div class="progress-circle" style="--progress: <?php echo min($monthlyProgress, 100); ?>">
                    <div class="progress-inner">
                        <div style="font-size: 24px; font-weight: 700; color: var(--brand-1);"><?php echo number_format($monthlyProgress, 1); ?>%</div>
                        <div style="font-size: 12px; color: var(--text-light);">Complete</div>
                    </div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 18px; font-weight: 600; margin-bottom: 0.5rem;">₹<?php echo number_format($monthlyEarning['earning'], 2); ?> / ₹<?php echo number_format($monthlyTarget, 2); ?></div>
                    <div style="color: var(--text-light); font-size: 14px;">Remaining: ₹<?php echo number_format(max(0, $monthlyTarget - $monthlyEarning['earning']), 2); ?></div>
                </div>
            </div>
            
            <div class="target-card">
                <h3 style="text-align: center; margin-bottom: 2rem;">Yearly Target</h3>
                <div class="progress-circle" style="--progress: <?php echo min($yearlyProgress, 100); ?>">
                    <div class="progress-inner">
                        <div style="font-size: 24px; font-weight: 700; color: var(--brand-1);"><?php echo number_format($yearlyProgress, 1); ?>%</div>
                        <div style="font-size: 12px; color: var(--text-light);">Complete</div>
                    </div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 18px; font-weight: 600; margin-bottom: 0.5rem;">₹<?php echo number_format($yearlyEarning['earning'], 2); ?> / ₹<?php echo number_format($yearlyTarget, 2); ?></div>
                    <div style="color: var(--text-light); font-size: 14px;">Remaining: ₹<?php echo number_format(max(0, $yearlyTarget - $yearlyEarning['earning']), 2); ?></div>
                </div>
            </div>
        </div>
        
        <div class="target-card">
            <h3 style="margin-bottom: 1.5rem;">Update Your Targets</h3>
            <form method="POST">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                    <div class="form-group">
                        <label for="monthly_target">Monthly Target (₹)</label>
                        <input type="number" id="monthly_target" name="monthly_target" value="<?php echo $monthlyTarget; ?>" min="0" step="100">
                    </div>
                    <div class="form-group">
                        <label for="yearly_target">Yearly Target (₹)</label>
                        <input type="number" id="yearly_target" name="yearly_target" value="<?php echo $yearlyTarget; ?>" min="0" step="1000">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update Targets</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
