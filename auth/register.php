<?php
require_once __DIR__ . '/../config/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(isAdmin() ? '/admin/dashboard.php' : '/user/dashboard.php');
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    $errors = [];
    
    // Validation
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    } else {
        // Check if email already exists
        $existingUser = fetchSingle("SELECT id FROM users WHERE email = ?", [$email], 's');
        if ($existingUser) {
            $errors[] = 'Email already registered';
        }
    }
    
    if (empty($phone)) {
        $errors[] = 'Phone number is required';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }
    
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match';
    }
    
    if (empty($errors)) {
        try {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $affiliateCode = 'UW' . strtoupper(substr(md5($email), 0, 8));
            
            $conn = getDBConnection();
            $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password_hash, affiliate_code, role, created_at) VALUES (?, ?, ?, ?, ?, 'user', NOW())");
            $stmt->bind_param("sssss", $name, $email, $phone, $passwordHash, $affiliateCode);
            
            if ($stmt->execute()) {
                showSuccess('Registration successful! Please login with your credentials.');
                redirect('/auth/login.php');
            } else {
                showError('Registration failed. Please try again.');
            }
        } catch (Exception $e) {
            showError('Registration failed. Please try again.');
        }
    } else {
        showError(implode('<br>', $errors));
    }
}

$pageTitle = 'Register - UdyogWave';
$pageDescription = 'Create your UdyogWave account and start your entrepreneurial journey today.';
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
        max-width: 520px;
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

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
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
        
        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="auth-container">
    <div class="auth-box">
        <div class="auth-header">
            <h1>Join UdyogWave</h1>
            <p>Start your entrepreneurial journey today</p>
        </div>

        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" placeholder="Create a password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                </div>
            </div>

            <button type="submit" class="btn-full">
                Create Account
            </button>
        </form>

        <div class="auth-footer">
            <p>Already have an account? <a href="<?php echo SITE_URL; ?>/auth/login.php">Login here</a></p>
            <p>By creating an account, you agree to our <a href="<?php echo SITE_URL; ?>/pages/terms-of-service.php">Terms of Service</a> and <a href="<?php echo SITE_URL; ?>/pages/privacy-policy.php">Privacy Policy</a></p>
        </div>
    </div>
</div>

<script>
// Enhanced Registration Form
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
        const value = field.value.trim();
        let isValid = true;

        if (field.hasAttribute('required') && !value) {
            isValid = false;
        } else if (field.type === 'email' && value && !isValidEmail(value)) {
            isValid = false;
        } else if (field.name === 'password' && value && value.length < 6) {
            isValid = false;
        } else if (field.name === 'confirm_password' && value) {
            const password = document.getElementById('password').value;
            if (value !== password) {
                isValid = false;
            }
        }

        field.style.borderColor = isValid ? 'var(--course-border)' : 'rgba(239, 68, 68, 0.5)';
        return isValid;
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    // Password confirmation validation
    document.getElementById('confirm_password').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirmPassword = this.value;
        
        if (confirmPassword && password !== confirmPassword) {
            this.style.borderColor = 'rgba(239, 68, 68, 0.5)';
        } else {
            this.style.borderColor = 'var(--course-border)';
        }
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        let isValid = true;
        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });

        if (isValid) {
            submitBtn.innerHTML = 'Creating Account...';
            submitBtn.disabled = true;
        } else {
            e.preventDefault();
        }
    });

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
