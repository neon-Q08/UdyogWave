<?php
$pageTitle = 'Home';
$pageDescription = 'Transform your entrepreneurial dreams into reality with UdyogWave. Expert mentorship, structured curriculum, and proven framework for success.';
require_once __DIR__ . '/includes/header.php';

// Fetch featured packages
$packages = fetchResults("SELECT * FROM courses ORDER BY is_popular DESC, price ASC LIMIT 6");

// Fetch featured testimonials
$testimonials = fetchResults("SELECT * FROM testimonials WHERE is_featured = 1 ORDER BY RAND() LIMIT 3");
?>

<!-- Hero Section with Parallax -->
<section class="hero" id="heroSection" style="background: var(--course-dark); min-height: 100vh; display: flex; align-items: center; position: relative; overflow: hidden; z-index: 1; margin-top: 0;">
    <!-- Animated Background Layers -->
    <div class="hero-bg-layer" style="position: absolute; top: 0; left: 0; width: 100%; height: 120%; background: linear-gradient(45deg, transparent 30%, rgba(102, 126, 234, 0.1) 50%, transparent 70%), linear-gradient(-45deg, transparent 30%, rgba(240, 147, 251, 0.1) 50%, transparent 70%); animation: heroShimmer 8s ease-in-out infinite; pointer-events: none;"></div>
    
    <!-- Floating Elements -->
    <div class="floating-elements">
        <div class="floating-shape" style="position: absolute; top: 10%; left: 10%; width: 100px; height: 100px; background: radial-gradient(circle, rgba(102, 126, 234, 0.3) 0%, transparent 70%); border-radius: 50%; animation: float1 6s ease-in-out infinite;"></div>
        <div class="floating-shape" style="position: absolute; top: 20%; right: 15%; width: 80px; height: 80px; background: radial-gradient(circle, rgba(240, 147, 251, 0.3) 0%, transparent 70%); border-radius: 50%; animation: float2 8s ease-in-out infinite;"></div>
        <div class="floating-shape" style="position: absolute; bottom: 20%; left: 20%; width: 120px; height: 120px; background: radial-gradient(circle, rgba(79, 172, 254, 0.2) 0%, transparent 70%); border-radius: 50%; animation: float3 7s ease-in-out infinite;"></div>
        <div class="floating-shape" style="position: absolute; bottom: 30%; right: 25%; width: 60px; height: 60px; background: radial-gradient(circle, rgba(16, 185, 129, 0.3) 0%, transparent 70%); border-radius: 50%; animation: float4 9s ease-in-out infinite;"></div>
    </div>
    
    <div class="container" style="position: relative; z-index: 2; text-align: center; color: white; padding-top: 8rem;">
        <h1 class="hero-title floating-animation" style="font-size: 4rem; font-weight: 800; margin-bottom: 1.5rem; background: var(--course-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; text-shadow: 0 0 30px rgba(102, 126, 234, 0.5); animation: titleGlow 3s ease-in-out infinite alternate;">
            Transform Your Entrepreneurial Dreams Into Reality
        </h1>
        
        <p class="hero-subtitle" style="font-size: 1.25rem; margin-bottom: 2.5rem; opacity: 0.9; font-weight: 300; line-height: 1.8; color: var(--course-text-secondary); max-width: 800px; margin-left: auto; margin-right: auto;">
            Expert mentorship, structured curriculum, and proven frameworks for success. Join thousands of successful entrepreneurs who started their journey with UdyogWave.
        </p>
        
        <div class="hero-actions" style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 3rem;">
            <a href="<?php echo SITE_URL; ?>/pages/packages.php" class="btn btn-primary">
                View Packages
            </a>
            <?php if (isLoggedIn()): ?>
                <a href="<?php echo SITE_URL; ?>/user/dashboard.php" class="btn btn-secondary">
                    Go to Dashboard
                </a>
            <?php else: ?>
                <a href="<?php echo SITE_URL; ?>/auth/login.php" class="btn btn-secondary">
                    Login to Dashboard
                </a>
            <?php endif; ?>
        </div>
        
        <!-- Trust Stats with Parallax -->
        <div class="trust-stats" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-top: 4rem; z-index: 2; position: relative;">
            <div class="stat-card" style="background: var(--course-surface); backdrop-filter: blur(20px); border: 1px solid var(--course-border); padding: 2rem; border-radius: 20px; text-align: center; transition: all 0.3s ease; box-shadow: var(--course-shadow);">
                <h3 class="counter" data-target="15000" data-suffix="+" style="font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem; background: var(--course-accent); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    0+
                </h3>
                <p style="color: var(--course-text-secondary); font-weight: 500; margin: 0;">Successful Entrepreneurs</p>
            </div>
            
            <div class="stat-card" style="background: var(--course-surface); backdrop-filter: blur(20px); border: 1px solid var(--course-border); padding: 2rem; border-radius: 20px; text-align: center; transition: all 0.3s ease; box-shadow: var(--course-shadow);">
                <h3 class="counter" data-target="4.9" data-suffix="/5" style="font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem; background: var(--course-accent); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    0/5
                </h3>
                <p style="color: var(--course-text-secondary); font-weight: 500; margin: 0;">Average Rating</p>
                </div>
            
            <div class="stat-card" style="background: var(--course-surface); backdrop-filter: blur(20px); border: 1px solid var(--course-border); padding: 2rem; border-radius: 20px; text-align: center; transition: all 0.3s ease; box-shadow: var(--course-shadow);">
                <h3 class="counter" data-target="50" data-suffix="+" style="font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem; background: var(--course-accent); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    0+
                </h3>
                <p style="color: var(--course-text-secondary); font-weight: 500; margin: 0;">Countries</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Packages Section -->
<section class="section">
    <div class="container">
        <div style="text-align: center; margin-bottom: 4rem;">
            <h2 style="font-size: 3rem; font-weight: 700; margin-bottom: 1rem; background: var(--course-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                Our Featured Packages
            </h2>
            <p style="font-size: 1.25rem; color: var(--course-text-secondary); max-width: 600px; margin: 0 auto;">
                Choose the perfect package for your entrepreneurial journey. From starter to premium, we have options for everyone.
            </p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; margin-bottom: 4rem;">
            <?php foreach ($packages as $package): ?>
                <div class="card package-card">
                    <?php if ($package['is_popular']): ?>
                        <div class="badge" style="position: absolute; top: 1rem; right: 1rem; background: var(--course-secondary);">Most Popular</div>
                    <?php endif; ?>
                    
                    <h3><?php echo htmlspecialchars($package['name']); ?></h3>
                    
                    <div style="font-size: 3rem; font-weight: 800; margin-bottom: 1rem; background: var(--course-accent); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        <?php echo formatPrice($package['price']); ?>
                    </div>
                    
                    <p style="color: var(--course-text-secondary); margin-bottom: 2rem; line-height: 1.6;">
                        <?php echo htmlspecialchars($package['description']); ?>
                    </p>
                    
                    <ul class="feature-list">
                        <?php 
                        $features = json_decode($package['features'], true);
                        foreach (array_slice($features, 0, 4) as $feature): 
                        ?>
                            <li><?php echo htmlspecialchars($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <a href="<?php echo SITE_URL; ?>/pages/course-detail.php?id=<?php echo $package['id']; ?>" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem;">
                        Learn More
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section">
    <div class="container">
        <div style="text-align: center; margin-bottom: 4rem;">
            <h2 style="font-size: 3rem; font-weight: 700; margin-bottom: 1rem; background: var(--course-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                Why Choose UdyogWave?
            </h2>
            <p style="font-size: 1.25rem; color: var(--course-text-secondary); max-width: 600px; margin: 0 auto;">
                We provide everything you need to succeed as an entrepreneur
            </p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 4rem;">
            <div class="card feature-card">
                <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: var(--course-primary); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white; box-shadow: var(--course-glow);">
                    👨‍🏫
                </div>
                <h3>Expert Mentorship</h3>
                <p>Learn from successful entrepreneurs who have built multi-million dollar businesses and are ready to guide you on your journey.</p>
            </div>
            
            <div class="card feature-card">
                <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: var(--course-secondary); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white; box-shadow: var(--course-glow);">
                    📚
                </div>
                <h3>Proven Framework</h3>
                <p>Our step-by-step curriculum has helped thousands of entrepreneurs build successful businesses from the ground up.</p>
            </div>
            
            <div class="card feature-card">
                <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: var(--course-accent); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white; box-shadow: var(--course-glow);">
                    🤝
            </div>
                <h3>Community Support</h3>
                <p>Join a thriving community of like-minded entrepreneurs who support each other's growth and success.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section">
    <div class="container">
        <div style="text-align: center; margin-bottom: 4rem;">
            <h2 style="font-size: 3rem; font-weight: 700; margin-bottom: 1rem; background: var(--course-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                What Our Students Say
            </h2>
            <p style="font-size: 1.25rem; color: var(--course-text-secondary); max-width: 600px; margin: 0 auto;">
                Real stories from real entrepreneurs who transformed their lives with UdyogWave
            </p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 4rem;">
            <?php foreach ($testimonials as $testimonial): ?>
                <div class="card testimonial-card">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--course-primary); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.25rem; border: 2px solid var(--course-border);">
                        <?php echo strtoupper(substr($testimonial['name'], 0, 1)); ?>
                    </div>
                        <div>
                            <h4 style="margin: 0 0 0.25rem 0; color: var(--course-text-primary); font-weight: 600;"><?php echo htmlspecialchars($testimonial['name']); ?></h4>
                            <p style="margin: 0; font-size: 0.875rem; color: var(--course-text-muted);"><?php echo htmlspecialchars($testimonial['role']); ?></p>
                        </div>
                    </div>
                    
                    <blockquote style="font-style: italic; margin-bottom: 1.5rem; color: var(--course-text-secondary); line-height: 1.6; font-size: 1.1rem;">
                    "<?php echo htmlspecialchars($testimonial['quote']); ?>"
                    </blockquote>
                    
                    <div style="display: flex; gap: 0.25rem;">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span style="color: #fbbf24; font-size: 1.2rem;">⭐</span>
                        <?php endfor; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        </div>
</section>

<!-- CTA Section -->
<section class="section">
    <div class="container">
        <div class="card" style="text-align: center; background: var(--course-surface); backdrop-filter: blur(20px); border: 1px solid var(--course-border);">
            <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem; background: var(--course-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                Ready to Start Your Entrepreneurial Journey?
            </h2>
            <p style="font-size: 1.25rem; margin-bottom: 2rem; opacity: 0.9; color: var(--course-text-secondary);">
                Join thousands of successful entrepreneurs who started their journey with UdyogWave. Your success story starts here.
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo SITE_URL; ?>/pages/packages.php" class="btn btn-primary">
                    View All Packages
                </a>
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-secondary">
                    Get in Touch
                </a>
            </div>
        </div>
    </div>
</section>

<style>
/* Floating Animations */
@keyframes float1 {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(5deg); }
}

@keyframes float2 {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-15px) rotate(-3deg); }
}

@keyframes float3 {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-25px) rotate(7deg); }
}

@keyframes float4 {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-18px) rotate(-4deg); }
}

@keyframes heroShimmer {
    0%, 100% { opacity: 0.3; transform: translateX(-100%); }
    50% { opacity: 0.6; transform: translateX(100%); }
}

@keyframes titleGlow {
    0% { filter: brightness(1); }
    100% { filter: brightness(1.2); }
}

/* Floating Animation Styles */
.floating-animation {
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

/* Counter Animation */
.counter {
    transition: all 0.3s ease;
    will-change: transform, filter;
}

.counter.animating {
    transform: scale(1.1);
    filter: brightness(1.2);
}

/* Hardware acceleration for parallax elements */
.hero {
    will-change: transform, opacity;
    transform: translateZ(0); /* Force hardware acceleration */
    z-index: 1;
}

.hero-bg-layer, .floating-shape, .hero-title, .hero-subtitle, .hero-actions, .trust-stats {
    will-change: transform, opacity;
    transform: translateZ(0); /* Force hardware acceleration */
}

/* Optimize floating animations */
.floating-shape {
    backface-visibility: hidden;
    perspective: 1000px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .hero h1 {
        font-size: 2.5rem !important;
    }
    
    .hero p {
        font-size: 1.1rem !important;
    }
    
    .floating-shape {
        display: none;
    }
}
</style>

<script>
// Award-Winning Parallax Scroll Animations
document.addEventListener('DOMContentLoaded', function() {
    // Enhanced Floating Animation for Hero Title
    function startFloatingAnimation() {
        const heroTitle = document.querySelector('.hero-title');
        const heroSubtitle = document.querySelector('.hero-subtitle');
        const heroActions = document.querySelector('.hero-actions');
        
        // Add staggered entrance animations
        setTimeout(() => {
            if (heroTitle) {
                heroTitle.style.opacity = '0';
                heroTitle.style.transform = 'translateY(30px)';
                heroTitle.style.transition = 'all 0.8s ease';
                setTimeout(() => {
                    heroTitle.style.opacity = '1';
                    heroTitle.style.transform = 'translateY(0)';
                }, 100);
            }
        }, 500);
        
        setTimeout(() => {
            if (heroSubtitle) {
                heroSubtitle.style.opacity = '0';
                heroSubtitle.style.transform = 'translateY(30px)';
                heroSubtitle.style.transition = 'all 0.8s ease';
                setTimeout(() => {
                    heroSubtitle.style.opacity = '1';
                    heroSubtitle.style.transform = 'translateY(0)';
                }, 100);
            }
        }, 800);
        
        setTimeout(() => {
            if (heroActions) {
                heroActions.style.opacity = '0';
                heroActions.style.transform = 'translateY(30px)';
                heroActions.style.transition = 'all 0.8s ease';
                setTimeout(() => {
                    heroActions.style.opacity = '1';
                    heroActions.style.transform = 'translateY(0)';
                }, 100);
            }
        }, 1100);
    }

    // Optimized Counter Animation with Easing
    function animateCounters() {
        const counters = document.querySelectorAll('.counter');
        
        // Easing function for smooth animation
        function easeOutQuart(t) {
            return 1 - Math.pow(1 - t, 4);
        }
        
        counters.forEach(counter => {
            const target = parseFloat(counter.getAttribute('data-target'));
            const suffix = counter.getAttribute('data-suffix') || '';
            const duration = 1500; // Reduced for snappier feel
            let startTime = null;
            let isAnimating = false;
            
            const updateCounter = (currentTime) => {
                if (!startTime) startTime = currentTime;
                const progress = Math.min((currentTime - startTime) / duration, 1);
                const easedProgress = easeOutQuart(progress);
                const current = target * easedProgress;
                
                if (progress < 1) {
                    if (target % 1 === 0) {
                        counter.textContent = Math.floor(current) + suffix;
                    } else {
                        counter.textContent = current.toFixed(1) + suffix;
                    }
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target + suffix;
                    counter.classList.remove('animating');
                    isAnimating = false;
                }
            };
            
            // Start animation when element is in view
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !isAnimating) {
                        counter.classList.add('animating');
                        isAnimating = true;
                        requestAnimationFrame(updateCounter);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.3 });
            
            observer.observe(counter);
        });
    }

    // Initialize animations
    startFloatingAnimation();
    animateCounters();

    // Optimized Parallax scroll effect with throttling
    let ticking = false;
    let lastScrollTime = 0;
    const scrollThrottle = 16; // ~60fps
    
    function updateParallax(currentTime) {
        if (currentTime - lastScrollTime < scrollThrottle) {
            requestAnimationFrame(updateParallax);
            return;
        }
        
        const scrolled = window.pageYOffset;
        const heroSection = document.getElementById('heroSection');
        const heroTitle = document.querySelector('.hero-title');
        const heroSubtitle = document.querySelector('.hero-subtitle');
        const heroActions = document.querySelector('.hero-actions');
        const trustStats = document.querySelector('.trust-stats');
        const floatingElements = document.querySelectorAll('.floating-shape');
        const heroBgLayer = document.querySelector('.hero-bg-layer');
        
        if (heroSection) {
            // Use transform3d for hardware acceleration with proper positioning
            const heroSpeed = scrolled * 0.3;
            // Ensure hero section doesn't go above navbar (z-index: 10000)
            heroSection.style.transform = `translate3d(0, ${Math.max(0, heroSpeed)}px, 0)`;
            heroSection.style.zIndex = '1';
            
            // Background layer parallax
            if (heroBgLayer) {
                const bgSpeed = scrolled * 0.1;
                heroBgLayer.style.transform = `translate3d(0, ${bgSpeed}px, 0)`;
            }
            
            // Floating elements parallax with hardware acceleration
            floatingElements.forEach((element, index) => {
                const speed = scrolled * (0.05 + (index * 0.02));
                element.style.transform = `translate3d(0, ${speed}px, 0)`;
            });
            
            // Text elements fade and move with will-change optimization
            const heroHeight = heroSection.offsetHeight;
            const scrollProgress = scrolled / heroHeight;
            
            if (heroTitle && scrollProgress < 1) {
                const titleSpeed = scrolled * 0.2;
                const titleOpacity = Math.max(0, 1 - scrollProgress * 2);
                heroTitle.style.transform = `translate3d(0, ${titleSpeed}px, 0)`;
                heroTitle.style.opacity = titleOpacity;
            }
            
            if (heroSubtitle && scrollProgress < 1) {
                const subtitleSpeed = scrolled * 0.25;
                const subtitleOpacity = Math.max(0, 1 - scrollProgress * 2.5);
                heroSubtitle.style.transform = `translate3d(0, ${subtitleSpeed}px, 0)`;
                heroSubtitle.style.opacity = subtitleOpacity;
            }
            
            if (heroActions && scrollProgress < 1) {
                const actionsSpeed = scrolled * 0.3;
                const actionsOpacity = Math.max(0, 1 - scrollProgress * 3);
                heroActions.style.transform = `translate3d(0, ${actionsSpeed}px, 0)`;
                heroActions.style.opacity = actionsOpacity;
            }
            
            if (trustStats && scrollProgress < 1) {
                const statsSpeed = scrolled * 0.15;
                const statsOpacity = Math.max(0, 1 - scrollProgress * 1.5);
                trustStats.style.transform = `translate3d(0, ${statsSpeed}px, 0)`;
                trustStats.style.opacity = statsOpacity;
            }
        }
        
        lastScrollTime = currentTime;
        ticking = false;
    }
    
    function requestTick() {
        if (!ticking) {
            requestAnimationFrame(updateParallax);
            ticking = true;
        }
    }
    
    // Use passive event listener for better performance
    window.addEventListener('scroll', requestTick, { passive: true });
    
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
        }
    });
}, observerOptions);

    // Observe all cards
    document.querySelectorAll('.card').forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease';
        setTimeout(() => {
            observer.observe(card);
        }, index * 100);
    });

    // Enhanced hover effects for trust stats
    document.querySelectorAll('.stat-card').forEach(stat => {
        stat.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.05)';
            this.style.boxShadow = 'var(--course-shadow-hover)';
        });
        
        stat.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = 'var(--course-shadow)';
        });
    });

    // Mouse move parallax effect
    document.addEventListener('mousemove', (e) => {
        const mouseX = e.clientX / window.innerWidth;
        const mouseY = e.clientY / window.innerHeight;
        
        const floatingElements = document.querySelectorAll('.floating-shape');
        floatingElements.forEach((element, index) => {
            const speed = (index + 1) * 0.5;
            const x = (mouseX - 0.5) * speed;
            const y = (mouseY - 0.5) * speed;
            element.style.transform += ` translate(${x}px, ${y}px)`;
        });
    });
    
    // Initial call to set up parallax
    updateParallax();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
