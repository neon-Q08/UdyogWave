<?php
require_once __DIR__ . '/../config/config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('/auth/login.php');
}

if (isAdmin()) {
    redirect('/admin/dashboard.php');
}

$user = getCurrentUser();

// Generate unique affiliate code if not exists
$affiliateCode = 'UW' . str_pad($user['id'], 6, '0', STR_PAD_LEFT);
$affiliateLink = SITE_URL . '?ref=' . $affiliateCode;

$pageTitle = 'Affiliate Link';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
    .dashboard-container {
        display: flex;
        min-height: calc(100vh - 120px);
    }
    
    .sidebar {
        width: 280px;
        background: var(--premium-gradient);
        color: white;
        padding: 0;
        min-height: 100vh;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-xl);
    }
    
    .sidebar::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 20% 20%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.1) 0%, transparent 50%);
        z-index: 0;
    }
    
    .sidebar > * {
        position: relative;
        z-index: 1;
    }
    
    .sidebar-header {
        padding: 0 1.5rem;
        margin-bottom: 2rem;
        text-align: center;
    }
    
    .user-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: var(--accent-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        font-weight: 700;
        margin: 0 auto 1rem;
    }
    
    .sidebar-nav {
        list-style: none;
    }
    
    .sidebar-nav li {
        margin-bottom: 0.5rem;
    }
    
    .sidebar-nav a {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.5rem;
        color: #cbd5e1;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .sidebar-nav a:hover,
    .sidebar-nav a.active {
        background: rgba(59, 130, 246, 0.2);
        color: white;
    }
    
    .main-content {
        flex: 1;
        padding: 2rem;
        background: var(--card-bg);
    }
    
    .affiliate-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        margin-bottom: 2rem;
    }
    
    .affiliate-header {
        text-align: center;
        margin-bottom: 2rem;
        padding: 2rem;
        background: var(--accent-gradient);
        color: white;
        border-radius: 12px;
    }
    
    .affiliate-code {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 0.5rem;
        font-family: monospace;
    }
    
    .link-box {
        background: var(--card-bg);
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        position: relative;
    }
    
    .link-input {
        width: 100%;
        background: transparent;
        border: none;
        font-size: 16px;
        color: var(--text-dark);
        outline: none;
        padding-right: 100px;
    }
    
    .copy-btn {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: var(--accent-gradient);
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
    }
    
    .copy-btn:hover {
        opacity: 0.9;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        text-align: center;
    }
    
    .stat-number {
        font-size: 24px;
        font-weight: 700;
        color: var(--brand-1);
        margin-bottom: 0.5rem;
    }
    
    .stat-label {
        color: var(--text-light);
        font-size: 14px;
    }
    
    .share-buttons {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
        margin-top: 2rem;
    }
    
    .share-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 1rem;
        border-radius: 8px;
        text-decoration: none;
        color: white;
        font-weight: 600;
        transition: transform 0.3s ease;
    }
    
    .share-btn:hover {
        transform: translateY(-2px);
    }
    
    .share-whatsapp { background: #25d366; }
    .share-telegram { background: #0088cc; }
    .share-facebook { background: #1877f2; }
    .share-twitter { background: #1da1f2; }
    .share-email { background: #ea4335; }
    .share-sms { background: #34c759; }
    
    .commission-info {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border-left: 4px solid var(--brand-1);
        padding: 1.5rem;
        border-radius: 0 12px 12px 0;
        margin-bottom: 2rem;
    }
    
    @media (max-width: 768px) {
        .dashboard-container {
            flex-direction: column;
        }
        
        .sidebar {
            width: 100%;
            padding: 1rem 0;
        }
        
        .sidebar-nav {
            display: flex;
            overflow-x: auto;
            padding: 0 1rem;
        }
        
        .sidebar-nav li {
            margin-right: 1rem;
            margin-bottom: 0;
        }
        
        .main-content {
            padding: 1rem;
        }
        
        .affiliate-code {
            font-size: 24px;
        }
        
        .link-input {
            font-size: 14px;
            padding-right: 80px;
        }
    }
</style>

<div class="dashboard-container">
    <!-- Sidebar -->
    <!-- Universal Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="main-content">
        <div style="margin-bottom: 2rem;">
            <h1>Affiliate Program</h1>
            <p style="color: var(--text-light);">Share your unique link and earn commissions on every successful referral</p>
        </div>
        
        <!-- Affiliate Header -->
        <div class="affiliate-card">
            <div class="affiliate-header">
                <h2 style="color: white; margin-bottom: 1rem;">Your Affiliate Code</h2>
                <div class="affiliate-code"><?php echo $affiliateCode; ?></div>
                <p style="opacity: 0.9;">Share this code or use the link below to start earning!</p>
            </div>
            
            <!-- Affiliate Link -->
            <div>
                <h3 style="margin-bottom: 1rem;">Your Affiliate Link</h3>
                <div class="link-box">
                    <input type="text" class="link-input" value="<?php echo $affiliateLink; ?>" readonly id="affiliateLink">
                    <button class="copy-btn" onclick="copyLink()">Copy</button>
                </div>
                <p style="color: var(--text-light); font-size: 14px;">Share this link with friends and family to earn 10% commission on every purchase!</p>
            </div>
        </div>
        
        <!-- Commission Info -->
        <div class="commission-info">
            <h3 style="color: var(--brand-1); margin-bottom: 1rem;">💰 How It Works</h3>
            <ul style="margin: 0; padding-left: 1.5rem;">
                <li style="margin-bottom: 0.5rem;">Share your unique affiliate link with others</li>
                <li style="margin-bottom: 0.5rem;">When someone purchases through your link, you earn 10% commission</li>
                <li style="margin-bottom: 0.5rem;">Track your earnings in real-time through your dashboard</li>
                <li style="margin-bottom: 0.5rem;">Get paid monthly directly to your bank account</li>
            </ul>
        </div>
        
        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">Total Clicks</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">Conversions</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">₹0.00</div>
                <div class="stat-label">Total Earnings</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">0%</div>
                <div class="stat-label">Conversion Rate</div>
            </div>
        </div>
        
        <!-- Share Buttons -->
        <div class="affiliate-card">
            <h3 style="margin-bottom: 1.5rem;">Share Your Link</h3>
            <div class="share-buttons">
                <a href="https://wa.me/?text=Check out UdyogWave - Transform your entrepreneurial dreams into reality! <?php echo urlencode($affiliateLink); ?>" target="_blank" class="share-btn share-whatsapp">
                    📱 WhatsApp
                </a>
                <a href="https://t.me/share/url?url=<?php echo urlencode($affiliateLink); ?>&text=Check out UdyogWave - Transform your entrepreneurial dreams into reality!" target="_blank" class="share-btn share-telegram">
                    ✈️ Telegram
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($affiliateLink); ?>" target="_blank" class="share-btn share-facebook">
                    📘 Facebook
                </a>
                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($affiliateLink); ?>&text=Check out UdyogWave - Transform your entrepreneurial dreams into reality!" target="_blank" class="share-btn share-twitter">
                    🐦 Twitter
                </a>
                <a href="mailto:?subject=Transform Your Entrepreneurial Dreams&body=Check out UdyogWave - Transform your entrepreneurial dreams into reality! <?php echo $affiliateLink; ?>" class="share-btn share-email">
                    📧 Email
                </a>
                <a href="sms:?body=Check out UdyogWave - Transform your entrepreneurial dreams into reality! <?php echo $affiliateLink; ?>" class="share-btn share-sms">
                    💬 SMS
                </a>
            </div>
        </div>
        
        <!-- Tips -->
        <div class="affiliate-card">
            <h3 style="margin-bottom: 1.5rem;">🚀 Tips for Success</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                <div style="padding: 1rem; background: var(--card-bg); border-radius: 8px;">
                    <h4 style="color: var(--brand-1); margin-bottom: 0.5rem;">Share Your Story</h4>
                    <p style="font-size: 14px; color: var(--text-light); margin: 0;">Tell people about your experience with UdyogWave and how it helped you.</p>
                </div>
                <div style="padding: 1rem; background: var(--card-bg); border-radius: 8px;">
                    <h4 style="color: var(--brand-1); margin-bottom: 0.5rem;">Target the Right Audience</h4>
                    <p style="font-size: 14px; color: var(--text-light); margin: 0;">Share with people interested in entrepreneurship and business.</p>
                </div>
                <div style="padding: 1rem; background: var(--card-bg); border-radius: 8px;">
                    <h4 style="color: var(--brand-1); margin-bottom: 0.5rem;">Be Consistent</h4>
                    <p style="font-size: 14px; color: var(--text-light); margin: 0;">Regular sharing and engagement leads to better results.</p>
                </div>
                <div style="padding: 1rem; background: var(--card-bg); border-radius: 8px;">
                    <h4 style="color: var(--brand-1); margin-bottom: 0.5rem;">Use Multiple Channels</h4>
                    <p style="font-size: 14px; color: var(--text-light); margin: 0;">Share on social media, email, and messaging apps for maximum reach.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyLink() {
    const linkInput = document.getElementById('affiliateLink');
    linkInput.select();
    linkInput.setSelectionRange(0, 99999);
    document.execCommand('copy');
    
    const copyBtn = document.querySelector('.copy-btn');
    const originalText = copyBtn.textContent;
    copyBtn.textContent = 'Copied!';
    copyBtn.style.background = '#10b981';
    
    setTimeout(() => {
        copyBtn.textContent = originalText;
        copyBtn.style.background = '';
    }, 2000);
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
