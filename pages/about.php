<?php
$pageTitle = 'About Us';
$pageDescription = 'Learn about UdyogWave\'s mission to empower entrepreneurs and transform lives through expert mentorship and proven frameworks.';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/universal-theme.php';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <h1>About UdyogWave</h1>
        <p>Learn about our mission to empower entrepreneurs and transform lives through expert mentorship and proven frameworks.</p>
    </div>
</section>

<!-- Mission Section -->
<section class="section">
    <div class="container">
        <div class="grid-2">
            <div class="card">
                <h2>Our Mission</h2>
                <p>At UdyogWave, we believe that every individual has the potential to become a successful entrepreneur. Our mission is to provide the knowledge, tools, and support necessary to transform entrepreneurial dreams into reality.</p>
                <p>We are committed to democratizing entrepreneurship by making world-class business education accessible to everyone, regardless of their background or financial situation.</p>
            </div>
            <div class="card">
                <h2>Our Vision</h2>
                <p>To create a world where entrepreneurship is not just a career choice, but a mindset that drives innovation, economic growth, and positive social change.</p>
                <p>We envision a future where every aspiring entrepreneur has access to the mentorship, resources, and community support they need to build successful, sustainable businesses.</p>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="section">
    <div class="container">
        <div class="card" style="text-align: center; margin-bottom: 3rem;">
            <h2>Our Core Values</h2>
            <p>These principles guide everything we do at UdyogWave</p>
        </div>
        
        <div class="grid-3">
            <div class="card">
                <div style="width: 80px; height: 80px; background: var(--course-primary); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white; margin: 0 auto 1.5rem; box-shadow: var(--course-glow);">
                    🎯
                </div>
                <h3>Excellence</h3>
                <p>We strive for excellence in everything we do, from our curriculum design to our mentorship quality.</p>
            </div>
            
            <div class="card">
                <div style="width: 80px; height: 80px; background: var(--course-secondary); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white; margin: 0 auto 1.5rem; box-shadow: var(--course-glow);">
                    🤝
                </div>
                <h3>Community</h3>
                <p>We believe in the power of community and the importance of supporting each other's entrepreneurial journeys.</p>
            </div>
            
            <div class="card">
                <div style="width: 80px; height: 80px; background: var(--course-accent); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white; margin: 0 auto 1.5rem; box-shadow: var(--course-glow);">
                    💡
            </div>
                <h3>Innovation</h3>
                <p>We continuously innovate our teaching methods and business frameworks to stay ahead of the curve.</p>
            </div>
        </div>
    </div>
</section>

<!-- Timeline Section -->
<section class="section">
    <div class="container">
        <div class="card" style="text-align: center; margin-bottom: 3rem;">
            <h2>Our Journey</h2>
            <p>From humble beginnings to becoming a leading entrepreneurship platform</p>
        </div>
        
        <div class="timeline" style="position: relative; max-width: 800px; margin: 0 auto;">
            <div class="timeline-line-progress" id="timelineLineProgress" style="position: absolute; left: 50%; top: 0; width: 3px; background: var(--course-primary); transform: translateX(-50%); z-index: 1; height: 0; transition: height 0.3s ease;"></div>
            
            <div class="timeline-item" style="position: relative; margin-bottom: 4rem; padding-left: 60%; animation: slideInLeft 0.6s ease-out;">
                <div class="timeline-card card" style="position: relative; z-index: 2;">
                    <div class="timeline-year" style="color: var(--course-accent); font-weight: 700; font-size: 1.25rem; margin-bottom: 0.5rem;">2020</div>
                    <h3>Foundation</h3>
                    <p>UdyogWave was founded with a simple mission: to make entrepreneurship education accessible to everyone. We started with a small team and big dreams.</p>
                </div>
            </div>
            
            <div class="timeline-item" style="position: relative; margin-bottom: 4rem; padding-right: 60%; text-align: right; animation: slideInRight 0.6s ease-out 0.2s both;">
                <div class="timeline-card card" style="position: relative; z-index: 2;">
                    <div class="timeline-year" style="color: var(--course-accent); font-weight: 700; font-size: 1.25rem; margin-bottom: 0.5rem;">2021</div>
                    <h3>First 1000 Students</h3>
                    <p>We reached our first milestone of 1000 students, proving that there was a real need for accessible entrepreneurship education in India.</p>
                </div>
            </div>
            
            <div class="timeline-item" style="position: relative; margin-bottom: 4rem; padding-left: 60%; animation: slideInLeft 0.6s ease-out 0.4s both;">
                <div class="timeline-card card" style="position: relative; z-index: 2;">
                    <div class="timeline-year" style="color: var(--course-accent); font-weight: 700; font-size: 1.25rem; margin-bottom: 0.5rem;">2022</div>
                    <h3>Platform Expansion</h3>
                    <p>Launched our comprehensive online platform with video courses, live mentorship sessions, and a thriving community of entrepreneurs.</p>
                </div>
            </div>
            
            <div class="timeline-item" style="position: relative; margin-bottom: 4rem; padding-right: 60%; text-align: right; animation: slideInRight 0.6s ease-out 0.6s both;">
                <div class="timeline-card card" style="position: relative; z-index: 2;">
                    <div class="timeline-year" style="color: var(--course-accent); font-weight: 700; font-size: 1.25rem; margin-bottom: 0.5rem;">2023</div>
                    <h3>10,000+ Success Stories</h3>
                    <p>Celebrated over 10,000 successful entrepreneurs who started their journey with UdyogWave and built thriving businesses.</p>
                </div>
            </div>
            
            <div class="timeline-item" style="position: relative; padding-left: 60%; animation: slideInLeft 0.6s ease-out 0.8s both;">
                <div class="timeline-card card" style="position: relative; z-index: 2;">
                    <div class="timeline-year" style="color: var(--course-accent); font-weight: 700; font-size: 1.25rem; margin-bottom: 0.5rem;">2024</div>
                    <h3>Global Reach</h3>
                    <p>Expanded our reach globally, helping entrepreneurs from over 50 countries achieve their dreams and build successful businesses.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="section">
    <div class="container">
        <div class="card" style="text-align: center; margin-bottom: 3rem;">
            <h2>Meet Our Team</h2>
            <p>The passionate individuals behind UdyogWave's success</p>
        </div>
        
        <div class="grid-3">
            <div class="card" style="text-align: center;">
                <div style="width: 120px; height: 120px; background: var(--course-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white; margin: 0 auto 1.5rem; border: 4px solid var(--course-border); box-shadow: var(--course-glow);">
                    👨‍💼
                </div>
                <h3>Rajesh Kumar</h3>
                <p style="color: var(--course-accent); font-weight: 600; margin-bottom: 1rem;">Founder & CEO</p>
                <p>Serial entrepreneur with 15+ years of experience in building and scaling businesses across various industries.</p>
            </div>
            
            <div class="card" style="text-align: center;">
                <div style="width: 120px; height: 120px; background: var(--course-secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white; margin: 0 auto 1.5rem; border: 4px solid var(--course-border); box-shadow: var(--course-glow);">
                    👩‍💼
                </div>
                <h3>Priya Sharma</h3>
                <p style="color: var(--course-accent); font-weight: 600; margin-bottom: 1rem;">Head of Education</p>
                <p>Education specialist with expertise in curriculum design and adult learning methodologies.</p>
            </div>
            
            <div class="card" style="text-align: center;">
                <div style="width: 120px; height: 120px; background: var(--course-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white; margin: 0 auto 1.5rem; border: 4px solid var(--course-border); box-shadow: var(--course-glow);">
                    👨‍💻
                </div>
                <h3>Amit Singh</h3>
                <p style="color: var(--course-accent); font-weight: 600; margin-bottom: 1rem;">CTO</p>
                <p>Technology leader focused on creating innovative learning platforms and seamless user experiences.</p>
            </div>
        </div>
    </div>
</section>

<script>
// Timeline Animation
document.addEventListener('DOMContentLoaded', function() {
    // Intersection Observer for timeline
    const timelineObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, { threshold: 0.3 });

    // Observe timeline items
    document.querySelectorAll('.timeline-item').forEach(item => {
        timelineObserver.observe(item);
    });

    // Timeline progress animation
    const updateTimelineProgress = () => {
        const timeline = document.querySelector('.timeline');
        const progressLine = document.getElementById('timelineLineProgress');
        const items = document.querySelectorAll('.timeline-item');
        
        if (!timeline || !progressLine || items.length === 0) return;
        
        const timelineTop = timeline.offsetTop;
        const timelineHeight = timeline.offsetHeight;
        const scrollPosition = window.pageYOffset;
        const windowHeight = window.innerHeight;
        
        const startPoint = timelineTop - windowHeight * 0.8;
        const endPoint = timelineTop + timelineHeight;
        
        if (scrollPosition >= startPoint && scrollPosition <= endPoint) {
            const progress = Math.min(100, Math.max(0, (scrollPosition - startPoint) / (endPoint - startPoint) * 100));
            progressLine.style.height = `${progress}%`;
        }
    };

    // Throttled scroll handler
    let ticking = false;
    const handleScroll = () => {
        if (!ticking) {
            requestAnimationFrame(() => {
                updateTimelineProgress();
                ticking = false;
            });
            ticking = true;
        }
    };

    window.addEventListener('scroll', handleScroll);
    updateTimelineProgress(); // Initial call

    // Card hover effects
    document.querySelectorAll('.card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
});

// Timeline animations
@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
