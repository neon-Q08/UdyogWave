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

// Fetch user's enrollments with course details
$enrollments = fetchResults(
    "SELECT e.*, c.name as course_name, c.short_description, c.description, c.price, c.features, o.created_at as enrolled_date 
     FROM enrollments e 
     JOIN courses c ON e.course_id = c.id 
     JOIN orders o ON e.order_id = o.id 
     WHERE e.user_id = ? 
     ORDER BY e.enrolled_at DESC",
    [$user['id']],
    'i'
);

$pageTitle = 'My Courses';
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
    
    .courses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 2rem;
    }
    
    .course-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease;
    }
    
    .course-card:hover {
        transform: translateY(-4px);
    }
    
    .course-header {
        background: var(--accent-gradient);
        color: white;
        padding: 1.5rem;
        position: relative;
    }
    
    .course-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 1rem;
    }
    
    .course-title {
        font-size: 20px;
        margin-bottom: 0.5rem;
    }
    
    .course-description {
        opacity: 0.9;
        font-size: 14px;
    }
    
    .course-body {
        padding: 1.5rem;
    }
    
    .progress-section {
        margin-bottom: 1.5rem;
    }
    
    .progress-bar {
        background: #e2e8f0;
        border-radius: 10px;
        height: 12px;
        overflow: hidden;
        margin-bottom: 0.5rem;
    }
    
    .progress-fill {
        background: var(--accent-gradient);
        height: 100%;
        transition: width 0.3s ease;
    }
    
    .progress-text {
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        color: var(--text-light);
    }
    
    .course-features {
        list-style: none;
        margin-bottom: 1.5rem;
    }
    
    .course-features li {
        padding: 0.5rem 0;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 14px;
    }
    
    .course-features li::before {
        content: '✓';
        color: #10b981;
        font-weight: bold;
    }
    
    .course-actions {
        display: flex;
        gap: 1rem;
    }
    
    .status-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .status-active {
        background: rgba(16, 185, 129, 0.2);
        color: #065f46;
    }
    
    .status-completed {
        background: rgba(59, 130, 246, 0.2);
        color: #1e40af;
    }
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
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
        
        .courses-grid {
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
        <div style="margin-bottom: 2rem;">
            <h1>My Courses</h1>
            <p style="color: var(--text-light);">Track your learning progress and continue your entrepreneurial journey</p>
        </div>
        
        <?php if (empty($enrollments)): ?>
            <div class="empty-state">
                <div style="font-size: 64px; margin-bottom: 1rem;">📚</div>
                <h2>No Courses Yet</h2>
                <p style="margin-bottom: 2rem;">Start your entrepreneurial journey by enrolling in one of our comprehensive packages</p>
                <a href="<?php echo SITE_URL; ?>/pages/packages.php" class="btn btn-primary">Browse Packages</a>
            </div>
        <?php else: ?>
            <div class="courses-grid">
                <?php foreach ($enrollments as $enrollment): ?>
                    <div class="course-card">
                        <div class="course-header">
                            <div class="status-badge status-<?php echo $enrollment['status']; ?>">
                                <?php echo ucfirst($enrollment['status']); ?>
                            </div>
                            
                            <div class="course-icon">📖</div>
                            <h3 class="course-title"><?php echo htmlspecialchars($enrollment['course_name']); ?></h3>
                            <p class="course-description"><?php echo htmlspecialchars($enrollment['short_description']); ?></p>
                        </div>
                        
                        <div class="course-body">
                            <div class="progress-section">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo $enrollment['progress']; ?>%"></div>
                                </div>
                                <div class="progress-text">
                                    <span><?php echo $enrollment['progress']; ?>% Complete</span>
                                    <span>Enrolled: <?php echo date('M d, Y', strtotime($enrollment['enrolled_date'])); ?></span>
                                </div>
                            </div>
                            
                            <ul class="course-features">
                                <?php 
                                $features = json_decode($enrollment['features'], true);
                                foreach (array_slice($features, 0, 3) as $feature): 
                                ?>
                                    <li><?php echo htmlspecialchars($feature); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            
                            <div class="course-actions">
                                <?php if ($enrollment['status'] === 'completed'): ?>
                                    <a href="#" class="btn btn-outline" style="flex: 1;">View Certificate</a>
                                    <a href="#" class="btn btn-primary" style="flex: 1;">Review Course</a>
                                <?php else: ?>
                                    <a href="#" class="btn btn-primary" style="flex: 1;">Continue Learning</a>
                                    <a href="#" class="btn btn-outline" style="flex: 1;">View Details</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
