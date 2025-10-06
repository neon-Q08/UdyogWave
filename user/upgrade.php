<?php
require_once __DIR__ . '/../config/config.php';

if (!isLoggedIn()) {
    redirect('/auth/login.php');
}

if (isAdmin()) {
    redirect('/admin/dashboard.php');
}

$user = getCurrentUser();

// Get user's current highest package
$currentPackage = fetchSingle(
    "SELECT c.* FROM orders o JOIN courses c ON o.course_id = c.id WHERE o.user_id = ? AND o.status = 'paid' ORDER BY c.price DESC LIMIT 1",
    [$user['id']], 'i'
);

// Get all available packages for upgrade
$availablePackages = fetchResults(
    "SELECT * FROM courses WHERE price > ? ORDER BY price ASC",
    [$currentPackage ? $currentPackage['price'] : 0], 'i'
);

$pageTitle = 'Upgrade Package';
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
    .current-package { background: var(--accent-gradient); color: white; padding: 2rem; border-radius: 16px; text-align: center; margin-bottom: 2rem; }
    .packages-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; }
    .package-card { background: white; border-radius: 16px; padding: 2rem; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1); transition: transform 0.3s ease; position: relative; }
    .package-card:hover { transform: translateY(-8px); }
    .package-badge { position: absolute; top: -12px; right: 20px; background: var(--accent-gradient); color: white; padding: 0.5rem 1rem; border-radius: 20px; font-size: 12px; font-weight: 700; }
    .package-price { font-size: 32px; font-weight: 700; background: var(--accent-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 1rem; }
    .features-list { list-style: none; margin-bottom: 2rem; }
    .features-list li { padding: 0.5rem 0; display: flex; align-items: center; gap: 0.5rem; }
    .features-list li::before { content: '✓'; color: #10b981; font-weight: bold; }
    @media (max-width: 768px) { .dashboard-container { flex-direction: column; } .sidebar { width: 100%; padding: 1rem 0; } .sidebar-nav { display: flex; overflow-x: auto; padding: 0 1rem; } .sidebar-nav li { margin-right: 1rem; margin-bottom: 0; } .main-content { padding: 1rem; } .packages-grid { grid-template-columns: 1fr; } }
</style>

<div class="dashboard-container">
    <!-- Universal Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div style="margin-bottom: 2rem;">
            <h1>📈 Upgrade Package</h1>
            <p style="color: var(--text-light);">Unlock more features and earning potential</p>
        </div>
        
        <?php if ($currentPackage): ?>
            <div class="current-package">
                <h3 style="color: white; margin-bottom: 1rem;">Your Current Package</h3>
                <div style="font-size: 32px; font-weight: 700; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($currentPackage['name']); ?></div>
                <div style="opacity: 0.9;"><?php echo formatPrice($currentPackage['price']); ?> • <?php echo htmlspecialchars($currentPackage['short_description']); ?></div>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($availablePackages)): ?>
            <div class="packages-grid">
                <?php foreach ($availablePackages as $package): ?>
                    <div class="package-card">
                        <?php if ($package['is_popular']): ?>
                            <div class="package-badge">Recommended</div>
                        <?php endif; ?>
                        
                        <h3 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($package['name']); ?></h3>
                        <p style="color: var(--text-light); margin-bottom: 1rem;"><?php echo htmlspecialchars($package['short_description']); ?></p>
                        <div class="package-price"><?php echo formatPrice($package['price']); ?></div>
                        
                        <?php if ($currentPackage): ?>
                            <div style="background: #f0f9ff; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; text-align: center;">
                                <div style="color: var(--brand-1); font-weight: 600;">Upgrade Price</div>
                                <div style="font-size: 24px; font-weight: 700; color: var(--brand-1);">
                                    <?php echo formatPrice($package['price'] - $currentPackage['price']); ?>
                                </div>
                                <div style="font-size: 12px; color: var(--text-light);">Pay only the difference</div>
                            </div>
                        <?php endif; ?>
                        
                        <ul class="features-list">
                            <?php 
                            $features = json_decode($package['features'], true);
                            foreach ($features as $feature): 
                            ?>
                                <li><?php echo htmlspecialchars($feature); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <a href="<?php echo SITE_URL; ?>/pages/checkout.php?course_id=<?php echo $package['id']; ?>&upgrade=1" 
                           class="btn btn-primary" style="width: 100%; text-align: center;">
                            Upgrade Now
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 4rem; color: var(--text-light);">
                <div style="font-size: 64px; margin-bottom: 1rem;">🎉</div>
                <h2>You're at the Top!</h2>
                <p>You already have our highest package. Thank you for being a premium member!</p>
                <a href="<?php echo SITE_URL; ?>/user/courses.php" class="btn btn-primary" style="margin-top: 1rem;">View Your Courses</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
