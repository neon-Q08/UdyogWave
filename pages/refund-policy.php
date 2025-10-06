<?php
$pageTitle = 'Refund Policy';
$pageDescription = 'Learn about UdyogWave\'s refund policy and how to request refunds for our courses.';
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
    
    .highlight-box {
        background: #f0f9ff;
        border-left: 4px solid var(--brand-1);
        padding: 1.5rem;
        margin: 1.5rem 0;
        border-radius: 0 8px 8px 0;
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
            <h1>Refund Policy</h1>
            <p class="last-updated">Last updated: <?php echo date('F d, Y'); ?></p>
        </div>
        
        <div class="policy-content">
            <div class="highlight-box">
                <h3>30-Day Money-Back Guarantee</h3>
                <p>We stand behind the quality of our courses. If you're not completely satisfied with your purchase, we offer a full refund within 30 days of your enrollment date.</p>
            </div>
            
            <h2>1. Refund Eligibility</h2>
            <p>You are eligible for a full refund if:</p>
            <ul>
                <li>You request the refund within 30 days of purchase</li>
                <li>You have completed less than 30% of the course content</li>
                <li>You have not downloaded any course certificates</li>
                <li>The refund request is made in good faith</li>
            </ul>
            
            <h2>2. Non-Refundable Items</h2>
            <p>The following items are not eligible for refunds:</p>
            <ul>
                <li>Courses purchased more than 30 days ago</li>
                <li>Courses that have been completed (100% progress)</li>
                <li>One-on-one mentoring sessions that have been conducted</li>
                <li>Physical materials that have been shipped</li>
                <li>Promotional or discounted courses (case-by-case basis)</li>
            </ul>
            
            <h2>3. How to Request a Refund</h2>
            <p>To request a refund, please follow these steps:</p>
            <ul>
                <li>Contact our support team at support@udyogwave.com</li>
                <li>Include your order number and reason for refund</li>
                <li>Provide your registered email address</li>
                <li>Allow 3-5 business days for processing</li>
            </ul>
            
            <h2>4. Refund Processing</h2>
            <h3>Processing Time</h3>
            <p>Approved refunds will be processed within 5-7 business days after approval. The refund will be credited to your original payment method.</p>
            
            <h3>Payment Method Refunds</h3>
            <ul>
                <li><strong>Credit/Debit Cards:</strong> 5-10 business days</li>
                <li><strong>UPI/Digital Wallets:</strong> 2-5 business days</li>
                <li><strong>Net Banking:</strong> 3-7 business days</li>
            </ul>
            
            <h2>5. Partial Refunds</h2>
            <p>In certain circumstances, we may offer partial refunds:</p>
            <ul>
                <li>If you've completed 30-50% of the course content</li>
                <li>For technical issues that significantly impact learning</li>
                <li>For courses with lifetime access after significant usage</li>
            </ul>
            
            <h2>6. Special Circumstances</h2>
            <h3>Technical Issues</h3>
            <p>If you experience technical difficulties that prevent you from accessing course content, we will work to resolve the issue. If unresolvable, a full refund may be provided regardless of the 30-day limit.</p>
            
            <h3>Medical or Emergency Situations</h3>
            <p>We understand that unexpected circumstances arise. In cases of medical emergencies or other serious situations, please contact us to discuss your options.</p>
            
            <h2>7. Course Access After Refund</h2>
            <p>Once a refund is processed:</p>
            <ul>
                <li>Your access to the course will be immediately revoked</li>
                <li>You will no longer receive course updates or support</li>
                <li>Any certificates earned will be invalidated</li>
                <li>Access to course community forums will be removed</li>
            </ul>
            
            <h2>8. Dispute Resolution</h2>
            <p>If you're not satisfied with our refund decision, you may:</p>
            <ul>
                <li>Request a review from our customer service manager</li>
                <li>Provide additional documentation supporting your case</li>
                <li>Escalate to our management team for final review</li>
            </ul>
            
            <h2>9. Fraudulent Refund Requests</h2>
            <p>We reserve the right to deny refund requests that appear fraudulent or abusive. This includes:</p>
            <ul>
                <li>Multiple refund requests from the same user</li>
                <li>Requests made after completing the majority of course content</li>
                <li>Attempts to circumvent our refund policy</li>
            </ul>
            
            <h2>10. Changes to This Policy</h2>
            <p>We may update this refund policy from time to time. Any changes will be posted on this page with an updated revision date. Continued use of our services after changes constitutes acceptance of the new policy.</p>
            
            <h2>11. Contact Us</h2>
            <div class="contact-info">
                <p>For refund requests or questions about this policy, please contact us:</p>
                <ul>
                    <li><strong>Email:</strong> support@udyogwave.com</li>
                    <li><strong>Phone:</strong> +91 98765 43210</li>
                    <li><strong>Hours:</strong> Monday-Friday, 9:00 AM - 6:00 PM IST</li>
                    <li><strong>Response Time:</strong> Within 24 hours</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
