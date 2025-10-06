<?php
$pageTitle = 'Privacy Policy';
$pageDescription = 'Learn how UdyogWave protects your privacy and handles your personal information.';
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
            <h1>Privacy Policy</h1>
            <p class="last-updated">Last updated: <?php echo date('F d, Y'); ?></p>
        </div>
        
        <div class="policy-content">
            <h2>1. Information We Collect</h2>
            <p>At UdyogWave, we collect information you provide directly to us, such as when you create an account, enroll in courses, or contact us for support.</p>
            
            <h3>Personal Information</h3>
            <ul>
                <li>Name and contact information (email address, phone number)</li>
                <li>Billing and payment information</li>
                <li>Course progress and learning data</li>
                <li>Communications with our support team</li>
            </ul>
            
            <h3>Automatically Collected Information</h3>
            <ul>
                <li>Device and browser information</li>
                <li>IP address and location data</li>
                <li>Usage patterns and preferences</li>
                <li>Cookies and similar tracking technologies</li>
            </ul>
            
            <h2>2. How We Use Your Information</h2>
            <p>We use the information we collect to:</p>
            <ul>
                <li>Provide, maintain, and improve our services</li>
                <li>Process transactions and send related information</li>
                <li>Send you technical notices and support messages</li>
                <li>Communicate with you about products, services, and events</li>
                <li>Monitor and analyze trends and usage</li>
                <li>Detect, investigate, and prevent fraudulent activities</li>
            </ul>
            
            <h2>3. Information Sharing and Disclosure</h2>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy:</p>
            
            <h3>Service Providers</h3>
            <p>We may share your information with third-party service providers who perform services on our behalf, such as payment processing, data analysis, and customer service.</p>
            
            <h3>Legal Requirements</h3>
            <p>We may disclose your information if required to do so by law or in response to valid requests by public authorities.</p>
            
            <h2>4. Data Security</h2>
            <p>We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.</p>
            
            <h2>5. Your Rights and Choices</h2>
            <p>You have the following rights regarding your personal information:</p>
            <ul>
                <li>Access and update your account information</li>
                <li>Request deletion of your personal data</li>
                <li>Opt-out of marketing communications</li>
                <li>Request a copy of your data</li>
                <li>Object to processing of your data</li>
            </ul>
            
            <h2>6. Cookies and Tracking Technologies</h2>
            <p>We use cookies and similar tracking technologies to collect and use personal information about you. You can control cookies through your browser settings, but disabling cookies may affect the functionality of our services.</p>
            
            <h2>7. Children's Privacy</h2>
            <p>Our services are not intended for children under 13 years of age. We do not knowingly collect personal information from children under 13.</p>
            
            <h2>8. International Data Transfers</h2>
            <p>Your information may be transferred to and processed in countries other than your country of residence. We ensure appropriate safeguards are in place to protect your data.</p>
            
            <h2>9. Changes to This Policy</h2>
            <p>We may update this privacy policy from time to time. We will notify you of any changes by posting the new policy on this page and updating the "last updated" date.</p>
            
            <h2>10. Contact Us</h2>
            <div class="contact-info">
                <p>If you have any questions about this Privacy Policy, please contact us:</p>
                <ul>
                    <li>Email: privacy@udyogwave.com</li>
                    <li>Phone: +91 98765 43210</li>
                    <li>Address: Mumbai, Maharashtra, India</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
