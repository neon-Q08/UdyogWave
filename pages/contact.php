<?php
$pageTitle = 'Contact Us';
$pageDescription = 'Get in touch with UdyogWave for any questions, support, or partnership opportunities. We\'re here to help you succeed.';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/universal-theme.php';

// Handle form submission
$message = '';
$error = '';

if ($_POST) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message_text = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($subject) || empty($message_text)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            $conn = getDBConnection();
            $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message_text);
            
            if ($stmt->execute()) {
                $message = 'Thank you for your message! We\'ll get back to you within 24 hours.';
                // Clear form data
                $name = $email = $phone = $subject = $message_text = '';
            } else {
                $error = 'Sorry, there was an error sending your message. Please try again.';
            }
        } catch (Exception $e) {
            $error = 'Sorry, there was an error sending your message. Please try again.';
        }
    }
}
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <h1>Get in Touch</h1>
        <p>Have questions about our programs? Need support? Want to partner with us? We'd love to hear from you.</p>
    </div>
</section>

<!-- Contact Section -->
<section class="section">
    <div class="container">
        <div class="grid-2">
            <!-- Contact Form -->
            <div class="card">
                <h2>Send us a Message</h2>
                <p>Fill out the form below and we'll get back to you as soon as possible.</p>
                
                <?php if ($error): ?>
                    <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($message): ?>
                    <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); color: #10b981; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <select id="subject" name="subject" required>
                            <option value="">Select a subject</option>
                            <option value="General Inquiry" <?php echo (($subject ?? '') === 'General Inquiry') ? 'selected' : ''; ?>>General Inquiry</option>
                            <option value="Course Information" <?php echo (($subject ?? '') === 'Course Information') ? 'selected' : ''; ?>>Course Information</option>
                            <option value="Technical Support" <?php echo (($subject ?? '') === 'Technical Support') ? 'selected' : ''; ?>>Technical Support</option>
                            <option value="Partnership" <?php echo (($subject ?? '') === 'Partnership') ? 'selected' : ''; ?>>Partnership</option>
                            <option value="Other" <?php echo (($subject ?? '') === 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="5" required><?php echo htmlspecialchars($message_text ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                </form>
            </div>
            
            <!-- Contact Information -->
            <div class="card">
                <h2>Contact Information</h2>
                <p>Here are the different ways you can reach us:</p>
                
                <div style="margin-bottom: 2rem;">
                    <h3 style="color: var(--course-accent); margin-bottom: 1rem;">📧 Email</h3>
                    <p style="margin-bottom: 1rem;">
                        <strong>General Inquiries:</strong><br>
                        <a href="mailto:info@udyogwave.com" style="color: var(--course-text-primary); text-decoration: none;">info@udyogwave.com</a>
                    </p>
                    <p style="margin-bottom: 1rem;">
                        <strong>Support:</strong><br>
                        <a href="mailto:support@udyogwave.com" style="color: var(--course-text-primary); text-decoration: none;">support@udyogwave.com</a>
                    </p>
                    <p>
                        <strong>Partnerships:</strong><br>
                        <a href="mailto:partnerships@udyogwave.com" style="color: var(--course-text-primary); text-decoration: none;">partnerships@udyogwave.com</a>
                    </p>
                </div>
                
                <div style="margin-bottom: 2rem;">
                    <h3 style="color: var(--course-accent); margin-bottom: 1rem;">📱 Phone</h3>
                    <p style="margin-bottom: 1rem;">
                        <strong>Customer Support:</strong><br>
                        <a href="tel:+91-9876543210" style="color: var(--course-text-primary); text-decoration: none;">+91 98765 43210</a>
                    </p>
                    <p>
                        <strong>Business Hours:</strong><br>
                        Monday - Friday: 9:00 AM - 6:00 PM IST<br>
                        Saturday: 10:00 AM - 4:00 PM IST
                    </p>
                </div>
                
                <div style="margin-bottom: 2rem;">
                    <h3 style="color: var(--course-accent); margin-bottom: 1rem;">📍 Address</h3>
                    <p>
                        UdyogWave Technologies<br>
                        123 Innovation Hub<br>
                        Bangalore, Karnataka 560001<br>
                        India
                    </p>
                </div>
                
                <div>
                    <h3 style="color: var(--course-accent); margin-bottom: 1rem;">🕒 Response Time</h3>
                    <ul class="feature-list" style="margin: 0;">
                        <li>Email: Within 24 hours</li>
                        <li>Phone: Immediate during business hours</li>
                        <li>WhatsApp: Within 2 hours</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section">
    <div class="container">
        <div class="card" style="text-align: center; margin-bottom: 3rem;">
            <h2>Frequently Asked Questions</h2>
            <p>Quick answers to common questions</p>
        </div>
        
        <div class="grid-auto">
            <div class="card">
                <h3>How quickly will I see results?</h3>
                <p>Most students start seeing results within the first 30 days of implementing our frameworks. However, building a successful business typically takes 3-6 months of consistent effort.</p>
            </div>
            
            <div class="card">
                <h3>Do you offer refunds?</h3>
                <p>Yes! We offer a 30-day money-back guarantee on all our courses. If you're not satisfied, we'll refund your investment, no questions asked.</p>
            </div>
            
            <div class="card">
                <h3>Is there ongoing support?</h3>
                <p>Absolutely! All our students get lifetime access to our community, monthly Q&A sessions, and ongoing mentorship support.</p>
            </div>
            
            <div class="card">
                <h3>Can I learn at my own pace?</h3>
                <p>Yes! Our courses are designed for self-paced learning. You can access the content anytime, anywhere, and learn at your own speed.</p>
            </div>
        </div>
    </div>
</section>

<script>
// Form Enhancement
document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const form = document.querySelector('form');
    const inputs = form.querySelectorAll('input, select, textarea');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.hasAttribute('required') && !this.value.trim()) {
                this.style.borderColor = 'rgba(239, 68, 68, 0.5)';
            } else {
                this.style.borderColor = 'var(--course-border)';
            }
        });
        
        input.addEventListener('input', function() {
            if (this.style.borderColor === 'rgba(239, 68, 68, 0.5)') {
                this.style.borderColor = 'var(--course-border)';
            }
        });
    });
    
    // Form submission animation
    form.addEventListener('submit', function(e) {
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.innerHTML = 'Sending...';
        submitBtn.disabled = true;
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
