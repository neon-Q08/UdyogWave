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

// Fetch leaderboard data (top performers based on earnings)
$leaderboard = fetchResults(
    "SELECT u.id, u.name, u.avatar, 
            COALESCE(SUM(o.amount * 0.1), 0) as total_earnings,
            COUNT(DISTINCT o.id) as total_sales,
            COUNT(DISTINCT e.id) as courses_completed
     FROM users u 
     LEFT JOIN orders o ON u.id = o.user_id AND o.status = 'paid'
     LEFT JOIN enrollments e ON u.id = e.user_id AND e.status = 'completed'
     WHERE u.role = 'user'
     GROUP BY u.id, u.name, u.avatar
     ORDER BY total_earnings DESC
     LIMIT 50",
    [],
    ''
);

// Get current user's rank
$userRank = 1;
foreach ($leaderboard as $index => $leader) {
    if ($leader['id'] == $user['id']) {
        $userRank = $index + 1;
        break;
    }
}

$pageTitle = 'Leaderboard';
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
    
    .main-content {
        flex: 1;
        padding: 2rem;
        background: var(--card-bg);
    }
    
    .user-rank-card {
        background: var(--accent-gradient);
        color: white;
        padding: 2rem;
        border-radius: 16px;
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .rank-number {
        font-size: 48px;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .leaderboard-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    
    .leaderboard-header {
        background: var(--card-bg);
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .top-three {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        padding: 2rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }
    
    .podium-item {
        text-align: center;
        padding: 1.5rem;
        border-radius: 12px;
        position: relative;
    }
    
    .podium-1 {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        order: 2;
        transform: scale(1.1);
    }
    
    .podium-2 {
        background: linear-gradient(135deg, #c0c0c0 0%, #e5e7eb 100%);
        order: 1;
    }
    
    .podium-3 {
        background: linear-gradient(135deg, #cd7f32 0%, #d97706 100%);
        order: 3;
    }
    
    .podium-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: var(--accent-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 32px;
        font-weight: 700;
        margin: 0 auto 1rem;
        border: 4px solid white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    
    .podium-rank {
        position: absolute;
        top: -10px;
        right: -10px;
        width: 30px;
        height: 30px;
        background: var(--text-dark);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
    }
    
    .leaderboard-list {
        max-height: 600px;
        overflow-y: auto;
    }
    
    .leader-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.3s ease;
    }
    
    .leader-item:hover {
        background: var(--card-bg);
    }
    
    .leader-item.current-user {
        background: rgba(59, 130, 246, 0.1);
        border-left: 4px solid var(--brand-1);
    }
    
    .leader-rank {
        font-size: 18px;
        font-weight: 700;
        color: var(--brand-1);
        min-width: 40px;
        text-align: center;
    }
    
    .leader-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: var(--accent-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 20px;
    }
    
    .leader-info {
        flex: 1;
    }
    
    .leader-name {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    
    .leader-stats {
        font-size: 12px;
        color: var(--text-light);
    }
    
    .leader-earnings {
        text-align: right;
        font-weight: 700;
        color: var(--brand-1);
    }
    
    .crown {
        color: #ffd700;
        font-size: 24px;
        margin-left: 0.5rem;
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
        
        .top-three {
            grid-template-columns: 1fr;
            padding: 1rem;
        }
        
        .podium-1 {
            transform: none;
            order: 1;
        }
        
        .podium-2 {
            order: 2;
        }
        
        .podium-3 {
            order: 3;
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
            <h1>🏆 Leaderboard</h1>
            <p style="color: var(--text-light);">See how you rank among top performers</p>
        </div>
        
        <!-- User Rank Card -->
        <div class="user-rank-card">
            <div class="rank-number">#<?php echo $userRank; ?></div>
            <h3 style="color: white; margin-bottom: 0.5rem;">Your Current Rank</h3>
            <p style="opacity: 0.9;">Keep learning and earning to climb higher!</p>
        </div>
        
        <!-- Leaderboard -->
        <div class="leaderboard-card">
            <div class="leaderboard-header">
                <h3>Top Performers</h3>
                <p style="color: var(--text-light); margin: 0;">Based on total earnings and course completions</p>
            </div>
            
            <!-- Top 3 Podium -->
            <?php if (count($leaderboard) >= 3): ?>
                <div class="top-three">
                    <?php for ($i = 0; $i < 3; $i++): 
                        $leader = $leaderboard[$i];
                        $podiumClass = $i == 0 ? 'podium-1' : ($i == 1 ? 'podium-2' : 'podium-3');
                    ?>
                        <div class="podium-item <?php echo $podiumClass; ?>">
                            <div class="podium-rank"><?php echo $i + 1; ?></div>
                            <div class="podium-avatar">
                                <?php echo strtoupper(substr($leader['name'], 0, 1)); ?>
                            </div>
                            <h4 style="margin-bottom: 0.5rem;">
                                <?php echo htmlspecialchars($leader['name']); ?>
                                <?php if ($i == 0): ?><span class="crown">👑</span><?php endif; ?>
                            </h4>
                            <div style="font-weight: 700; color: var(--text-dark); margin-bottom: 0.25rem;">
                                ₹<?php echo number_format($leader['total_earnings'], 2); ?>
                            </div>
                            <div style="font-size: 12px; color: var(--text-light);">
                                <?php echo $leader['total_sales']; ?> sales • <?php echo $leader['courses_completed']; ?> completed
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
            
            <!-- Full Leaderboard List -->
            <div class="leaderboard-list">
                <?php foreach ($leaderboard as $index => $leader): ?>
                    <div class="leader-item <?php echo $leader['id'] == $user['id'] ? 'current-user' : ''; ?>">
                        <div class="leader-rank">
                            <?php if ($index < 3): ?>
                                <?php echo $index == 0 ? '🥇' : ($index == 1 ? '🥈' : '🥉'); ?>
                            <?php else: ?>
                                #<?php echo $index + 1; ?>
                            <?php endif; ?>
                        </div>
                        
                        <div class="leader-avatar">
                            <?php echo strtoupper(substr($leader['name'], 0, 1)); ?>
                        </div>
                        
                        <div class="leader-info">
                            <div class="leader-name">
                                <?php echo htmlspecialchars($leader['name']); ?>
                                <?php if ($leader['id'] == $user['id']): ?>
                                    <span style="color: var(--brand-1); font-size: 12px;">(You)</span>
                                <?php endif; ?>
                            </div>
                            <div class="leader-stats">
                                <?php echo $leader['total_sales']; ?> sales • <?php echo $leader['courses_completed']; ?> courses completed
                            </div>
                        </div>
                        
                        <div class="leader-earnings">
                            ₹<?php echo number_format($leader['total_earnings'], 2); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <?php if (empty($leaderboard)): ?>
                    <div style="text-align: center; padding: 3rem; color: var(--text-light);">
                        <div style="font-size: 48px; margin-bottom: 1rem;">🏆</div>
                        <h3>No Rankings Yet</h3>
                        <p>Be the first to start earning and climb the leaderboard!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
