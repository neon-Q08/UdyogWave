<?php
require_once __DIR__ . '/../config/config.php';
$currentUser = getCurrentUser();
$error = getError();
$success = getSuccess();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME . ' - Ride the Wave of Success'; ?></title>
    <meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : 'Transform your entrepreneurial dreams into reality with UdyogWave. Expert mentorship, structured curriculum, and proven framework for success.'; ?>">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <style>
        :root {
            --brand-primary: #1f2937;
            --brand-secondary: #374151;
            --brand-accent: #4b5563;
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
            --muted: #6b7280;
            --bg: #f9fafb;
            --card-bg: #fafbfc;
            --header-bg: #111827;
            --dark-bg: #111827;
            --text-dark: #111827;
            --text-light: #6b7280;
            --text-white: #ffffff;
            --border-light: #e5e7eb;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            line-height: 1.5;
            color: var(--text-dark);
            background: var(--bg);
            padding-top: 80px; /* Account for fixed navbar */
            scroll-behavior: smooth;
        }
        
        /* Ensure proper spacing for all sections */
        .section:first-of-type {
            margin-top: 0;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            line-height: 1.2;
        }
        
        h1 { font-size: 48px; }
        h2 { font-size: 34px; }
        h3 { font-size: 28px; }
        h4 { font-size: 20px; }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Professional Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(17, 24, 39, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            z-index: 10000;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .navbar.scrolled {
            background: rgba(17, 24, 39, 0.98);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-bottom-color: rgba(255, 255, 255, 0.15);
        }
        
        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .nav-logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: var(--text-white);
        }
        
        .nav-logo img {
            height: 45px;
            width: auto;
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
        }
        
        .nav-menu a {
            text-decoration: none;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            position: relative;
            padding: 0.5rem 0;
        }
        
        .nav-menu a:hover {
            color: white;
        }
        
        .nav-menu a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: width 0.3s ease;
        }
        
        .nav-menu a:hover::after {
            width: 100%;
        }
        
        .nav-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .btn {
            padding: 0.625rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-block;
            text-align: center;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        .btn-outline {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        
        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateY(-1px);
        }
        
        .user-menu {
            position: relative;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--brand-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            cursor: pointer;
        }
        
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--text-dark);
        }
        
        /* Alert Messages */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin: 1rem 0;
            font-weight: 500;
        }
        
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border-left: 4px solid var(--success);
        }
        
        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border-left: 4px solid var(--danger);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            h1 { font-size: 32px; }
            h2 { font-size: 24px; }
            h3 { font-size: 20px; }
            
            .nav-menu {
                display: none;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .nav-actions {
                gap: 0.5rem;
            }
            
            .btn {
                padding: 0.5rem 1rem;
                font-size: 14px;
            }
        }
        
        /* 🏆 Premium Loading Animation */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .loading-overlay.fade-out {
            opacity: 0;
            visibility: hidden;
        }

        .loading-container {
            text-align: center;
            position: relative;
        }

        .loading-logo {
            width: 120px;
            height: 120px;
            margin: 0 auto 2rem;
            position: relative;
            animation: logoFloat 3s ease-in-out infinite;
        }

        .loading-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 0 20px rgba(102, 126, 234, 0.5));
        }

        .loading-pulse {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 150px;
            height: 150px;
            border: 2px solid rgba(102, 126, 234, 0.3);
            border-radius: 50%;
            animation: pulseExpand 2s ease-in-out infinite;
        }

        .loading-pulse:nth-child(2) {
            width: 180px;
            height: 180px;
            border-color: rgba(240, 147, 251, 0.3);
            animation-delay: 0.5s;
        }

        .loading-pulse:nth-child(3) {
            width: 210px;
            height: 210px;
            border-color: rgba(79, 172, 254, 0.3);
            animation-delay: 1s;
        }

        .loading-text {
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
            margin-top: 1rem;
            opacity: 0;
            animation: textFadeIn 1s ease-in-out 0.5s forwards;
        }

        .loading-dots {
            display: inline-block;
            animation: dotsPulse 1.5s ease-in-out infinite;
        }

        @keyframes logoFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(2deg); }
        }

        @keyframes pulseExpand {
            0% {
                transform: translate(-50%, -50%) scale(0.8);
                opacity: 1;
            }
            100% {
                transform: translate(-50%, -50%) scale(1.2);
                opacity: 0;
            }
        }

        @keyframes textFadeIn {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @keyframes dotsPulse {
            0%, 20% { opacity: 0; }
            50% { opacity: 1; }
            100% { opacity: 0; }
        }
        
        /* 🏆 Universal Award-Winning Theme */
        :root {
            --course-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --course-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --course-accent: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --course-dark: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
            --course-surface: rgba(255, 255, 255, 0.05);
            --course-surface-hover: rgba(255, 255, 255, 0.1);
            --course-border: rgba(255, 255, 255, 0.1);
            --course-text-primary: #ffffff;
            --course-text-secondary: rgba(255, 255, 255, 0.8);
            --course-text-muted: rgba(255, 255, 255, 0.6);
            --course-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            --course-shadow-hover: 0 16px 48px rgba(0, 0, 0, 0.4);
            --course-glow: 0 0 20px rgba(102, 126, 234, 0.3);
        }

        /* Universal Theme Body Styles */
        body.universal-theme {
            background: var(--course-dark);
            color: var(--course-text-primary);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body.universal-theme::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.2) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        /* Universal Theme Cards */
        .card {
            background: var(--course-surface);
            backdrop-filter: blur(20px);
            border: 1px solid var(--course-border);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--course-shadow);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--course-secondary);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--course-shadow-hover);
            border-color: rgba(240, 147, 251, 0.3);
        }

        .card h2, .card h3 {
            color: var(--course-text-primary);
            font-weight: 700;
            margin-bottom: 1.5rem;
            background: var(--course-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .card p {
            color: var(--course-text-secondary);
            line-height: 1.7;
        }

        /* Universal Theme Buttons */
        .btn-primary {
            background: var(--course-primary);
            border: none;
            color: white;
            padding: 1rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            box-shadow: var(--course-shadow);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--course-glow);
            text-decoration: none;
            color: white;
        }

        /* Floating Hero Animations */
        .hero-title {
            animation: heroFloat 4s ease-in-out infinite;
            will-change: transform;
        }

        @keyframes heroFloat {
            0%, 100% { 
                transform: translateY(0px) scale(1); 
                filter: brightness(1);
            }
            25% { 
                transform: translateY(-8px) scale(1.02); 
                filter: brightness(1.1);
            }
            50% { 
                transform: translateY(-12px) scale(1.03); 
                filter: brightness(1.2);
            }
            75% { 
                transform: translateY(-6px) scale(1.01); 
                filter: brightness(1.1);
            }
        }

        .hero-subtitle {
            animation: subtitleFloat 5s ease-in-out infinite;
            animation-delay: 0.5s;
        }

        @keyframes subtitleFloat {
            0%, 100% { 
                transform: translateY(0px); 
                opacity: 0.9;
            }
            50% { 
                transform: translateY(-5px); 
                opacity: 1;
            }
        }

        .hero-actions {
            animation: actionsFloat 6s ease-in-out infinite;
            animation-delay: 1s;
        }

        @keyframes actionsFloat {
            0%, 100% { 
                transform: translateY(0px) scale(1); 
            }
            50% { 
                transform: translateY(-3px) scale(1.02); 
            }
        }
        
        /* 🏆 Award-Winning Toast Notification System */
        .toast-container {
            position: fixed;
            top: 2rem;
            right: 2rem;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            max-width: 400px;
        }
        
        .toast {
            background: rgba(255, 255, 255, 0.95);
            border-radius: var(--radius-xl);
            padding: 1rem 1.5rem;
            box-shadow: var(--shadow-2xl);
            border: 2px solid transparent;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            transform: translateX(100%);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            min-width: 300px;
        }
        
        .toast.show {
            transform: translateX(0);
            opacity: 1;
        }
        
        .toast.success {
            border-left: 4px solid #10b981;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(255, 255, 255, 0.95) 100%);
        }
        
        .toast.error {
            border-left: 4px solid #ef4444;
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(255, 255, 255, 0.95) 100%);
        }
        
        .toast.warning {
            border-left: 4px solid #f59e0b;
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(255, 255, 255, 0.95) 100%);
        }
        
        .toast::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            z-index: -1;
        }
        
        .toast-content {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .toast-icon {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            flex-shrink: 0;
            margin-top: 2px;
        }
        
        .toast.success .toast-icon {
            background: #10b981;
            color: white;
        }
        
        .toast.error .toast-icon {
            background: #ef4444;
            color: white;
        }
        
        .toast.warning .toast-icon {
            background: #f59e0b;
            color: white;
        }
        
        .toast-text {
            flex: 1;
        }
        
        .toast-title {
            font-weight: 700;
            font-size: 0.875rem;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }
        
        .toast-message {
            font-size: 0.875rem;
            color: var(--text-secondary);
            line-height: 1.5;
        }
        
        .toast-close {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            padding: 0;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s ease;
            flex-shrink: 0;
            margin-top: 2px;
        }
        
        .toast-close:hover {
            background: rgba(0, 0, 0, 0.1);
            color: var(--text-primary);
        }
        
        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 0 0 var(--radius-xl) var(--radius-xl);
            animation: toastProgress 5s linear forwards;
        }
        
        @keyframes toastProgress {
            from { width: 100%; }
            to { width: 0%; }
        }
        
        /* Mobile responsive */
        @media (max-width: 768px) {
            .toast-container {
                top: 1rem;
                right: 1rem;
                left: 1rem;
                max-width: none;
            }
            
            .toast {
                min-width: auto;
            }
        }
    </style>
</head>
<body class="universal-theme">
    <!-- Premium Loading Animation -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-container">
            <div class="loading-logo">
                <div class="loading-pulse"></div>
                <div class="loading-pulse"></div>
                <div class="loading-pulse"></div>
                <img src="<?php echo ASSETS_PATH; ?>/logo-tranparent.png" alt="UdyogWave Logo">
            </div>
            <div class="loading-text">
                Loading<span class="loading-dots">...</span>
            </div>
        </div>
    </div>
    
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="<?php echo SITE_URL; ?>" class="nav-logo">
                <img src="<?php echo ASSETS_PATH; ?>/logo-tranparent.png" alt="<?php echo SITE_NAME; ?> Logo">
            </a>
            
            <ul class="nav-menu">
                <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
                <li><a href="<?php echo SITE_URL; ?>/pages/about.php">About</a></li>
                <li><a href="<?php echo SITE_URL; ?>/pages/packages.php">Packages</a></li>
                <li><a href="<?php echo SITE_URL; ?>/pages/testimonials.php">Testimonials</a></li>
                <li><a href="<?php echo SITE_URL; ?>/pages/contact.php">Contact</a></li>
            </ul>
            
            <div class="nav-actions">
                <?php if (isLoggedIn()): ?>
                    <a href="<?php echo SITE_URL; ?>/<?php echo isAdmin() ? 'admin' : 'user'; ?>/dashboard.php" class="btn btn-primary">
                        Dashboard
                    </a>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>/auth/login.php" class="btn btn-outline">Login</a>
                    <a href="<?php echo SITE_URL; ?>/pages/packages.php" class="btn btn-primary">Explore Packages</a>
                <?php endif; ?>
                <button class="mobile-menu-btn">☰</button>
            </div>
        </div>
    </nav>
    
    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>
    
    <!-- Toast Messages from PHP -->
    <?php if ($error): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showToast('error', 'Error', '<?php echo addslashes($error); ?>');
            });
        </script>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showToast('success', 'Success', '<?php echo addslashes($success); ?>');
            });
        </script>
    <?php endif; ?>
    
    <script>
        // Premium Loading Animation
        document.addEventListener('DOMContentLoaded', function() {
            const loadingOverlay = document.getElementById('loadingOverlay');
            
            // Hide loading animation after page is fully loaded
            window.addEventListener('load', function() {
                setTimeout(() => {
                    if (loadingOverlay) {
                        loadingOverlay.classList.add('fade-out');
                        // Remove from DOM after fade animation
                        setTimeout(() => {
                            loadingOverlay.remove();
                        }, 500);
                    }
                }, 1500); // Show for at least 1.5 seconds
            });
            
            // Fallback: hide loading after 3 seconds regardless
            setTimeout(() => {
                if (loadingOverlay && !loadingOverlay.classList.contains('fade-out')) {
                    loadingOverlay.classList.add('fade-out');
                    setTimeout(() => {
                        loadingOverlay.remove();
                    }, 500);
                }
            }, 3000);
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // 🏆 Award-Winning Toast Notification System
        function showToast(type, title, message, duration = 5000) {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            
            const icon = type === 'success' ? '✓' : type === 'error' ? '✕' : '⚠';
            
            toast.innerHTML = `
                <div class="toast-content">
                    <div class="toast-icon">${icon}</div>
                    <div class="toast-text">
                        <div class="toast-title">${title}</div>
                        <div class="toast-message">${message}</div>
                    </div>
                    <button class="toast-close" onclick="hideToast(this.parentElement.parentElement)">×</button>
                </div>
                <div class="toast-progress"></div>
            `;
            
            container.appendChild(toast);
            
            // Trigger animation
            setTimeout(() => toast.classList.add('show'), 100);
            
            // Auto hide
            setTimeout(() => hideToast(toast), duration);
        }
        
        function hideToast(toast) {
            if (!toast) return;
            
            toast.classList.remove('show');
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.parentElement.removeChild(toast);
                }
            }, 400);
        }
        
        // Global functions for easy use
        window.showToast = showToast;
        window.hideToast = hideToast;
    </script>
