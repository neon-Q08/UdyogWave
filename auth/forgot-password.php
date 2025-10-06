<?php
require_once __DIR__ . '/../config/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(isAdmin() ? '/admin/dashboard.php' : '/user/dashboard.php');
}

$emailSent = false;

// Handle forgot password form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email']);
    
    if (empty($email)) {
        showError('Please enter your email address');
    } else {
        $user = fetchSingle("SELECT id, name FROM users WHERE email = ?", [$email], 's');
        
        if ($user) {
            // Generate reset token
            $token = bin2hex(random_bytes(32));
            $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Delete old tokens for this email
            executeQuery("DELETE FROM password_resets WHERE email = ?", [$email], 's');
            
            // Insert new token
            executeQuery(
                "INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)",
                [$email, $token, $expires_at],
                'sss'
            );
            
            // In production, send email with reset link
            // For now, just show success message
            $emailSent = true;
            showSuccess('Password reset instructions have been sent to your email.');
        } else {
            // Don't reveal if email exists or not for security
            $emailSent = true;
            showSuccess('If the email exists, password reset instructions have been sent.');
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
    .auth-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, rgba(31, 41, 55, 0.05) 0%, rgba(55, 65, 81, 0.05) 100%);
        padding: 2rem;
    }
    
    .auth-box {
        background: white;
        padding: 3rem;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        max-width: 450px;
        width: 100%;
    }
    
    .auth-logo {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .auth-logo img {
        height: 60px;
        width: auto;
    }
    
    .auth-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .auth-header h1 {
        margin-bottom: 0.5rem;
        color: var(--text-dark);
    }
    
    .auth-header p {
        color: var(--text-light);
    }
{{ ... }}
        }
    }
</style>

<div class="auth-container">
    <div class="auth-box">
        <div class="auth-logo">
            <a href="<?php echo SITE_URL; ?>">
                <img src="<?php echo ASSETS_PATH; ?>/logo-tranparent.png" alt="<?php echo SITE_NAME; ?>">
            </a>
        </div>
        
        <div class="auth-header">
            <h1>Reset Password</h1>
            <p style="color: var(--text-light);">Enter your email to receive reset instructions</p>
        </div>
        
        <?php if (!$emailSent): ?>
            <form method="POST" action="">
                <div class="form-group">
                    <input type="email" id="email" name="email" required placeholder="your@email.com">
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">Send Reset Link</button>
            </form>
        <?php else: ?>
            <div class="success-message">
                <h3 style="margin-bottom: 0.5rem;">Check Your Email</h3>
                <p>We've sent password reset instructions to your email address. Please check your inbox and follow the link to reset your password.</p>
            </div>
        <?php endif; ?>
        
        <div class="auth-footer">
            Remember your password? <a href="<?php echo SITE_URL; ?>/auth/login.php">Login Here</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
