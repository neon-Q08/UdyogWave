<?php
$pageTitle = 'Our Packages';
$pageDescription = 'Choose the perfect package for your entrepreneurial journey. From starter to premium, we have options for everyone.';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/universal-theme.php';

// Fetch all packages
$packages = fetchResults("SELECT * FROM courses ORDER BY is_popular DESC, price ASC");
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <h1>Our Packages</h1>
        <p>Choose the perfect package for your entrepreneurial journey. From starter to premium, we have options for everyone.</p>
    </div>
</section>

<!-- Packages Section -->
<section class="section">
    <div class="container">
        <div class="grid-auto">
            <?php foreach ($packages as $package): ?>
                <div class="card package-card">
                    <?php if ($package['is_popular']): ?>
                        <div class="badge" style="position: absolute; top: 1rem; right: 1rem; background: var(--course-secondary);">Most Popular</div>
                    <?php endif; ?>
                    
                    <h3><?php echo htmlspecialchars($package['name']); ?></h3>
                    
                    <div class="package-price">
                        <div class="price" style="font-size: 3rem; font-weight: 800; margin-bottom: 0.5rem; background: var(--course-accent); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                            <?php echo formatPrice($package['price']); ?>
                        </div>
                        <div class="original-price" style="text-decoration: line-through; color: var(--course-text-muted); font-size: 1.25rem; margin-bottom: 1rem;">
                            <?php echo formatPrice($package['price'] * 1.5); ?>
                        </div>
                    </div>
                    
                    <p class="package-description"><?php echo htmlspecialchars($package['description']); ?></p>
                    
                    <ul class="feature-list">
                        <?php 
                        $features = json_decode($package['features'], true);
                        foreach (array_slice($features, 0, 6) as $feature): 
                        ?>
                            <li><?php echo htmlspecialchars($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <a href="<?php echo SITE_URL; ?>/pages/course-detail.php?id=<?php echo $package['id']; ?>" class="btn btn-primary">
                        View Details
                    </a>
                </div>
            <?php endforeach; ?>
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

    // Observe all package cards
    document.querySelectorAll('.package-card').forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease';
        setTimeout(() => {
            observer.observe(card);
        }, index * 100);
    });

    // Enhanced hover effects
    document.querySelectorAll('.package-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
