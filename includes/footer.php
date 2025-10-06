    <!-- Footer -->
    <footer style="background: linear-gradient(135deg, var(--dark-bg) 0%, #0f172a 100%); color: white; padding: 3rem 0 1rem;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                <!-- About Section -->
                <div>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 1rem;">
                        <img src="<?php echo ASSETS_PATH; ?>/logo-tranparent.png" alt="<?php echo SITE_NAME; ?>" style="height: 40px;">
                        <span style="font-family: 'Poppins', sans-serif; font-size: 24px; font-weight: 700;"><?php echo SITE_NAME; ?></span>
                    </div>
                    <p style="color: #cbd5e1; line-height: 1.6;">
                        Empowering entrepreneurs to ride the wave of success. Transform your dreams into reality with expert mentorship and proven frameworks.
                    </p>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 style="margin-bottom: 1rem; font-size: 18px;">Quick Links</h4>
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 0.5rem;"><a href="<?php echo SITE_URL; ?>" style="color: #cbd5e1; text-decoration: none; transition: color 0.3s;">Home</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="<?php echo SITE_URL; ?>/pages/about.php" style="color: #cbd5e1; text-decoration: none; transition: color 0.3s;">About Us</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="<?php echo SITE_URL; ?>/pages/packages.php" style="color: #cbd5e1; text-decoration: none; transition: color 0.3s;">Packages</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="<?php echo SITE_URL; ?>/pages/testimonials.php" style="color: #cbd5e1; text-decoration: none; transition: color 0.3s;">Testimonials</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="<?php echo SITE_URL; ?>/pages/contact.php" style="color: #cbd5e1; text-decoration: none; transition: color 0.3s;">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Policies -->
                <div>
                    <h4 style="margin-bottom: 1rem; font-size: 18px;">Policies</h4>
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 0.5rem;"><a href="<?php echo SITE_URL; ?>/pages/privacy-policy.php" style="color: #cbd5e1; text-decoration: none; transition: color 0.3s;">Privacy Policy</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="<?php echo SITE_URL; ?>/pages/terms-of-service.php" style="color: #cbd5e1; text-decoration: none; transition: color 0.3s;">Terms of Service</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="<?php echo SITE_URL; ?>/pages/refund-policy.php" style="color: #cbd5e1; text-decoration: none; transition: color 0.3s;">Refund Policy</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 style="margin-bottom: 1rem; font-size: 18px;">Contact Us</h4>
                    <ul style="list-style: none; color: #cbd5e1;">
                        <li style="margin-bottom: 0.5rem;">📧 support@udyogwave.com</li>
                        <li style="margin-bottom: 0.5rem;">📞 +91 98765 43210</li>
                        <li style="margin-bottom: 0.5rem;">📍 Mumbai, Maharashtra, India</li>
                    </ul>
                    <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                        <a href="#" style="color: white; font-size: 24px; transition: transform 0.3s;">📘</a>
                        <a href="#" style="color: white; font-size: 24px; transition: transform 0.3s;">🐦</a>
                        <a href="#" style="color: white; font-size: 24px; transition: transform 0.3s;">📷</a>
                        <a href="#" style="color: white; font-size: 24px; transition: transform 0.3s;">💼</a>
                    </div>
                </div>
            </div>
            
            <div style="border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 1.5rem; text-align: center; color: #94a3b8;">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved. | Empowering Entrepreneurs Since 2020</p>
            </div>
        </div>
    </footer>
    
    <style>
        footer a:hover {
            color: var(--brand-primary) !important;
        }
    </style>
</body>
</html>
