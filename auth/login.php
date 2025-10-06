<?php
require_once __DIR__ . '/../config/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(isAdmin() ? '/admin/dashboard.php' : '/user/dashboard.php');
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        showError('Please enter both email and password');
    } else {
        $user = fetchSingle("SELECT * FROM users WHERE email = ?", [$email], 's');
        
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            
            showSuccess('Login successful! Welcome back, ' . $user['name']);
            redirect($user['role'] === 'admin' ? '/admin/dashboard.php' : '/user/dashboard.php');
        } else {
            showError('Invalid email or password');
        }
    }
}

$pageTitle = 'Login - UdyogWave';
$pageDescription = 'Login to your UdyogWave account and continue your entrepreneurial journey.';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/universal-theme.php';
?>

<style>
    .auth-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 0;
        position: relative;
    }

    .auth-box {
        background: var(--course-surface);
        backdrop-filter: blur(20px);
        border: 1px solid var(--course-border);
        border-radius: 24px;
        padding: 3rem;
        box-shadow: var(--course-shadow);
        width: 100%;
        max-width: 450px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .auth-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--course-primary);
    }

    .auth-box:hover {
        transform: translateY(-5px);
        box-shadow: var(--course-shadow-hover);
        border-color: rgba(102, 126, 234, 0.3);
    }

    .auth-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .auth-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        background: var(--course-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-shadow: 0 0 30px rgba(102, 126, 234, 0.5);
        animation: titleGlow 3s ease-in-out infinite alternate;
    }

    @keyframes titleGlow {
        0% { filter: brightness(1); }
        100% { filter: brightness(1.2); }
    }

    .auth-header p {
        color: var(--course-text-secondary);
        font-size: 1.1rem;
        margin: 0;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--course-text-primary);
        font-weight: 500;
    }

    .form-group input {
        width: 100%;
        padding: 1rem 1.5rem;
        background: var(--course-surface);
        backdrop-filter: blur(20px);
        border: 1px solid var(--course-border);
        border-radius: 12px;
        color: var(--course-text-primary);
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-group input:focus {
        outline: none;
        border-color: rgba(102, 126, 234, 0.5);
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        background: var(--course-surface-hover);
    }

    .form-group input::placeholder {
        color: var(--course-text-muted);
    }

    .btn-full {
        width: 100%;
        padding: 1rem 2rem;
        background: var(--course-primary);
        border: none;
        border-radius: 25px;
        color: white;
        font-weight: 600;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .btn-full::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s ease;
    }

    .btn-full:hover::before {
        left: 100%;
    }

    .btn-full:hover {
        transform: translateY(-3px);
        box-shadow: var(--course-glow);
        text-decoration: none;
        color: white;
    }

    .auth-footer {
        text-align: center;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--course-border);
    }

    .auth-footer p {
        color: var(--course-text-secondary);
        margin-bottom: 1rem;
    }

    .auth-footer a {
        color: var(--course-text-primary);
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .auth-footer a:hover {
        color: var(--course-accent);
        text-decoration: underline;
    }

    .demo-credentials {
        background: rgba(79, 172, 254, 0.1);
        border: 1px solid rgba(79, 172, 254, 0.3);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .demo-credentials h3 {
        color: var(--course-accent);
        margin-bottom: 1rem;
        font-size: 1.1rem;
    }

    .demo-credentials p {
        color: var(--course-text-secondary);
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .demo-credentials strong {
        color: var(--course-text-primary);
    }

    @media (max-width: 768px) {
        .auth-container {
            padding: 1rem;
        }
        
        .auth-box {
            padding: 2rem;
            max-width: 100%;
        }
        
        .auth-header h1 {
            font-size: 2rem;
        }
    }
</style>

<div class="auth-container">
    <div class="auth-box">
        <div class="auth-header">
            <h1>Welcome Back</h1>
            <p>Login to continue your entrepreneurial journey</p>
        </div>

        <?php if (isset($_GET['demo'])): ?>
            <div class="demo-credentials">
                <h3>🚀 Demo Credentials</h3>
                <p><strong>Admin:</strong> admin@udyogwave.com / admin123</p>
                <p><strong>User:</strong> user@udyogwave.com / user123</p>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn-full">
                Login to Dashboard
            </button>
        </form>

        <div class="auth-footer">
            <p>Don't have an account? <a href="<?php echo SITE_URL; ?>/auth/register.php">Create one here</a></p>
            <p><a href="<?php echo SITE_URL; ?>/auth/forgot-password.php">Forgot your password?</a></p>
            <p><a href="<?php echo SITE_URL; ?>/auth/login.php?demo=1">View Demo Credentials</a></p>
        </div>
    </div>
</div>

<script>
// Enhanced Login Form
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const inputs = form.querySelectorAll('input');
    const submitBtn = form.querySelector('button[type="submit"]');

    // Real-time validation
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            if (this.style.borderColor === 'rgba(239, 68, 68, 0.5)') {
                validateField(this);
            }
        });
    });

    function validateField(field) {
        if (field.hasAttribute('required') && !field.value.trim()) {
            field.style.borderColor = 'rgba(239, 68, 68, 0.5)';
            return false;
        } else {
            field.style.borderColor = 'var(--course-border)';
            return true;
        }
    }

    // Form submission
    form.addEventListener('submit', function(e) {
        let isValid = true;
        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });

        if (isValid) {
            submitBtn.innerHTML = 'Logging in...';
            submitBtn.disabled = true;
        } else {
            e.preventDefault();
        }
    });

    // Auto-fill demo credentials
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('demo') === '1') {
        const demoCredentials = document.querySelector('.demo-credentials');
        if (demoCredentials) {
            demoCredentials.addEventListener('click', function(e) {
                if (e.target.tagName === 'P') {
                    const text = e.target.textContent;
                    if (text.includes('Admin:')) {
                        document.getElementById('email').value = 'admin@udyogwave.com';
                        document.getElementById('password').value = 'admin123';
                    } else if (text.includes('User:')) {
                        document.getElementById('email').value = 'user@udyogwave.com';
                        document.getElementById('password').value = 'user123';
                    }
                }
            });
        }
    }

    // Enhanced hover effects
    const authBox = document.querySelector('.auth-box');
    authBox.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-8px) scale(1.02)';
    });
    
    authBox.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
