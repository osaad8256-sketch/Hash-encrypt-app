<?php $__env->startSection('title', 'المستخدمين - لوحة التحكم'); ?>
<?php $__env->startSection('page_title', '👥 إدارة المستخدمين'); ?>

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
    <div class="flex flex-wrap justify-between items-center mb-4 gap-2">
        <h3 class="font-bold text-[#e8e8f0] text-lg">قائمة المستخدمين</h3>
        <span class="text-sm text-[#8892a0]">إجمالي: <?php echo e($users->total()); ?></span>
    </div>

    <!-- ===== البحث والفلترة ===== -->
    <div class="mb-4">
        <form method="GET" action="<?php echo e(route('admin.users.index')); ?>" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                   placeholder="🔍 بحث بالاسم أو البريد..."
                   class="input-dark flex-1 min-w-[200px]">
            <select name="status" class="input-dark w-auto">
                <option value="">جميع الحالات</option>
                <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>🟢 نشط</option>
                <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>🔴 غير نشط</option>
                <option value="banned" <?php echo e(request('status') == 'banned' ? 'selected' : ''); ?>>🚫 محظور</option>
            </select>
            <button type="submit" class="btn-primary text-sm py-2 px-4">
                <i class="fas fa-search ml-1"></i> بحث
            </button>
            <?php if(request('search') || request('status')): ?>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="bg-[#1a1a2e] hover:bg-[#2a2a44] text-[#8892a0] px-4 py-2 rounded-lg transition text-sm flex items-center">
                    <i class="fas fa-times ml-1"></i> إلغاء
                </a>
            <?php endif; ?>
        </form>
    </div>

    <div class="overflow-x-auto table-dark">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">#</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">المستخدم</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">البريد</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الدور / الصلاحيات</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الحالة</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">تاريخ التسجيل</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="px-4 py-2 text-sm text-[#8892a0]"><?php echo e($user->id); ?></td>
                    <td class="px-4 py-2">
                        <div class="flex items-center gap-2">
                            <?php if($user->avatar): ?>
                                <img src="<?php echo e(asset('storage/avatars/' . $user->avatar)); ?>"
                                     alt="<?php echo e($user->name); ?>"
                                     class="w-8 h-8 rounded-full object-cover border border-[#00ff88]">
                            <?php else: ?>
                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-[#00ff88] to-[#00cc66] flex items-center justify-center text-[#0a0a0f] font-bold text-xs">
                                    <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                                </div>
                            <?php endif; ?>
                            <span class="font-medium text-[#e8e8f0]"><?php echo e($user->name); ?></span>
                        </div>
                    </td>
                    <td class="px-4 py-2 text-sm text-[#8892a0]"><?php echo e($user->email); ?></td>
                    <td class="px-4 py-2">
                        <?php if($user->is_admin): ?>
                            <span class="bg-[#00ff88]/20 text-[#00ff88] px-2 py-1 rounded text-xs font-bold border border-[#00ff88]/30">👑 مدير</span>
                        <?php else: ?>
                            <?php $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="bg-[#1a1a2e] text-[#8892a0] px-2 py-1 rounded text-xs font-medium"><?php echo e($role->display_name); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if($user->permissions->count() > 0): ?>
                                <span class="bg-[#00ff88]/10 text-[#00ff88] px-2 py-1 rounded text-xs font-medium">+<?php echo e($user->permissions->count()); ?> صلاحيات</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2">
                        <?php if($user->isBanned()): ?>
                            <span class="bg-red-500/20 text-red-400 px-2 py-1 rounded text-xs font-medium">🚫 محظور</span>
                        <?php elseif($user->is_active): ?>
                            <span class="bg-green-500/20 text-green-400 px-2 py-1 rounded text-xs font-medium">🟢 نشط</span>
                        <?php else: ?>
                            <span class="bg-gray-500/20 text-gray-400 px-2 py-1 rounded text-xs font-medium">⚪ غير نشط</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2 text-sm text-[#8892a0]">
                        <?php echo e($user->created_at->format('Y-m-d')); ?>

                    </td>
                    <td class="px-4 py-2">
                        <div class="flex items-center gap-2">
                            <!-- ===== زر عرض البيانات ===== -->
                            <a href="<?php echo e(route('admin.users.show', $user->id)); ?>"
                               class="text-blue-400 hover:text-blue-300 transition" title="عرض البيانات">
                                <i class="fas fa-eye"></i>
                            </a>

                            <a href="<?php echo e(route('admin.users.edit', $user->id)); ?>"
                               class="text-[#00ff88] hover:text-[#00cc66] transition" title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>

                            <?php if(!$user->is_admin): ?>
                                <?php if($user->isBanned()): ?>
                                    <form action="<?php echo e(route('admin.users.unban', $user->id)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="text-green-400 hover:text-green-300 transition" title="إلغاء الحظر">
                                            <i class="fas fa-check-circle"></i>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <form action="<?php echo e(route('admin.users.ban', $user->id)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="text-yellow-400 hover:text-yellow-300 transition" title="حظر المستخدم">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <form action="<?php echo e(route('admin.users.destroy', $user->id)); ?>" method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition"
                                            onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')" title="حذف">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-[#4a5568] text-xs">(مدير)</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center py-8 text-[#8892a0]">
                        <i class="fas fa-users text-4xl block mb-2 text-[#4a5568]"></i>
                        لا يوجد مستخدمين
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <?php echo e($users->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/admin/users/index.blade.php ENDPATH**/ ?>