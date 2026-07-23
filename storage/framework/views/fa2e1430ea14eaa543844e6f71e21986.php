

<?php $__env->startSection('title', 'Shortener - مختصر الروابط'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .fade-up {
        opacity: 0;
        transform: translateY(30px);
        animation: fadeUp 0.7s ease forwards;
    }
    .fade-up:nth-child(1) { animation-delay: 0.05s; }
    .fade-up:nth-child(2) { animation-delay: 0.1s; }
    .fade-up:nth-child(3) { animation-delay: 0.15s; }
    .fade-up:nth-child(4) { animation-delay: 0.2s; }
    .fade-up:nth-child(5) { animation-delay: 0.25s; }
    .fade-up:nth-child(6) { animation-delay: 0.3s; }
    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }
    .float-soft {
        animation: floatSoft 6s ease-in-out infinite;
    }
    @keyframes floatSoft {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .glow-pulse {
        animation: glowPulse 3s ease-in-out infinite;
    }
    @keyframes glowPulse {
        0%, 100% { box-shadow: 0 0 20px rgba(0, 255, 136, 0.1); }
        50% { box-shadow: 0 0 40px rgba(0, 255, 136, 0.3); }
    }
</style>

<div class="max-w-5xl mx-auto">
    <div class="soft-card fade-up">
        <!-- ===== Header ===== -->
        <div class="text-center mb-8">
            <div class="text-6xl mb-4 float-soft">🔗</div>
            <h1 class="text-3xl font-bold text-[#e8e8f0]">Shortener</h1>
            <p class="text-[#8892a0] mt-2">اختصر روابطك الطويلة بسهولة وأمان</p>
        </div>

        <!-- ===== الرسائل ===== -->
        <?php if(session('success')): ?>
            <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-lg mb-4 fade-up">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg mb-4 fade-up">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <!-- ===== الإحصائيات ===== -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 text-center fade-up">
                <div class="text-3xl font-bold text-[#00ff88]"><?php echo e($stats['total']); ?></div>
                <div class="text-sm text-[#8892a0]">📊 إجمالي الروابط</div>
            </div>
            <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 text-center fade-up">
                <div class="text-3xl font-bold text-green-500"><?php echo e($stats['active']); ?></div>
                <div class="text-sm text-[#8892a0]">🟢 نشطة</div>
            </div>
            <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 text-center fade-up">
                <div class="text-3xl font-bold text-[#00ff88]"><?php echo e($stats['clicks']); ?></div>
                <div class="text-sm text-[#8892a0]">👆 إجمالي النقرات</div>
            </div>
        </div>

        <!-- ===== نموذج الاختصار ===== -->
        <form method="POST" action="<?php echo e(route('shortener.shorten')); ?>" class="space-y-4 fade-up">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-[#8892a0] font-semibold mb-2">
                    🔗 أدخل الرابط الطويل <span class="text-red-500">*</span>
                </label>
                <input type="url" name="url" required
                       placeholder="https://example.com/very/long/url/here"
                       class="w-full px-4 py-3 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[#8892a0] font-semibold mb-2">
                        ⏰ مدة الصلاحية (أيام)
                    </label>
                    <input type="number" name="expiry_days" min="1" max="30"
                           placeholder="دائم"
                           class="w-full px-4 py-3 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full btn-primary text-center text-lg glow-pulse">
                        <i class="fas fa-link ml-2"></i> اختصار الرابط
                    </button>
                </div>
            </div>
        </form>

        <!-- ===== روابطي المختصرة ===== -->
        <?php if(isset($links) && $links->count() > 0): ?>
        <div class="mt-10 fade-up">
            <h3 class="font-bold text-[#e8e8f0] text-lg mb-4">📋 روابطي المختصرة</h3>
            <div class="space-y-3">
                <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex flex-wrap justify-between items-center p-4 bg-[#12121a] rounded-xl border border-[#1a1a2e] hover:border-[#00ff88]/30 transition-all duration-300">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-[#e8e8f0] truncate">
                            <a href="<?php echo e(route('shortener.redirect', $link->code)); ?>" target="_blank" class="text-[#00ff88] hover:underline">
                                <?php echo e(url('/')); ?>/s/<?php echo e($link->code); ?>

                            </a>
                        </div>
                        <div class="text-sm text-[#8892a0] truncate"><?php echo e($link->original_url); ?></div>
                        <div class="text-xs text-[#4a5568] mt-1 flex flex-wrap gap-2">
                            <span>👆 <?php echo e($link->clicks); ?> نقرة</span>
                            <?php if($link->expires_at): ?>
                                <span>⏰ ينتهي: <?php echo e($link->expires_at->diffForHumans()); ?></span>
                            <?php endif; ?>
                            <?php if($link->isExpired()): ?>
                                <span class="text-red-400">🔴 منتهي</span>
                            <?php else: ?>
                                <span class="text-green-400">🟢 نشط</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="flex gap-2 mt-2 sm:mt-0">
                        <button onclick="copyLink('<?php echo e(route('shortener.redirect', $link->code)); ?>')" 
                                class="text-[#00ff88] hover:text-[#00cc66] transition text-sm px-3 py-1 rounded-lg bg-[#1a1a2e] hover:bg-[#2a2a44]">
                            <i class="fas fa-copy ml-1"></i> نسخ
                        </button>
                        <form action="<?php echo e(route('shortener.destroy', $link->id)); ?>" method="POST" class="inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="text-red-400 hover:text-red-300 transition text-sm px-3 py-1 rounded-lg bg-[#1a1a2e] hover:bg-red-500/20"
                                    onclick="return confirm('هل أنت متأكد من حذف هذا الرابط؟')">
                                <i class="fas fa-trash ml-1"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function copyLink(url) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(() => {
            showCopyFeedback();
        }).catch(() => {
            fallbackCopy(url);
        });
    } else {
        fallbackCopy(url);
    }
}

function fallbackCopy(text) {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    try {
        document.execCommand('copy');
        showCopyFeedback();
    } catch (err) {
        console.log('Copy failed');
    }
    document.body.removeChild(textarea);
}

function showCopyFeedback() {
    const btns = document.querySelectorAll('[onclick^="copyLink"]');
    btns.forEach(btn => {
        const original = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check ml-1"></i> تم';
        btn.style.color = '#00ff88';
        setTimeout(() => {
            btn.innerHTML = original;
            btn.style.color = '';
        }, 1500);
    });
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/shortener/index.blade.php ENDPATH**/ ?>