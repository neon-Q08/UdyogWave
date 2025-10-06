<?php
require_once __DIR__ . '/../config/config.php';

// Get course ID from URL
$courseId = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

if (!$courseId) {
    redirect('/pages/packages.php');
}

// Fetch course details
$course = fetchSingle("SELECT * FROM courses WHERE id = ?", [$courseId], 'i');

if (!$course) {
    redirect('/pages/packages.php');
}

// Handle checkout form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isLoggedIn()) {
        showError('Please login to complete your purchase');
        redirect('/auth/login.php');
    }
    
    $billing_name = sanitizeInput($_POST['billing_name']);
    $billing_email = sanitizeInput($_POST['billing_email']);
    $billing_phone = sanitizeInput($_POST['billing_phone']);
    $billing_address = sanitizeInput($_POST['billing_address']);
    $payment_method = sanitizeInput($_POST['payment_method']);
    
    // Validate required fields
    if (empty($billing_name) || empty($billing_email) || empty($billing_phone) || empty($billing_address)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $conn = getDBConnection();
            
            // Create order
            $orderNumber = 'UW' . date('Ymd') . rand(1000, 9999);
            $orderStatus = 'pending';
            $paymentStatus = 'pending';
            
            $stmt = $conn->prepare("INSERT INTO orders (user_id, course_id, order_number, amount, billing_name, billing_email, billing_phone, billing_address, payment_method, status, payment_status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("iisssssssss", $_SESSION['user_id'], $courseId, $orderNumber, $course['price'], $billing_name, $billing_email, $billing_phone, $billing_address, $payment_method, $orderStatus, $paymentStatus);
            
            if ($stmt->execute()) {
                $orderId = $conn->insert_id;
                
                // Simulate payment processing (in real app, integrate with payment gateway)
                if ($payment_method === 'razorpay') {
                    // Redirect to payment gateway
                    $redirectUrl = SITE_URL . '/pages/payment-success.php?order_id=' . $orderId;
                } else {
                    // For demo purposes, mark as paid immediately
                    $updateStmt = $conn->prepare("UPDATE orders SET payment_status = 'completed', status = 'completed' WHERE id = ?");
                    $updateStmt->bind_param("i", $orderId);
                    $updateStmt->execute();
                    
                    // Enroll user in course
                    $enrollStmt = $conn->prepare("INSERT INTO enrollments (user_id, course_id, enrolled_at) VALUES (?, ?, NOW()) ON DUPLICATE KEY UPDATE enrolled_at = NOW()");
                    $enrollStmt->bind_param("ii", $_SESSION['user_id'], $courseId);
                    $enrollStmt->execute();
                    
                    showSuccess('Order placed successfully! You now have access to the course.');
                    redirect('/user/courses.php');
                }
            } else {
                $error = 'Failed to create order. Please try again.';
            }
        } catch (Exception $e) {
            $error = 'An error occurred. Please try again.';
        }
    }
}

$pageTitle = 'Checkout - ' . $course['name'];
$pageDescription = 'Complete your purchase and start your entrepreneurial journey with UdyogWave.';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/universal-theme.php';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <h1>Complete Your Purchase</h1>
        <p>You're one step away from transforming your entrepreneurial journey</p>
    </div>
</section>

<!-- Checkout Section -->
<section class="section">
    <div class="container">
        <div class="grid-2">
            <!-- Order Summary -->
            <div class="card">
                <h2>Order Summary</h2>
                
                <div style="border-bottom: 1px solid var(--course-border); padding-bottom: 1.5rem; margin-bottom: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <div style="width: 80px; height: 80px; background: var(--course-primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem;">
                            📚
                        </div>
                        <div>
                            <h3 style="margin: 0; color: var(--course-text-primary);"><?php echo htmlspecialchars($course['name']); ?></h3>
                            <p style="margin: 0; color: var(--course-text-secondary); font-size: 0.9rem;"><?php echo htmlspecialchars($course['description']); ?></p>
                        </div>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: var(--course-text-secondary);">Course Price:</span>
                        <span style="font-weight: 600; color: var(--course-text-primary);"><?php echo formatPrice($course['price']); ?></span>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.5rem;">
                        <span style="color: var(--course-text-secondary);">Discount:</span>
                        <span style="color: #10b981; font-weight: 600;">-<?php echo formatPrice($course['price'] * 0.33); ?></span>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 1.25rem; font-weight: 700; color: var(--course-text-primary); border-top: 2px solid var(--course-border); padding-top: 1rem;">
                    <span>Total:</span>
                    <span style="background: var(--course-accent); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        <?php echo formatPrice($course['price']); ?>
                    </span>
                </div>
                
                <div style="margin-top: 1.5rem; padding: 1rem; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 8px;">
                    <h4 style="color: #10b981; margin-bottom: 0.5rem;">✅ What's Included:</h4>
                    <ul style="margin: 0; padding-left: 1rem; color: var(--course-text-secondary);">
                        <li>Lifetime access to course content</li>
                        <li>Personal business coach</li>
                        <li>24/7 community support</li>
                        <li>Certificate of completion</li>
                        <li>30-day money-back guarantee</li>
                    </ul>
                </div>
            </div>
            
            <!-- Checkout Form -->
            <div class="card">
                <h2>Billing Information</h2>
                
                <?php if (isset($error)): ?>
                    <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="billing_name">Full Name *</label>
                        <input type="text" id="billing_name" name="billing_name" value="<?php echo htmlspecialchars($billing_name ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="billing_email">Email Address *</label>
                        <input type="email" id="billing_email" name="billing_email" value="<?php echo htmlspecialchars($billing_email ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="billing_phone">Phone Number *</label>
                        <input type="tel" id="billing_phone" name="billing_phone" value="<?php echo htmlspecialchars($billing_phone ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="billing_address">Billing Address *</label>
                        <textarea id="billing_address" name="billing_address" rows="3" required><?php echo htmlspecialchars($billing_address ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="payment_method">Payment Method *</label>
                        <select id="payment_method" name="payment_method" required>
                            <option value="">Select payment method</option>
                            <option value="razorpay" <?php echo (($payment_method ?? '') === 'razorpay') ? 'selected' : ''; ?>>Credit/Debit Card (Razorpay)</option>
                            <option value="upi" <?php echo (($payment_method ?? '') === 'upi') ? 'selected' : ''; ?>>UPI Payment</option>
                            <option value="netbanking" <?php echo (($payment_method ?? '') === 'netbanking') ? 'selected' : ''; ?>>Net Banking</option>
                            <option value="wallet" <?php echo (($payment_method ?? '') === 'wallet') ? 'selected' : ''; ?>>Digital Wallet</option>
                        </select>
                    </div>
                    
                    <div style="margin: 2rem 0; padding: 1rem; background: var(--course-surface); border-radius: 8px;">
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                            <span style="color: #10b981;">🔒</span>
                            <span style="color: var(--course-text-primary); font-weight: 600;">Secure Payment</span>
                        </div>
                        <p style="margin: 0; color: var(--course-text-secondary); font-size: 0.9rem;">
                            Your payment information is encrypted and secure. We use industry-standard SSL encryption to protect your data.
                        </p>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.2rem; padding: 1.25rem;">
                        Complete Purchase - <?php echo formatPrice($course['price']); ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Security Section -->
<section class="section">
    <div class="container">
        <div class="grid-3">
            <div class="card" style="text-align: center;">
                <div style="width: 80px; height: 80px; background: var(--course-primary); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white; margin: 0 auto 1.5rem; box-shadow: var(--course-glow);">
                    🔒
                </div>
                <h3>Secure Payment</h3>
                <p>All transactions are protected with 256-bit SSL encryption and processed through secure payment gateways.</p>
            </div>
            
            <div class="card" style="text-align: center;">
                <div style="width: 80px; height: 80px; background: var(--course-secondary); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white; margin: 0 auto 1.5rem; box-shadow: var(--course-glow);">
                    ↩️
                </div>
                <h3>30-Day Guarantee</h3>
                <p>Not satisfied? Get a full refund within 30 days, no questions asked. Your success is our priority.</p>
            </div>
            
            <div class="card" style="text-align: center;">
                <div style="width: 80px; height: 80px; background: var(--course-accent); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white; margin: 0 auto 1.5rem; box-shadow: var(--course-glow);">
                    🚀
                </div>
                <h3>Instant Access</h3>
                <p>Get immediate access to your course materials and start your entrepreneurial journey right away.</p>
            </div>
        </div>
    </div>
</section>

<script>
// Checkout Form Enhancement
document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const form = document.querySelector('form');
    const submitBtn = form.querySelector('button[type="submit"]');
    
    // Real-time validation
    const inputs = form.querySelectorAll('input, select, textarea');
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
            submitBtn.innerHTML = 'Processing Payment...';
            submitBtn.disabled = true;
        } else {
            e.preventDefault();
        }
    });
    
    // Intersection Observer for animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });
    
    document.querySelectorAll('.card').forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease';
        setTimeout(() => {
            observer.observe(card);
        }, index * 100);
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
