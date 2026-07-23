<?php $__env->startSection('title', 'CyberHub - Cybersecurity Platform'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .hero-soft {
        background: linear-gradient(145deg, rgba(18,18,26,0.8), rgba(10,10,15,0.9));
        border-radius: 32px;
        padding: 0;
        text-align: center;
        border: 1px solid rgba(0, 255, 136, 0.06);
        overflow: hidden;
        position: relative;
        min-height: 380px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .banner-video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        min-height: 380px;
        max-height: 450px;
        display: block;
        position: relative;
        z-index: 1;
    }
    .banner-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        min-height: 380px;
        max-height: 450px;
        display: none;
        position: relative;
        z-index: 1;
    }

    .hero-overlay {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        z-index: 2;
        background: linear-gradient(180deg, rgba(10,10,15,0.2) 0%, rgba(10,10,15,0.7) 100%);
        pointer-events: none;
    }

    .sound-toggle {
        position: absolute;
        bottom: 16px;
        right: 16px;
        z-index: 20;
        background: rgba(0,0,0,0.5);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.08);
        color: #fff;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }
    .sound-toggle:hover {
        background: rgba(0,0,0,0.7);
        border-color: #00ff88;
        transform: scale(1.1);
    }

    .hero-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 10;
        width: 90%;
        max-width: 650px;
        padding: 20px;
    }
    .hero-content h1 {
        font-size: 2.8rem;
        font-weight: 800;
        color: #fff;
        margin-bottom: 6px;
    }
    .hero-content h1 span {
        color: #00ff88;
    }
    .hero-content p {
        color: rgba(255,255,255,0.8);
        font-size: 1.05rem;
        max-width: 520px;
        margin: 0 auto 14px;
        line-height: 1.7;
    }

    .badge-light {
        background: rgba(255,255,255,0.06);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.06);
        padding: 4px 14px;
        border-radius: 40px;
        font-size: 0.75rem;
        color: rgba(255,255,255,0.7);
        display: inline-block;
        margin: 3px;
        transition: all 0.3s;
    }
    .badge-light:hover {
        background: rgba(255,255,255,0.12);
        border-color: #00ff88;
        transform: translateY(-2px);
    }

    .typing-text {
        overflow: hidden;
        border-left: 3px solid #00ff88;
        white-space: nowrap;
        width: 0;
        animation: typing 2s steps(30) forwards, blink 0.8s step-end infinite;
        display: inline-block;
    }
    @keyframes typing {
        from { width: 0; }
        to { width: 100%; }
    }
    @keyframes blink {
        50% { border-color: transparent; }
    }

    .btn-hero {
        background: linear-gradient(135deg, #00ff88, #00cc66);
        color: #0a0a0f;
        font-weight: 700;
        padding: 14px 40px;
        border-radius: 40px;
        transition: all 0.3s;
        box-shadow: 0 0 30px rgba(0, 255, 136, 0.15);
        display: inline-block;
        text-decoration: none;
        font-size: 1rem;
        position: relative;
        overflow: hidden;
        animation: pulse 2s ease-in-out infinite;
    }
    .btn-hero:hover {
        transform: scale(1.04);
        box-shadow: 0 0 50px rgba(0, 255, 136, 0.3);
    }
    @keyframes pulse {
        0%, 100% { box-shadow: 0 0 30px rgba(0,255,136,0.15); }
        50% { box-shadow: 0 0 60px rgba(0,255,136,0.35); }
    }

    .service-round {
        background: rgba(18,18,26,0.5);
        border-radius: 20px;
        padding: 24px 16px;
        text-align: center;
        border: 1px solid rgba(0,255,136,0.04);
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        text-decoration: none;
        color: #e8e8f0;
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }
    .service-round::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at 50% 0%, rgba(0,255,136,0.03) 0%, transparent 50%);
        opacity: 0;
        transition: opacity 0.6s;
    }
    .service-round:hover::before {
        opacity: 1;
    }
    .service-round:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: rgba(0,255,136,0.2);
        box-shadow: 0 12px 50px rgba(0,0,0,0.3);
        color: #e8e8f0;
    }
    .service-round .icon {
        font-size: 2.6rem;
        margin-bottom: 8px;
        display: block;
        transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .service-round:hover .icon {
        transform: rotate(360deg) scale(1.1);
    }
    .service-round h3 { font-weight: 600; font-size: 1rem; margin-bottom: 2px; }
    .service-round p { font-size: 0.8rem; color: #8892a0; }

    .stat-soft {
        background: rgba(18,18,26,0.5);
        border-radius: 16px;
        padding: 20px 16px;
        text-align: center;
        border: 1px solid rgba(0,255,136,0.04);
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        position: relative;
        overflow: hidden;
    }
    .stat-soft:hover {
        transform: translateY(-6px);
        border-color: rgba(0,255,136,0.12);
        box-shadow: 0 8px 40px rgba(0,0,0,0.15);
    }
    .stat-soft .num {
        font-size: 2.4rem;
        font-weight: 800;
        color: #00ff88;
        font-family: 'Courier New', monospace;
    }
    .stat-soft .label {
        color: #8892a0;
        font-size: 0.85rem;
        margin-top: 2px;
    }

    .cta-soft {
        background: linear-gradient(135deg, rgba(0,255,136,0.06), rgba(0,204,102,0.03));
        border-radius: 32px;
        padding: 40px 24px;
        text-align: center;
        border: 1px solid rgba(0,255,136,0.04);
        position: relative;
        overflow: hidden;
        transition: all 0.4s;
    }
    .cta-soft:hover {
        border-color: rgba(0,255,136,0.12);
        transform: scale(1.01);
    }
    .cta-soft h2 {
        font-size: 2rem;
        font-weight: 700;
        color: #e8e8f0;
        position: relative;
        z-index: 1;
    }
    .cta-soft p {
        color: #8892a0;
        font-size: 1rem;
        max-width: 480px;
        margin: 8px auto 20px;
        position: relative;
        z-index: 1;
    }
    .cta-soft .btn-white {
        background: linear-gradient(135deg, #00ff88, #00cc66);
        color: #0a0a0f;
        padding: 12px 36px;
        border-radius: 40px;
        font-weight: 700;
        transition: all 0.3s;
        display: inline-block;
        box-shadow: 0 0 30px rgba(0,255,136,0.15);
        text-decoration: none;
        font-size: 1rem;
        position: relative;
        z-index: 1;
        animation: pulse 2s ease-in-out infinite;
    }
    .cta-soft .btn-white:hover {
        transform: scale(1.04);
        box-shadow: 0 0 50px rgba(0,255,136,0.25);
    }

    .section-title {
        font-size: 2rem;
        font-weight: 700;
        text-align: center;
        color: #e8e8f0;
        margin-bottom: 4px;
    }
    .section-subtitle {
        text-align: center;
        color: #8892a0;
        font-size: 1rem;
        margin-bottom: 28px;
    }

    @media (max-width: 768px) {
        .hero-content h1 { font-size: 2rem; }
        .hero-content p { font-size: 0.95rem; }
        .banner-video { min-height: 300px; max-height: 380px; }
        .banner-image { min-height: 300px; max-height: 380px; }
        .section-title { font-size: 1.6rem; }
        .cta-soft h2 { font-size: 1.6rem; }
        .stat-soft .num { font-size: 1.8rem; }
    }
    @media (max-width: 480px) {
        .hero-content h1 { font-size: 1.6rem; }
        .btn-hero { padding: 10px 24px; font-size: 0.9rem; }
        .cta-soft { padding: 28px 16px; }
        .cta-soft h2 { font-size: 1.3rem; }
    }
</style>

<!-- ===== Banner ===== -->
<section class="hero-soft mb-10" data-aos="fade-up" data-aos-duration="800">
    <video id="bannerVideo" class="banner-video" muted playsinline>
        <source src="<?php echo e(asset('videos/banner.mp4')); ?>" type="video/mp4">
    </video>
    <img id="bannerImage" class="banner-image" src="<?php echo e(asset('images/banner.jpg')); ?>" alt="CyberHub">
    <div class="hero-overlay"></div>

    <button class="sound-toggle" id="soundToggle">
        <i class="fas fa-volume-mute"></i>
    </button>

    <div class="hero-content">
        <div class="text-5xl mb-3" data-aos="zoom-in" data-aos-delay="100">🛡️</div>
        <h1 data-aos="fade-up" data-aos-delay="150">
            <span class="typing-text">CyberHub</span>
        </h1>
        <p data-aos="fade-up" data-aos-delay="200">All-in-One Cybersecurity Platform</p>
        <div class="flex flex-wrap justify-center gap-1 mb-4" data-aos="fade-up" data-aos-delay="250">
            <span class="badge-light">🔒 AES-256 Encryption</span>
            <span class="badge-light">⚡ High Performance</span>
            <span class="badge-light">💯 Free</span>
        </div>
        <div data-aos="fade-up" data-aos-delay="300">
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('vaultpass.index')); ?>" class="btn-hero">🚀 Get Started</a>
            <?php else: ?>
                <a href="<?php echo e(route('register')); ?>" class="btn-hero">🚀 Create Account</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== Stats ===== -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-10">
    <div class="stat-soft" data-aos="fade-up" data-aos-delay="50">
        <div class="num" data-count="8">0</div>
        <div class="label">Services</div>
    </div>
    <div class="stat-soft" data-aos="fade-up" data-aos-delay="100">
        <div class="num" data-count="256">0</div>
        <div class="label">Bit Encryption</div>
    </div>
    <div class="stat-soft" data-aos="fade-up" data-aos-delay="150">
        <div class="num" data-count="99">0</div>
        <div class="label">% Security</div>
    </div>
    <div class="stat-soft" data-aos="fade-up" data-aos-delay="200">
        <div class="num" data-count="100">0</div>
        <div class="label">% Free</div>
    </div>
</div>

<!-- ===== Services ===== -->
<h2 class="section-title" data-aos="fade-up">🌟 Our Services</h2>
<p class="section-subtitle" data-aos="fade-up" data-aos-delay="50">Complete protection in one place</p>

<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-10">
    <?php
        $services = [
            ['VaultPass', '🔐', 'Password Manager', 'vaultpass.index'],
            ['SecureShare', '📤', 'Secure File Sharing', 'secureshare.index'],
            ['VaultCheck', '🔍', 'Breach Detection', 'vaultcheck.index'],
            ['PhishGuard', '🛡️', 'Phishing Detection', 'phishguard.index'],
            ['PassGuard', '🔑', 'Strength Check', 'passguard.index'],
            ['PrivacyCleaner', '🧹', 'Data Cleaner', 'privacy.index'],
            ['Shortener', '🔗', 'URL Shortener', 'shortener.index'],
            ['Scanner', '🛡️', 'Website Scanner', 'scanner.index'],
        ];
    ?>
    <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e(route($s[3])); ?>" class="service-round" data-aos="fade-up" data-aos-delay="<?php echo e(50 + $loop->index * 30); ?>">
        <span class="icon"><?php echo e($s[1]); ?></span>
        <h3><?php echo e($s[0]); ?></h3>
        <p><?php echo e($s[2]); ?></p>
    </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<!-- ===== CTA ===== -->
<section class="cta-soft" data-aos="zoom-in" data-aos-duration="600">
    <h2>🚀 Ready to Start?</h2>
    <p>Join now and enjoy all CyberHub services for free</p>
    <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(route('vaultpass.index')); ?>" class="btn-white">Get Started</a>
    <?php else: ?>
        <a href="<?php echo e(route('register')); ?>" class="btn-white">Create Account</a>
    <?php endif; ?>
</section>

<!-- ===== Testimonials ===== -->
<section class="mt-6 text-center">
    <a href="<?php echo e(route('feedback.testimonials')); ?>"
       class="inline-flex items-center gap-2 text-[#00ff88] hover:text-[#00cc66] transition-all duration-300 hover:scale-105">
        <i class="fas fa-comments text-xl"></i>
        <span class="font-semibold">💬 Customer Testimonials</span>
        <span class="text-xs bg-[#00ff88]/10 px-2 py-0.5 rounded-full text-[#8892a0]">
            <?php echo e(\App\Models\Feedback::count() ?? 0); ?>

        </span>
    </a>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const video = document.getElementById('bannerVideo');
        const image = document.getElementById('bannerImage');
        const soundToggle = document.getElementById('soundToggle');

        video.addEventListener('loadedmetadata', function() {
            video.play();
        });

        video.addEventListener('ended', function() {
            video.style.display = 'none';
            image.style.display = 'block';
        });

        video.addEventListener('error', function() {
            video.style.display = 'none';
            image.style.display = 'block';
        });

        soundToggle.addEventListener('click', function() {
            if (video.muted) {
                video.muted = false;
                soundToggle.innerHTML = '<i class="fas fa-volume-up"></i>';
            } else {
                video.muted = true;
                soundToggle.innerHTML = '<i class="fas fa-volume-mute"></i>';
            }
        });

        function animateCounter(el) {
            const target = parseInt(el.dataset.count);
            let current = 0;
            const increment = Math.ceil(target / 40);
            const stepTime = Math.floor(1500 / 40);

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                el.textContent = current;
            }, stepTime);
        }

        const statElements = document.querySelectorAll('.stat-soft');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const num = entry.target.querySelector('.num');
                    if (num && !num.dataset.counted) {
                        num.dataset.counted = 'true';
                        animateCounter(num);
                    }
                }
            });
        }, { threshold: 0.3 });

        statElements.forEach(el => observer.observe(el));
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/dashboard/index.blade.php ENDPATH**/ ?>