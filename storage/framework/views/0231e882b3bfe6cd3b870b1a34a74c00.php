

<?php $__env->startSection('title', 'PrivacyCleaner - مسح البيانات الرقمية'); ?>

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

<div class="max-w-4xl mx-auto">
    <div class="soft-card fade-up">
        <div class="text-center mb-8">
            <div class="text-6xl mb-4 float-soft">🧹</div>
            <h1 class="text-3xl font-bold text-[#e8e8f0]">PrivacyCleaner</h1>
            <p class="text-[#8892a0] mt-2">اطلب حذف بياناتك من المواقع والخدمات المختلفة</p>
        </div>

        <?php if(session('success')): ?>
            <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-lg mb-4">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg mb-4">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <!-- ===== نموذج طلب حذف ===== -->
        <form method="POST" action="<?php echo e(route('privacy.store')); ?>" class="space-y-4 fade-up">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-[#8892a0] font-semibold mb-2">
                    🌐 اختر المنصة <span class="text-red-500">*</span>
                </label>
                <select name="platform" required 
                        class="w-full px-4 py-3 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0]">
                    <option value="">-- اختر منصة --</option>
                    <?php $__currentLoopData = $platforms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $platform): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>"><?php echo e($platform['name']); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-[#8892a0] font-semibold mb-2">
                    📧 البريد الإلكتروني المسجل <span class="text-red-500">*</span>
                </label>
                <input type="email" name="email" required
                       value="<?php echo e(old('email')); ?>"
                       placeholder="example@email.com"
                       class="w-full px-4 py-3 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]">
            </div>

            <button type="submit" 
                    class="w-full bg-gradient-to-r from-red-600 to-pink-600 text-white py-3 rounded-xl hover:shadow-lg transition transform hover:scale-[1.02] font-semibold text-lg">
                <i class="fas fa-trash-alt ml-2"></i>
                تقديم طلب حذف البيانات
            </button>
        </form>

        <!-- ===== تاريخ الطلبات ===== -->
        <?php if(isset($requests) && $requests->count() > 0): ?>
        <div class="mt-8 fade-up">
            <h3 class="font-bold text-[#e8e8f0] text-lg mb-4">📋 طلبات حذف البيانات السابقة</h3>
            <div class="space-y-3">
                <?php $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex justify-between items-center p-4 bg-[#12121a] rounded-xl border border-[#1a1a2e]">
                    <div>
                        <div class="font-semibold text-[#e8e8f0]"><?php echo e($request->platform_name); ?></div>
                        <div class="text-sm text-[#8892a0]"><?php echo e($request->created_at->diffForHumans()); ?></div>
                    </div>
                    <div>
                        <?php if($request->status == 'pending'): ?>
                            <span class="px-3 py-1 bg-yellow-500/20 text-yellow-400 rounded-full text-xs">⏳ قيد الانتظار</span>
                        <?php elseif($request->status == 'in_progress'): ?>
                            <span class="px-3 py-1 bg-blue-500/20 text-blue-400 rounded-full text-xs">🔄 قيد التنفيذ</span>
                        <?php elseif($request->status == 'completed'): ?>
                            <span class="px-3 py-1 bg-green-500/20 text-green-400 rounded-full text-xs">✅ مكتمل</span>
                        <?php else: ?>
                            <span class="px-3 py-1 bg-red-500/20 text-red-400 rounded-full text-xs">❌ مرفوض</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- ===== نصائح ===== -->
        <div class="mt-8 p-6 bg-[#12121a] rounded-xl border border-[#1a1a2e] fade-up">
            <h3 class="font-bold text-yellow-400 text-lg mb-3">⚠️ تنبيهات مهمة:</h3>
            <ul class="space-y-2 text-[#8892a0]">
                <li>✅ <strong class="text-[#e8e8f0]">حذف البيانات</strong> قد يستغرق من 30 إلى 90 يوم حسب سياسة كل منصة</li>
                <li>✅ <strong class="text-[#e8e8f0]">تأكد من صحة البريد الإلكتروني</strong> المدخل لاستلام تأكيد الحذف</li>
                <li>✅ <strong class="text-[#e8e8f0]">احتفظ بنسخة</strong> من البيانات المهمة قبل طلب الحذف</li>
                <li>✅ <strong class="text-[#e8e8f0]">بعض المنصات</strong> تتطلب خطوات إضافية لإكمال عملية الحذف</li>
            </ul>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/privacy/index.blade.php ENDPATH**/ ?>