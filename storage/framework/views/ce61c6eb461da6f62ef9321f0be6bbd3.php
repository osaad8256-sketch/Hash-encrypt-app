

<?php $__env->startSection('title', 'الإشعارات - لوحة التحكم'); ?>
<?php $__env->startSection('page_title', '🔔 الإشعارات'); ?>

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
        <h3 class="font-bold text-[#e8e8f0] text-lg">جميع الإشعارات</h3>
        <span class="text-sm text-[#8892a0]"><?php echo e(auth()->user()->unreadNotifications->count()); ?> غير مقروء</span>
    </div>

    <div class="space-y-3">
        <?php $__empty_1 = true; $__currentLoopData = auth()->user()->notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex justify-between items-center p-4 rounded-lg border transition 
            <?php echo e($notification->read_at ? 'bg-[#12121a] border-[#1a1a2e]' : 'bg-[#00ff88]/5 border-[#00ff88]/20'); ?>">
            <div>
                <div class="font-medium text-[#e8e8f0]"><?php echo e($notification->data['title'] ?? 'إشعار جديد'); ?></div>
                <div class="text-sm text-[#8892a0]"><?php echo e($notification->data['message'] ?? ''); ?></div>
                <div class="text-xs text-[#4a5568]"><?php echo e($notification->created_at->diffForHumans()); ?></div>
            </div>
            <div class="flex gap-2">
                <?php if(!$notification->read_at): ?>
                    <form action="<?php echo e(route('admin.notifications.mark-read', $notification->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-[#00ff88] hover:text-[#00cc66] text-sm transition">
                            <i class="fas fa-check-circle"></i> قراءة
                        </button>
                    </form>
                <?php endif; ?>
                <form action="<?php echo e(route('admin.notifications.delete', $notification->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="text-red-400 hover:text-red-300 text-sm transition">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="text-center py-12">
            <div class="text-6xl mb-4">🔕</div>
            <h3 class="text-xl font-bold text-[#8892a0]">لا توجد إشعارات</h3>
            <p class="text-[#4a5568]">سيظهر هنا كل الإشعارات الجديدة</p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/admin/notifications/index.blade.php ENDPATH**/ ?>