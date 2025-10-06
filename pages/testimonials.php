<?php
$pageTitle = 'Testimonials';
$pageDescription = 'Hear from our successful entrepreneurs who have transformed their lives with UdyogWave\'s proven frameworks and expert mentorship.';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/universal-theme.php';

// Fetch all testimonials
$testimonials = fetchResults("SELECT * FROM testimonials ORDER BY is_featured DESC, created_at DESC");
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <h1>Success Stories</h1>
        <p>Hear from our successful entrepreneurs who have transformed their lives with UdyogWave's proven frameworks and expert mentorship.</p>
    </div>
</section>

<!-- Featured Testimonials -->
<section class="section">
    <div class="container">
        <div class="card" style="text-align: center; margin-bottom: 3rem;">
            <h2>Featured Success Stories</h2>
            <p>Real entrepreneurs, real results</p>
        </div>
        
        <div class="grid-auto">
            <?php foreach ($testimonials as $testimonial): ?>
                <div class="card testimonial-card">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                        <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--course-primary); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.5rem; border: 2px solid var(--course-border);">
                            <?php echo strtoupper(substr($testimonial['name'], 0, 1)); ?>
                        </div>
                        <div>
                            <h4 style="color: var(--course-text-primary); font-weight: 600; margin-bottom: 0.25rem;"><?php echo htmlspecialchars($testimonial['name']); ?></h4>
                            <p style="color: var(--course-accent); font-weight: 500; margin: 0; font-size: 0.9rem;"><?php echo htmlspecialchars($testimonial['role']); ?></p>
                        </div>
                    </div>
                    
                    <blockquote style="font-style: italic; margin-bottom: 1.5rem; color: var(--course-text-secondary); line-height: 1.6; font-size: 1.1rem;">
                        "<?php echo htmlspecialchars($testimonial['quote']); ?>"
                    </blockquote>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; gap: 0.25rem;">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span style="color: #fbbf24; font-size: 1.2rem;">⭐</span>
                            <?php endfor; ?>
                        </div>
                        <?php if ($testimonial['is_featured']): ?>
                            <div class="badge" style="background: var(--course-secondary);">Featured</div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="section">
    <div class="container">
        <div class="card" style="text-align: center; margin-bottom: 3rem;">
            <h2>Our Impact</h2>
            <p>Numbers that speak for themselves</p>
        </div>
        
        <div class="grid-3">
            <div class="card" style="text-align: center;">
                <div style="font-size: 4rem; font-weight: 800; margin-bottom: 1rem; background: var(--course-accent); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    15,000+
                </div>
                <h3>Successful Entrepreneurs</h3>
                <p>Students who have launched successful businesses with our guidance</p>
            </div>
            
            <div class="card" style="text-align: center;">
                <div style="font-size: 4rem; font-weight: 800; margin-bottom: 1rem; background: var(--course-secondary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    4.9/5
                </div>
                <h3>Average Rating</h3>
                <p>Based on thousands of student reviews and feedback</p>
            </div>
            
            <div class="card" style="text-align: center;">
                <div style="font-size: 4rem; font-weight: 800; margin-bottom: 1rem; background: var(--course-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    50+
                </div>
                <h3>Countries</h3>
                <p>Entrepreneurs from around the world trust UdyogWave</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section">
    <div class="container">
        <div class="card" style="text-align: center; background: var(--course-surface); backdrop-filter: blur(20px); border: 1px solid var(--course-border);">
            <h2 style="background: var(--course-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 1rem;">Ready to Join Our Success Stories?</h2>
            <p style="font-size: 1.25rem; margin-bottom: 2rem; color: var(--course-text-secondary);">Start your entrepreneurial journey today and become the next success story</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo SITE_URL; ?>/pages/packages.php" class="btn btn-primary">View Packages</a>
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-secondary">Get in Touch</a>
            </div>
        </div>
    </div>
</section>

<script>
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
            }
        });
    }, observerOptions);

    // Observe all testimonial cards
    document.querySelectorAll('.testimonial-card, .card').forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease';
        setTimeout(() => {
            observer.observe(card);
        }, index * 100);
    });

    // Enhanced hover effects
    document.querySelectorAll('.testimonial-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Animated counters for stats
    const animateCounters = () => {
        const counters = document.querySelectorAll('.grid-3 .card div');
        counters.forEach(counter => {
            const target = parseInt(counter.textContent.replace(/[^\d]/g, ''));
            if (target && target > 0) {
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        counter.textContent = counter.textContent.replace(/\d+/, target);
                        clearInterval(timer);
                    } else {
                        counter.textContent = counter.textContent.replace(/\d+/, Math.floor(current));
                    }
                }, 30);
            }
        });
    };

    // Trigger counter animation when stats section is visible
    const statsSection = document.querySelector('.grid-3');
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
