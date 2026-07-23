<?php $__env->startSection('title', 'PassGuard - فحص قوة كلمة المرور'); ?>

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
</style>

<div class="max-w-3xl mx-auto">
    <div class="soft-card fade-up">
        <div class="text-center mb-8">
            <div class="text-6xl mb-4 float-soft">🔑</div>
            <h1 class="text-3xl font-bold text-[#e8e8f0]">PassGuard</h1>
            <p class="text-[#8892a0] mt-2">فحص قوة كلمة المرور ومعرفة مدى أمانها</p>
        </div>

        <form method="POST" action="<?php echo e(route('passguard.check')); ?>" class="space-y-4 fade-up">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-[#8892a0] font-semibold mb-2">
                    📝 أدخل كلمة المرور للفحص:
                </label>
                <div class="relative">
                    <input type="password" name="password" id="password" required
                           placeholder="مثال: MySecure@Password123"
                           class="w-full px-4 py-3 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568] pr-12">
                    <button type="button" onclick="togglePassword()" 
                            class="absolute left-3 top-1/2 transform -translate-y-1/2 text-[#8892a0] hover:text-[#e8e8f0] transition">
                        <i id="eyeIcon" class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="mt-2 text-sm text-[#8892a0]">
                    <i class="fas fa-info-circle ml-1"></i>
                    كلمة المرور <span class="font-bold text-[#e8e8f0]">لا تُخزن</span>، الفحص يتم محلياً في المتصفح
                </div>
            </div>
            <button type="submit" 
                    class="w-full btn-primary text-center text-lg">
                <i class="fas fa-shield-alt ml-2"></i>
                فحص كلمة المرور
            </button>
        </form>

        <?php if(isset($result)): ?>
        <div class="mt-8 p-6 bg-[#12121a] rounded-xl border border-[#1a1a2e] fade-up">
            <h3 class="text-xl font-bold mb-4 text-center text-[#e8e8f0]">📊 نتيجة الفحص</h3>
            
            <div class="text-center mb-6">
                <div class="text-5xl mb-2">
                    <?php echo e($result['emoji'] ?? '🔍'); ?>

                </div>
                <div class="text-2xl font-bold" style="color: <?php echo e($result['color']); ?>">
                    <?php echo e($result['strength']); ?>

                </div>
                <div class="text-sm text-[#8892a0] mt-1">النقاط: <?php echo e($result['score']); ?>/100</div>
            </div>

            <div class="w-full bg-[#1a1a2e] rounded-full h-4 mb-6 overflow-hidden">
                <div class="h-4 rounded-full transition-all duration-1000"
                     style="width: <?php echo e($result['score']); ?>%; background: <?php echo e($result['color']); ?>">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-6">
                <div class="bg-[#0a0a0f] p-3 rounded-lg border border-[#1a1a2e]">
                    <span class="text-[#8892a0] text-sm">📏 الطول</span>
                    <div class="font-bold text-[#e8e8f0] text-lg"><?php echo e($result['length']); ?> حرف</div>
                </div>
                <div class="bg-[#0a0a0f] p-3 rounded-lg border border-[#1a1a2e]">
                    <span class="text-[#8892a0] text-sm">⏱️ وقت الاختراق</span>
                    <div class="font-bold text-[#e8e8f0] text-lg"><?php echo e($result['crack_time']); ?></div>
                </div>
                <div class="bg-[#0a0a0f] p-3 rounded-lg border border-[#1a1a2e]">
                    <span class="text-[#8892a0] text-sm">🔤 أحرف كبيرة</span>
                    <div class="font-bold text-[#e8e8f0] text-lg"><?php echo e($result['has_uppercase'] ? '✅' : '❌'); ?></div>
                </div>
                <div class="bg-[#0a0a0f] p-3 rounded-lg border border-[#1a1a2e]">
                    <span class="text-[#8892a0] text-sm">🔡 أحرف صغيرة</span>
                    <div class="font-bold text-[#e8e8f0] text-lg"><?php echo e($result['has_lowercase'] ? '✅' : '❌'); ?></div>
                </div>
                <div class="bg-[#0a0a0f] p-3 rounded-lg border border-[#1a1a2e]">
                    <span class="text-[#8892a0] text-sm">🔢 أرقام</span>
                    <div class="font-bold text-[#e8e8f0] text-lg"><?php echo e($result['has_numbers'] ? '✅' : '❌'); ?></div>
                </div>
                <div class="bg-[#0a0a0f] p-3 rounded-lg border border-[#1a1a2e]">
                    <span class="text-[#8892a0] text-sm">✨ رموز خاصة</span>
                    <div class="font-bold text-[#e8e8f0] text-lg"><?php echo e($result['has_special'] ? '✅' : '❌'); ?></div>
                </div>
            </div>

            <?php if(count($result['feedback']) > 0): ?>
            <div class="bg-[#0a0a0f] p-4 rounded-lg border border-[#1a1a2e] mb-4">
                <h4 class="font-semibold text-[#e8e8f0] mb-2">📋 التغذية الراجعة:</h4>
                <ul class="space-y-1">
                    <?php $__currentLoopData = $result['feedback']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feedback): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="text-sm <?php echo e(str_starts_with($feedback, '❌') ? 'text-red-400' : (str_starts_with($feedback, '⚠️') ? 'text-yellow-400' : 'text-green-400')); ?>">
                            <?php echo e($feedback); ?>

                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if(isset($result['attack_methods']) && count($result['attack_methods']) > 0): ?>
            <div class="mt-4 p-4 bg-red-500/10 rounded-lg border border-red-500/30">
                <h4 class="font-bold text-red-400 mb-2">⚔️ طرق الاختراق المحتملة:</h4>
                <ul class="space-y-2">
                    <?php $__currentLoopData = $result['attack_methods']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="text-sm text-red-300 flex items-start gap-2">
                        <span class="text-lg"><?php echo e($method['icon']); ?></span>
                        <div>
                            <strong><?php echo e($method['name']); ?></strong>
                            <p class="text-xs text-red-400"><?php echo e($method['description']); ?></p>
                        </div>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>

            <div class="mt-4 p-3 bg-yellow-500/10 rounded-lg border border-yellow-500/30 text-sm text-[#e8e8f0]">
                <i class="fas fa-info-circle ml-1 text-yellow-400"></i>
                كلمة المرور المدخلة: <span class="font-mono font-bold"><?php echo e($password); ?></span>
                <span class="text-xs text-[#8892a0] block mt-1">(لا تُخزن هذه القيمة في قاعدة البيانات)</span>
            </div>
        </div>
        <?php endif; ?>

        <div class="mt-8 p-6 bg-[#12121a] rounded-xl border border-[#1a1a2e] fade-up">
            <h3 class="font-bold text-[#00ff88] text-lg mb-3">💡 نصائح لكلمة مرور قوية:</h3>
            <ul class="space-y-2 text-[#8892a0]">
                <li>✅ <strong class="text-[#e8e8f0]">استخدم 12 حرف أو أكثر</strong> - كلما زاد الطول زادت القوة</li>
                <li>✅ <strong class="text-[#e8e8f0]">مزيج من الأحرف</strong> - كبيرة + صغيرة + أرقام + رموز</li>
                <li>✅ <strong class="text-[#e8e8f0]">تجنب الكلمات الشائعة</strong> - مثل "password" أو "123456"</li>
                <li>✅ <strong class="text-[#e8e8f0]">استخدم جملة</strong> - مثل "MyDog@Home2024!"</li>
                <li>✅ <strong class="text-[#e8e8f0]">كلمة مرور فريدة لكل حساب</strong> - لا تعيد استخدامها</li>
            </ul>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
    }
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/passguard/index.blade.php ENDPATH**/ ?>