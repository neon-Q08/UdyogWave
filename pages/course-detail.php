<?php
require_once __DIR__ . '/../config/config.php';

// Get course ID from URL
$courseId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$courseId) {
    redirect('/pages/packages.php');
}

// Fetch course details
$course = fetchSingle("SELECT * FROM courses WHERE id = ?", [$courseId], 'i');

if (!$course) {
    redirect('/pages/packages.php');
}

// Fetch related testimonials
$testimonials = fetchResults("SELECT * FROM testimonials WHERE is_featured = 1 ORDER BY RAND() LIMIT 3");

$pageTitle = $course['name'];
$pageDescription = $course['description'];
require_once __DIR__ . '/../includes/header.php';
?>

<style>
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

    body {
        background: var(--course-dark);
        color: var(--course-text-primary);
        min-height: 100vh;
        position: relative;
    }

    body::before {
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

    .course-hero {
        background: var(--course-dark);
        padding: 6rem 0;
        position: relative;
        overflow: hidden;
    }

    .course-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
            linear-gradient(45deg, transparent 30%, rgba(102, 126, 234, 0.1) 50%, transparent 70%),
            linear-gradient(-45deg, transparent 30%, rgba(240, 147, 251, 0.1) 50%, transparent 70%);
        animation: heroShimmer 8s ease-in-out infinite;
        pointer-events: none;
    }

    @keyframes heroShimmer {
        0%, 100% { opacity: 0.3; transform: translateX(-100%); }
        50% { opacity: 0.6; transform: translateX(100%); }
    }

    .hero-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 4rem;
        align-items: start;
        position: relative;
        z-index: 2;
    }
    
    .course-info h1 {
        margin-bottom: 1.5rem;
        background: var(--course-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.2;
        text-shadow: 0 0 30px rgba(102, 126, 234, 0.5);
        animation: titleGlow 3s ease-in-out infinite alternate;
    }

    @keyframes titleGlow {
        0% { filter: brightness(1); }
        100% { filter: brightness(1.2); }
    }
    
    .course-info p {
        color: var(--course-text-secondary);
        font-size: 1.25rem;
        line-height: 1.8;
        margin-bottom: 2.5rem;
        font-weight: 300;
    }
    
    .course-badges {
        display: flex;
        gap: 1rem;
        margin-bottom: 2.5rem;
        flex-wrap: wrap;
    }
    
    .badge {
        background: var(--course-surface);
        backdrop-filter: blur(20px);
        border: 1px solid var(--course-border);
        color: var(--course-text-primary);
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .badge::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s ease;
    }

    .badge:hover::before {
        left: 100%;
    }

    .badge:hover {
        background: var(--course-surface-hover);
        transform: translateY(-2px);
        box-shadow: var(--course-glow);
    }
    
    .price-card {
        background: var(--course-surface);
        backdrop-filter: blur(20px);
        border: 1px solid var(--course-border);
        border-radius: 24px;
        padding: 2.5rem;
        box-shadow: var(--course-shadow);
        position: sticky;
        top: 120px;
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .price-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--course-primary);
    }

    .price-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--course-shadow-hover);
        border-color: rgba(102, 126, 234, 0.3);
    }
    
    .price-amount {
        font-size: 3.5rem;
        font-weight: 800;
        background: var(--course-accent);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
        text-shadow: 0 0 30px rgba(79, 172, 254, 0.5);
    }
    
    .price-original {
        text-decoration: line-through;
        color: var(--course-text-muted);
        font-size: 1.25rem;
        margin-bottom: 1.5rem;
        font-weight: 500;
    }
    
    .section {
        padding: 6rem 0;
        position: relative;
    }

    .section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--course-border), transparent);
    }
    
    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 4rem;
    }
    
    .curriculum {
        background: var(--course-surface);
        backdrop-filter: blur(20px);
        border: 1px solid var(--course-border);
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: var(--course-shadow);
        margin-bottom: 2rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .curriculum::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--course-secondary);
    }

    .curriculum:hover {
        transform: translateY(-3px);
        box-shadow: var(--course-shadow-hover);
        border-color: rgba(240, 147, 251, 0.3);
    }

    .curriculum h2 {
        color: var(--course-text-primary);
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 2rem;
        background: var(--course-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .curriculum h3 {
        color: var(--course-text-primary);
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        background: var(--course-accent);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .module {
        border: 1px solid var(--course-border);
        border-radius: 16px;
        margin-bottom: 1.5rem;
        overflow: hidden;
        background: var(--course-surface);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    .module:hover {
        border-color: rgba(102, 126, 234, 0.3);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    }
    
    .module-header {
        background: var(--course-surface-hover);
        padding: 1.5rem 2rem;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
        border-bottom: 1px solid var(--course-border);
    }

    .module-header h4 {
        color: var(--course-text-primary);
        font-weight: 600;
        margin: 0;
    }

    .module-header span {
        color: var(--course-text-secondary);
        font-size: 1.5rem;
        font-weight: 300;
        transition: all 0.3s ease;
    }
    
    .module-header:hover {
        background: var(--course-surface);
        transform: translateX(5px);
    }

    .module-header:hover span {
        color: var(--course-text-primary);
        transform: scale(1.2);
    }
    
    .module-content {
        padding: 2rem;
        display: none;
        background: var(--course-surface);
    }
    
    .module-content.active {
        display: block;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .lesson-list {
        list-style: none;
        padding: 0;
    }
    
    .lesson-list li {
        padding: 1rem 0;
        color: var(--course-text-secondary);
        display: flex;
        align-items: center;
        gap: 1rem;
        border-bottom: 1px solid var(--course-border);
        transition: all 0.3s ease;
        font-weight: 400;
    }

    .lesson-list li:last-child {
        border-bottom: none;
    }

    .lesson-list li:hover {
        color: var(--course-text-primary);
        transform: translateX(10px);
    }
    
    .lesson-list li::before {
        content: '▶';
        color: var(--course-accent);
        font-size: 14px;
        font-weight: bold;
        background: var(--course-surface);
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--course-border);
    }
    
    .features-list {
        list-style: none;
        margin-bottom: 2rem;
        padding: 0;
    }
    
    .features-list li {
        padding: 1rem 0;
        color: var(--course-text-secondary);
        display: flex;
        align-items: center;
        gap: 1rem;
        border-bottom: 1px solid var(--course-border);
        transition: all 0.3s ease;
        font-weight: 400;
    }

    .features-list li:last-child {
        border-bottom: none;
    }

    .features-list li:hover {
        color: var(--course-text-primary);
        transform: translateX(10px);
    }
    
    .features-list li::before {
        content: '✓';
        color: #10b981;
        font-weight: bold;
        font-size: 18px;
        background: var(--course-surface);
        border-radius: 50%;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(16, 185, 129, 0.3);
        box-shadow: 0 0 10px rgba(16, 185, 129, 0.2);
    }
    
    .testimonial-card {
        background: var(--course-surface);
        backdrop-filter: blur(20px);
        border: 1px solid var(--course-border);
        padding: 2rem;
        border-radius: 20px;
        box-shadow: var(--course-shadow);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .testimonial-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--course-accent);
    }

    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--course-shadow-hover);
        border-color: rgba(79, 172, 254, 0.3);
    }

    .testimonial-card p {
        color: var(--course-text-secondary);
        font-style: italic;
        margin-bottom: 1.5rem;
        font-size: 1.1rem;
        line-height: 1.6;
    }
    
    .trust-badges {
        display: flex;
        justify-content: center;
        gap: 2rem;
        margin: 2rem 0;
        flex-wrap: wrap;
    }
    
    .trust-badge {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: var(--course-text-muted);
        font-size: 14px;
        font-weight: 500;
        padding: 0.75rem 1.5rem;
        background: var(--course-surface);
        border: 1px solid var(--course-border);
        border-radius: 25px;
        transition: all 0.3s ease;
    }

    .trust-badge:hover {
        color: var(--course-text-secondary);
        background: var(--course-surface-hover);
        transform: translateY(-2px);
    }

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

    .stats-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        text-align: center;
    }

    .stat-item h4 {
        color: var(--course-text-primary);
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        background: var(--course-accent);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-item p {
        color: var(--course-text-muted);
        font-size: 14px;
        font-weight: 500;
        margin: 0;
    }

    .instructor-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: var(--course-primary);
        margin: 0 auto 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 48px;
        border: 4px solid var(--course-border);
        box-shadow: var(--course-glow);
    }

    .instructor-info h4 {
        color: var(--course-text-primary);
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .instructor-info p {
        color: var(--course-text-secondary);
        font-size: 14px;
        margin-bottom: 0.5rem;
    }

    .instructor-info p:last-child {
        color: var(--course-text-muted);
        font-size: 13px;
        margin-top: 1rem;
    }
    
    @media (max-width: 768px) {
        .hero-content,
        .content-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        
        .price-card {
            position: static;
        }
        
        .course-hero {
            padding: 3rem 0;
        }

        .course-info h1 {
            font-size: 2.5rem;
        }
        
        .section {
            padding: 3rem 0;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .trust-badges {
            gap: 1rem;
        }
    }
</style>

<!-- Course Hero -->
<section class="course-hero">
    <div class="container">
        <div class="hero-content">
            <div class="course-info">
                <h1><?php echo htmlspecialchars($course['name']); ?></h1>
                <p><?php echo htmlspecialchars($course['description']); ?></p>
                
                <div class="course-badges">
                    <?php if ($course['is_popular']): ?>
                        <span class="badge">Most Popular</span>
                    <?php endif; ?>
                    <span class="badge">Lifetime Access</span>
                    <span class="badge">Certificate Included</span>
                </div>
            </div>
            
            <div class="price-card">
                <div class="price-amount"><?php echo formatPrice($course['price']); ?></div>
                <div class="price-original"><?php echo formatPrice($course['price'] * 1.5); ?></div>
                
                <ul class="features-list">
                    <?php 
                    $features = json_decode($course['features'], true);
                    foreach (array_slice($features, 0, 5) as $feature): 
                    ?>
                        <li><?php echo htmlspecialchars($feature); ?></li>
                    <?php endforeach; ?>
                </ul>
                
                <a href="<?php echo SITE_URL; ?>/pages/checkout.php?course_id=<?php echo $course['id']; ?>" 
                   class="btn btn-primary" 
                   style="width: 100%; text-align: center; margin-bottom: 1rem;">
                    Enroll Now
                </a>
                
                <div class="trust-badges">
                    <div class="trust-badge">
                        <span>🔒</span>
                        <span>Secure Payment</span>
                    </div>
                    <div class="trust-badge">
                        <span>↩️</span>
                        <span>30-Day Refund</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Course Content -->
<section class="section">
    <div class="container">
        <div class="content-grid">
            <div>
                <!-- Curriculum -->
                <div class="curriculum">
                    <h2 style="margin-bottom: 1.5rem;">Course Curriculum</h2>
                    
                    <div class="module">
                        <div class="module-header" onclick="toggleModule(this)">
                            <h4>Module 1: Foundation & Mindset</h4>
                            <span>+</span>
                        </div>
                        <div class="module-content">
                            <ul class="lesson-list">
                                <li>Introduction to Entrepreneurship</li>
                                <li>Developing the Right Mindset</li>
                                <li>Setting Clear Goals</li>
                                <li>Overcoming Fear and Doubt</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="module">
                        <div class="module-header" onclick="toggleModule(this)">
                            <h4>Module 2: Market Research & Validation</h4>
                            <span>+</span>
                        </div>
                        <div class="module-content">
                            <ul class="lesson-list">
                                <li>Identifying Market Opportunities</li>
                                <li>Customer Research Techniques</li>
                                <li>Validating Your Business Idea</li>
                                <li>Competitive Analysis</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="module">
                        <div class="module-header" onclick="toggleModule(this)">
                            <h4>Module 3: Business Planning</h4>
                            <span>+</span>
                        </div>
                        <div class="module-content">
                            <ul class="lesson-list">
                                <li>Creating a Business Plan</li>
                                <li>Financial Planning & Projections</li>
                                <li>Legal Structure & Registration</li>
                                <li>Building Your Team</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="module">
                        <div class="module-header" onclick="toggleModule(this)">
                            <h4>Module 4: Launch & Growth</h4>
                            <span>+</span>
                        </div>
                        <div class="module-content">
                            <ul class="lesson-list">
                                <li>Product Development</li>
                                <li>Marketing & Sales Strategies</li>
                                <li>Scaling Your Business</li>
                                <li>Managing Operations</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Learning Outcomes -->
                <div class="curriculum">
                    <h2 style="margin-bottom: 1.5rem;">What You'll Learn</h2>
                    <ul class="features-list">
                        <li>How to identify profitable business opportunities</li>
                        <li>Step-by-step business planning and execution</li>
                        <li>Marketing strategies that actually work</li>
                        <li>Financial management for entrepreneurs</li>
                        <li>Building and managing a successful team</li>
                        <li>Scaling your business for long-term growth</li>
                    </ul>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div>
                <!-- Instructor -->
                <div class="curriculum" style="text-align: center;">
                    <h3 style="margin-bottom: 1.5rem;">Your Instructor</h3>
                    <div class="instructor-avatar">👨‍🏫</div>
                    <div class="instructor-info">
                        <h4>Rajesh Kumar</h4>
                        <p>Serial Entrepreneur & Business Mentor</p>
                        <p>15+ years of experience helping entrepreneurs build successful businesses.</p>
                    </div>
                </div>
                
                <!-- Quick Stats -->
                <div class="curriculum">
                    <h3 style="margin-bottom: 1.5rem;">Course Stats</h3>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <h4>1000+</h4>
                            <p>Students</p>
                        </div>
                        <div class="stat-item">
                            <h4>4.9/5</h4>
                            <p>Rating</p>
                        </div>
                        <div class="stat-item">
                            <h4>20+</h4>
                            <p>Modules</p>
                        </div>
                        <div class="stat-item">
                            <h4>Lifetime</h4>
                            <p>Access</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section" style="background: var(--course-dark);">
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 4rem; background: var(--course-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-size: 2.5rem; font-weight: 700;">What Students Say</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">
            <?php foreach ($testimonials as $testimonial): ?>
                <div class="testimonial-card">
                    <p>"<?php echo htmlspecialchars($testimonial['quote']); ?>"</p>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--course-primary); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; border: 2px solid var(--course-border);">
                            <?php echo strtoupper(substr($testimonial['name'], 0, 1)); ?>
                        </div>
                        <div>
                            <h5 style="color: var(--course-text-primary); font-weight: 600; margin-bottom: 0.25rem;"><?php echo htmlspecialchars($testimonial['name']); ?></h5>
                            <p style="font-size: 14px; color: var(--course-text-muted); margin: 0;"><?php echo htmlspecialchars($testimonial['role']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
function toggleModule(header) {
    const content = header.nextElementSibling;
    const icon = header.querySelector('span');
    
    if (content.classList.contains('active')) {
        content.classList.remove('active');
        icon.textContent = '+';
    } else {
        content.classList.add('active');
        icon.textContent = '-';
    }
}

// Award-Winning Scroll Animations
document.addEventListener('DOMContentLoaded', function() {
    // Intersection Observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                
                // Staggered animation for cards
                if (entry.target.classList.contains('curriculum')) {
                    const cards = entry.target.querySelectorAll('.module, .features-list li');
                    cards.forEach((card, index) => {
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateX(0)';
                        }, index * 100);
                    });
                }
            }
        });
    }, observerOptions);

    // Observe all curriculum cards
    document.querySelectorAll('.curriculum, .testimonial-card, .price-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease';
        observer.observe(card);
    });

    // Parallax effect for hero section
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallax = document.querySelector('.course-hero');
        const speed = scrolled * 0.5;
        
        if (parallax) {
            parallax.style.transform = `translateY(${speed}px)`;
        }
    });

    // Enhanced hover effects for price card
    const priceCard = document.querySelector('.price-card');
    if (priceCard) {
        priceCard.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        priceCard.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    }

    // Animated counters for stats
    const statNumbers = document.querySelectorAll('.stat-item h4');
    const animateCounters = () => {
        statNumbers.forEach(stat => {
            const target = parseInt(stat.textContent.replace(/[^\d]/g, ''));
            if (target && target > 0) {
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        stat.textContent = stat.textContent.replace(/\d+/, target);
                        clearInterval(timer);
                    } else {
                        stat.textContent = stat.textContent.replace(/\d+/, Math.floor(current));
                    }
                }, 30);
            }
        });
    };

    // Trigger counter animation when stats section is visible
    const statsSection = document.querySelector('.stats-grid');
    if (statsSection) {
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        statsObserver.observe(statsSection);
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
