<?php
$pageTitle = 'Terms of Service';
$pageDescription = 'Read the terms and conditions for using UdyogWave services.';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
    .policy-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin-top: 2rem;
        margin-bottom: 2rem;
    }
    
    .policy-header {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 2px solid var(--card-bg);
    }
    
    .policy-header h1 {
        background: var(--accent-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
    }
    
    .last-updated {
        color: var(--text-light);
        font-size: 14px;
    }
    
    .policy-content h2 {
        color: var(--text-dark);
        margin-top: 2rem;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid var(--card-bg);
    }
    
    .policy-content h3 {
        color: var(--brand-1);
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
    }
    
    .policy-content p {
        color: var(--text-dark);
        line-height: 1.7;
        margin-bottom: 1rem;
    }
    
    .policy-content ul {
        margin-bottom: 1rem;
        padding-left: 2rem;
    }
    
    .policy-content li {
        color: var(--text-dark);
        margin-bottom: 0.5rem;
        line-height: 1.6;
    }
    
    .contact-info {
        background: var(--card-bg);
        padding: 1.5rem;
        border-radius: 8px;
        margin-top: 2rem;
    }
</style>

<div class="container">
    <div class="policy-container">
        <div class="policy-header">
            <h1>Terms of Service</h1>
            <p class="last-updated">Last updated: <?php echo date('F d, Y'); ?></p>
        </div>
        
        <div class="policy-content">
            <h2>1. Acceptance of Terms</h2>
            <p>By accessing and using UdyogWave's services, you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to abide by the above, please do not use this service.</p>
            
            <h2>2. Description of Service</h2>
            <p>UdyogWave provides online entrepreneurship education, mentorship programs, and business development courses. Our services include:</p>
            <ul>
                <li>Online courses and educational content</li>
                <li>Mentorship and coaching services</li>
                <li>Community access and networking opportunities</li>
                <li>Business development resources</li>
            </ul>
            
            <h2>3. User Accounts</h2>
            <p>To access certain features of our service, you must register for an account. You agree to:</p>
            <ul>
                <li>Provide accurate and complete information</li>
                <li>Maintain the security of your password</li>
                <li>Accept responsibility for all activities under your account</li>
                <li>Notify us immediately of any unauthorized use</li>
            </ul>
            
            <h2>4. Payment Terms</h2>
            <h3>Course Fees</h3>
            <p>All course fees are clearly displayed before purchase. Prices are subject to change without notice, but changes will not affect existing enrollments.</p>
            
            <h3>Payment Processing</h3>
            <p>We use secure third-party payment processors. By providing payment information, you authorize us to charge the applicable fees.</p>
            
            <h3>Refund Policy</h3>
            <p>We offer a 30-day money-back guarantee from the date of purchase. Refund requests must be submitted through our support channels.</p>
            
            <h2>5. Intellectual Property Rights</h2>
            <p>All content provided through UdyogWave, including courses, materials, and resources, is protected by intellectual property laws. You may not:</p>
            <ul>
                <li>Reproduce, distribute, or sell course content</li>
                <li>Share login credentials with others</li>
                <li>Create derivative works from our content</li>
                <li>Use content for commercial purposes without permission</li>
            </ul>
            
            <h2>6. User Conduct</h2>
            <p>You agree not to use our services to:</p>
            <ul>
                <li>Violate any applicable laws or regulations</li>
                <li>Infringe on others' intellectual property rights</li>
                <li>Transmit harmful or malicious content</li>
                <li>Interfere with the proper functioning of our services</li>
                <li>Engage in any fraudulent activities</li>
            </ul>
            
            <h2>7. Privacy Policy</h2>
            <p>Your privacy is important to us. Please review our Privacy Policy, which also governs your use of our services, to understand our practices.</p>
            
            <h2>8. Disclaimers</h2>
            <p>Our services are provided "as is" without warranties of any kind. We do not guarantee:</p>
            <ul>
                <li>Specific business results or success</li>
                <li>Uninterrupted access to our services</li>
                <li>Error-free content or materials</li>
                <li>Compatibility with all devices or systems</li>
            </ul>
            
            <h2>9. Limitation of Liability</h2>
            <p>To the maximum extent permitted by law, UdyogWave shall not be liable for any indirect, incidental, special, or consequential damages resulting from your use of our services.</p>
            
            <h2>10. Termination</h2>
            <p>We may terminate or suspend your account and access to our services at our sole discretion, without prior notice, for conduct that we believe violates these Terms of Service.</p>
            
            <h2>11. Governing Law</h2>
            <p>These terms shall be governed by and construed in accordance with the laws of India, without regard to its conflict of law provisions.</p>
            
            <h2>12. Changes to Terms</h2>
            <p>We reserve the right to modify these terms at any time. We will notify users of any material changes via email or through our platform.</p>
            
            <h2>13. Contact Information</h2>
            <div class="contact-info">
                <p>If you have any questions about these Terms of Service, please contact us:</p>
                <ul>
                    <li>Email: legal@udyogwave.com</li>
                    <li>Phone: +91 98765 43210</li>
                    <li>Address: Mumbai, Maharashtra, India</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
