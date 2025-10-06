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

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    
    $errors = [];
    
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email)) $errors[] = 'Email is required';
    
    // Check if email is already taken by another user
    $existingUser = fetchSingle("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $user['id']], 'si');
    if ($existingUser) {
        $errors[] = 'Email already taken by another user';
    }
    
    if (empty($errors)) {
        $stmt = executeQuery(
            "UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?",
            [$name, $email, $phone, $user['id']],
            'sssi'
        );
        
        if ($stmt) {
            showSuccess('Profile updated successfully!');
            // Update session
            $_SESSION['user_name'] = $name;
            redirect('/user/profile.php');
        } else {
            showError('Failed to update profile. Please try again.');
        }
    } else {
        showError(implode(', ', $errors));
    }
}

// Handle password change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    $errors = [];
    
    if (empty($current_password)) $errors[] = 'Current password is required';
    if (empty($new_password)) $errors[] = 'New password is required';
    if ($new_password !== $confirm_password) $errors[] = 'Passwords do not match';
    if (strlen($new_password) < 6) $errors[] = 'Password must be at least 6 characters';
    
    // Verify current password
    $userPassword = fetchSingle("SELECT password_hash FROM users WHERE id = ?", [$user['id']], 'i');
    if (!password_verify($current_password, $userPassword['password_hash'])) {
        $errors[] = 'Current password is incorrect';
    }
    
    if (empty($errors)) {
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = executeQuery(
            "UPDATE users SET password_hash = ? WHERE id = ?",
            [$password_hash, $user['id']],
            'si'
        );
        
        if ($stmt) {
            showSuccess('Password changed successfully!');
            redirect('/user/profile.php');
        } else {
            showError('Failed to change password. Please try again.');
        }
    } else {
        showError(implode(', ', $errors));
    }
}

$pageTitle = 'Profile';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
    /* 🏆 Award-Winning Design System - User Profile Page */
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
        padding: 3rem;
        background: transparent;
    }
    
    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        max-width: 900px;
    }
    
    .profile-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-xl);
        border: 2px solid var(--glass-border);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        overflow: hidden;
        position: relative;
        transition: all var(--transition-normal);
    }
    
    .profile-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
        z-index: 1;
    }
    
    .profile-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-2xl);
    }
    
    .card-header {
        padding: 2rem 2rem 1.5rem;
        border-bottom: 1px solid rgba(226, 232, 240, 0.5);
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
        position: relative;
    }
    
    .card-header h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .card-content {
        padding: 2rem;
        position: relative;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .form-group input {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid var(--glass-border);
        border-radius: var(--radius-lg);
        font-size: 1rem;
        transition: all var(--transition-normal);
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        color: var(--text-primary);
    }
    
    .form-group input:focus {
        outline: none;
        border-color: #667eea;
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }
    
    .profile-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: var(--accent-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 48px;
        font-weight: 700;
        margin: 0 auto 1rem;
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
        
        .profile-grid {
            grid-template-columns: 1fr;
        }
    }
    
    /* Enhanced Button Styles */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 1rem 2rem;
        font-size: 1rem;
        font-weight: 600;
        border: none;
        border-radius: var(--radius-lg);
        cursor: pointer;
        transition: all var(--transition-normal);
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }
    
    .btn-primary {
        background: var(--primary-gradient);
        color: white;
        box-shadow: var(--shadow-lg);
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-xl);
    }
    
    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.6s ease;
    }
    
    .btn-primary:hover::before {
        left: 100%;
    }
</style>

<div class="dashboard-container">
    <!-- Sidebar -->
    <!-- Universal Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="profile-header">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
            </div>
            <h1><?php echo htmlspecialchars($user['name']); ?></h1>
            <p style="color: var(--text-light);">Manage your profile information and account settings</p>
        </div>
        
        <div class="profile-grid">
            <!-- Profile Information -->
            <div class="profile-card">
                <div class="card-header">
                    <h3>Profile Information</h3>
                </div>
                <div class="card-content">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Update Profile</button>
                    </form>
                </div>
            </div>
            
            <!-- Change Password -->
            <div class="profile-card">
                <div class="card-header">
                    <h3>Change Password</h3>
                </div>
                <div class="card-content">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" required>
                        </div>
                        
                        <button type="submit" name="change_password" class="btn btn-primary" style="width: 100%;">Change Password</button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Account Stats -->
        <div class="profile-card" style="margin-top: 2rem; max-width: 800px;">
            <div class="card-header">
                <h3>Account Statistics</h3>
            </div>
            <div class="card-content">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 2rem; text-align: center;">
                    <div>
                        <h3 style="color: var(--brand-1); margin-bottom: 0.5rem;">
                            <?php 
                            $enrollmentCount = fetchSingle("SELECT COUNT(*) as count FROM enrollments WHERE user_id = ?", [$user['id']], 'i');
                            echo $enrollmentCount['count'];
                            ?>
                        </h3>
                        <p style="color: var(--text-light); font-size: 14px;">Courses Enrolled</p>
                    </div>
                    
                    <div>
                        <h3 style="color: var(--brand-1); margin-bottom: 0.5rem;">
                            <?php 
                            $orderCount = fetchSingle("SELECT COUNT(*) as count FROM orders WHERE user_id = ?", [$user['id']], 'i');
                            echo $orderCount['count'];
                            ?>
                        </h3>
                        <p style="color: var(--text-light); font-size: 14px;">Total Orders</p>
                    </div>
                    
                    <div>
                        <h3 style="color: var(--brand-1); margin-bottom: 0.5rem;">
                            <?php echo date('M Y', strtotime($user['created_at'])); ?>
                        </h3>
                        <p style="color: var(--text-light); font-size: 14px;">Member Since</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
