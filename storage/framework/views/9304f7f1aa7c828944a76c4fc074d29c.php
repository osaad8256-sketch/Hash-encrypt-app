<?php $__env->startSection('title', 'إدارة الأقسام'); ?>
<?php $__env->startSection('page_title', '📂 إدارة أقسام الموقع'); ?>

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
</style>

<div class="soft-card fade-up">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-[#e8e8f0] text-lg">التحكم في أقسام الموقع</h3>
        <span class="text-sm text-[#8892a0]">يمكنك تفعيل/إيقاف أي قسم</span>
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

    <?php if(isset($sections) && $sections->count() > 0): ?>
    <div class="overflow-x-auto table-dark">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">#</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">القسم</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الرابط</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الحالة</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="px-4 py-2 text-[#8892a0]"><?php echo e($section->id); ?></td>
                    <td class="px-4 py-2">
                        <i class="fas <?php echo e($section->icon); ?> ml-2 text-[#00ff88]"></i>
                        <span class="font-medium text-[#e8e8f0]"><?php echo e($section->name); ?></span>
                    </td>
                    <td class="px-4 py-2 text-sm text-[#8892a0]"><?php echo e($section->route); ?></td>
                    <td class="px-4 py-2">
                        <?php if($section->is_active): ?>
                            <span class="bg-green-500/20 text-green-400 px-3 py-1 rounded-full text-xs font-medium">🟢 نشط</span>
                        <?php else: ?>
                            <span class="bg-red-500/20 text-red-400 px-3 py-1 rounded-full text-xs font-medium">🔴 مغلق</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2">
                        <form action="<?php echo e(route('admin.sections.toggle', $section->id)); ?>" method="POST" class="inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <button type="submit" 
                                    class="px-4 py-2 rounded text-sm font-medium transition
                                    <?php echo e($section->is_active ? 'bg-red-500/20 text-red-400 hover:bg-red-500/30' : 'bg-green-500/20 text-green-400 hover:bg-green-500/30'); ?>">
                                <?php echo e($section->is_active ? '🔒 إيقاف' : '🔓 تفعيل'); ?>

                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4 p-4 bg-blue-500/10 rounded-lg border border-blue-500/20">
        <h4 class="font-bold text-blue-400">💡 ملاحظة:</h4>
        <p class="text-blue-300 text-sm">عند إيقاف قسم، لن يتمكن المستخدمين من الوصول إليه. سيظهر لهم رسالة أن القسم غير متاح.</p>
    </div>
    <?php else: ?>
    <div class="text-center py-12">
        <div class="text-6xl mb-4">📂</div>
        <h3 class="text-xl font-bold text-[#8892a0]">لا توجد أقسام</h3>
        <p class="text-[#4a5568] mt-2">لم يتم إضافة أي أقسام بعد</p>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/admin/sections/index.blade.php ENDPATH**/ ?>