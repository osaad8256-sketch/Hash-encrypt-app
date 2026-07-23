<?php $__env->startSection('title', 'VaultCheck - كشف تسريب البيانات'); ?>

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
    .glow-pulse {
        animation: glowPulse 3s ease-in-out infinite;
    }
    @keyframes glowPulse {
        0%, 100% { box-shadow: 0 0 20px rgba(0, 255, 136, 0.1); }
        50% { box-shadow: 0 0 40px rgba(0, 255, 136, 0.3); }
    }
</style>

<div class="max-w-4xl mx-auto">
    <div class="soft-card fade-up">
        <div class="text-center mb-8">
            <div class="text-6xl mb-4 float-soft">🔍</div>
            <h1 class="text-3xl font-bold text-[#e8e8f0]">VaultCheck</h1>
            <p class="text-[#8892a0] mt-2">كشف إذا كانت بياناتك قد تسربت في أي اختراق معروف</p>
        </div>

        <!-- ===== الإحصائيات ===== -->
        <?php if(isset($stats) && $stats['total'] > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 fade-up">
            <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-[#00ff88]"><?php echo e($stats['total']); ?></div>
                <div class="text-[#8892a0] text-sm">إجمالي الفحوصات</div>
            </div>
            <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-red-500"><?php echo e($stats['breached']); ?></div>
                <div class="text-[#8892a0] text-sm">تم اكتشاف تسريبات</div>
            </div>
            <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-green-500"><?php echo e($stats['safe']); ?></div>
                <div class="text-[#8892a0] text-sm">آمنة</div>
            </div>
        </div>
        <?php endif; ?>

        <!-- ===== Form ===== -->
        <form method="POST" action="<?php echo e(route('vaultcheck.check')); ?>" class="space-y-4 fade-up">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-[#8892a0] font-semibold mb-2">
                    📧 أدخل بريدك الإلكتروني للفحص:
                </label>
                <input type="email" name="email" required
                       value="<?php echo e(old('email', $email ?? '')); ?>"
                       placeholder="example@email.com"
                       class="w-full px-4 py-3 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <button type="submit" 
                    class="w-full btn-primary text-center text-lg glow-pulse">
                <i class="fas fa-search ml-2"></i>
                فحص البريد الإلكتروني
            </button>
        </form>

        <!-- ===== النتائج ===== -->
        <?php if(isset($result)): ?>
        <div class="mt-8 p-6 bg-[#12121a] rounded-xl border border-[#1a1a2e] fade-up">
            <h3 class="text-xl font-bold mb-4 text-center text-[#e8e8f0]">📊 نتيجة الفحص</h3>
            
            <?php if(isset($result['error'])): ?>
                <div class="bg-yellow-500/10 border border-yellow-500/30 text-yellow-400 p-4 rounded-lg">
                    <i class="fas fa-exclamation-triangle ml-2"></i>
                    <?php echo e($result['error']); ?>

                </div>
            <?php else: ?>
                <?php if($result['breached']): ?>
                    <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg mb-4">
                        <i class="fas fa-exclamation-triangle ml-2 text-2xl"></i>
                        <strong>⚠️ تم العثور على <?php echo e($result['count']); ?> تسريب!</strong>
                    </div>
                    
                    <div class="space-y-3 max-h-96 overflow-y-auto">
                        <?php $__currentLoopData = $result['breaches']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $breach): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-[#0a0a0f] p-4 rounded-lg border border-[#1a1a2e]">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold text-[#e8e8f0]"><?php echo e($breach['Name'] ?? 'غير معروف'); ?></h4>
                                    <p class="text-sm text-[#8892a0] mt-1">
                                        <i class="fas fa-calendar ml-1"></i>
                                        تاريخ التسريب: <?php echo e($breach['BreachDate'] ?? 'غير معروف'); ?>

                                    </p>
                                </div>
                                <span class="px-3 py-1 bg-red-500/20 text-red-400 rounded-full text-xs font-semibold">
                                    ⚠️ مخترق
                                </span>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-lg text-center">
                        <i class="fas fa-check-circle ml-2 text-2xl"></i>
                        <strong>✅ لم يتم العثور على أي تسريب لهذا البريد الإلكتروني!</strong>
                        <p class="mt-2 text-sm">بريدك الإلكتروني آمن حالياً</p>
                    </div>
                <?php endif; ?>
                
                <div class="mt-4 text-center">
                    <a href="<?php echo e(route('vaultcheck.history')); ?>" 
                       class="text-[#00ff88] hover:text-[#00cc66] text-sm transition">
                        <i class="fas fa-history ml-1"></i>
                        عرض تاريخ الفحوصات
                    </a>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- ===== نصائح ===== -->
        <div class="mt-8 p-6 bg-[#12121a] rounded-xl border border-[#1a1a2e] fade-up">
            <h3 class="font-bold text-[#00ff88] text-lg mb-3">💡 نصائح لحماية بياناتك:</h3>
            <ul class="space-y-2 text-[#8892a0]">
                <li>✅ <strong class="text-[#e8e8f0]">استخدم كلمات مرور فريدة</strong> لكل حساب</li>
                <li>✅ <strong class="text-[#e8e8f0]">فعّل المصادقة الثنائية (2FA)</strong> على حساباتك المهمة</li>
                <li>✅ <strong class="text-[#e8e8f0]">غيّر كلمات المرور</strong> بانتظام (كل 3-6 أشهر)</li>
                <li>✅ <strong class="text-[#e8e8f0]">لا تعيد استخدام</strong> نفس كلمة المرور في مواقع مختلفة</li>
                <li>✅ <strong class="text-[#e8e8f0]">استخدم مدير كلمات المرور</strong> لتخزينها بأمان</li>
            </ul>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/vaultcheck/index.blade.php ENDPATH**/ ?>