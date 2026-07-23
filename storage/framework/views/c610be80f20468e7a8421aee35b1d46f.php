

<?php $__env->startSection('title', 'إدارة الأدوار'); ?>
<?php $__env->startSection('page_title', '🔑 إدارة الأدوار والصلاحيات'); ?>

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
        <h3 class="font-bold text-[#e8e8f0] text-lg">الأدوار في النظام</h3>
        <a href="<?php echo e(route('admin.roles.create')); ?>" class="btn-primary text-sm">
            <i class="fas fa-plus ml-2"></i> إضافة دور جديد
        </a>
    </div>

    <div class="overflow-x-auto table-dark">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">#</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الدور</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الوصف</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الصلاحيات</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="px-4 py-2 text-[#8892a0]"><?php echo e($role->id); ?></td>
                    <td class="px-4 py-2 font-bold text-[#e8e8f0]"><?php echo e($role->display_name); ?></td>
                    <td class="px-4 py-2 text-sm text-[#8892a0]"><?php echo e($role->description); ?></td>
                    <td class="px-4 py-2">
                        <span class="bg-[#1a1a2e] text-[#8892a0] px-2 py-1 rounded text-xs">
                            <?php echo e($role->permissions->count()); ?> صلاحية
                        </span>
                    </td>
                    <td class="px-4 py-2">
                        <a href="<?php echo e(route('admin.roles.edit', $role->id)); ?>" class="text-[#00ff88] hover:text-[#00cc66] transition ml-2">
                            <i class="fas fa-edit"></i>
                        </a>
                        <?php if($role->name !== 'admin'): ?>
                            <form action="<?php echo e(route('admin.roles.destroy', $role->id)); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-400 hover:text-red-300 transition" onclick="return confirm('حذف الدور؟')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/admin/roles/index.blade.php ENDPATH**/ ?>