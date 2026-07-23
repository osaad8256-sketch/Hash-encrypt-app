<?php $__env->startSection('title', 'تعديل مستخدم'); ?>
<?php $__env->startSection('page_title', '✏️ تعديل مستخدم: ' . $user->name); ?>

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

<div class="soft-card max-w-2xl mx-auto fade-up">
    <form method="POST" action="<?php echo e(route('admin.users.update', $user->id)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <!-- ===== الاسم ===== -->
        <div class="mb-4">
            <label class="block font-bold text-[#e8e8f0] mb-2">👤 الاسم <span class="text-red-500">*</span></label>
            <input type="text" name="name" required value="<?php echo e(old('name', $user->name)); ?>"
                   class="input-dark">
        </div>

        <!-- ===== البريد الإلكتروني ===== -->
        <div class="mb-4">
            <label class="block font-bold text-[#e8e8f0] mb-2">📧 البريد الإلكتروني <span class="text-red-500">*</span></label>
            <input type="email" name="email" required value="<?php echo e(old('email', $user->email)); ?>"
                   class="input-dark">
        </div>

        <!-- ===== ✅ صلاحية المدير ===== -->
        <div class="mb-4 p-4 bg-[#00ff88]/5 rounded-lg border border-[#00ff88]/20">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_admin" value="1" 
                       <?php echo e($user->is_admin ? 'checked' : ''); ?>

                       class="w-5 h-5 text-[#00ff88] rounded focus:ring-[#00ff88]">
                <span class="font-bold text-[#00ff88]">
                    <i class="fas fa-crown ml-2"></i>
                    مدير النظام (Admin)
                </span>
            </label>
            <p class="text-sm text-[#8892a0] mt-1 mr-7">✅ لديه صلاحية كاملة على جميع أقسام الموقع</p>
        </div>

        <!-- ===== الدور ===== -->
        <?php if(!$user->is_admin): ?>
        <div class="mb-4">
            <label class="block font-bold text-[#e8e8f0] mb-2">🔑 الدور</label>
            <select name="role" class="input-dark">
                <option value="">بدون دور</option>
                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($role->id); ?>" 
                        <?php echo e($user->roles->contains($role->id) ? 'selected' : ''); ?>>
                        <?php echo e($role->display_name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <p class="text-sm text-[#8892a0] mt-1">الدور يحدد صلاحيات المستخدم</p>
        </div>
        <?php endif; ?>

        <!-- ===== الصلاحيات المباشرة ===== -->
        <?php if(!$user->is_admin): ?>
        <div class="mb-4 p-4 bg-[#1a1a2e] rounded-lg border border-[#1a1a2e]">
            <label class="block font-bold mb-3 text-[#00ff88]">
                <i class="fas fa-shield-alt ml-2"></i>
                الصلاحيات المباشرة
            </label>
            <div class="grid grid-cols-2 gap-2">
                <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="flex items-center gap-2 p-2 border border-[#1a1a2e] rounded hover:bg-[#1a1a2e] cursor-pointer transition">
                    <input type="checkbox" name="permissions[]" value="<?php echo e($permission->id); ?>"
                        <?php echo e($user->permissions->contains($permission->id) ? 'checked' : ''); ?>

                        class="text-[#00ff88] rounded focus:ring-[#00ff88]">
                    <span class="text-sm text-[#e8e8f0]"><?php echo e($permission->display_name); ?></span>
                </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <p class="text-sm text-[#8892a0] mt-2">هذه الصلاحيات تضاف بجانب صلاحيات الدور</p>
        </div>
        <?php endif; ?>

        <!-- ===== حالة المستخدم ===== -->
        <div class="mb-4 p-4 bg-[#1a1a2e] rounded-lg border border-[#1a1a2e]">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" 
                       <?php echo e($user->is_active ? 'checked' : ''); ?>

                       class="w-5 h-5 text-[#00ff88] rounded focus:ring-[#00ff88]">
                <span class="font-bold text-[#e8e8f0]">✅ نشط</span>
            </label>
            <p class="text-sm text-[#8892a0] mt-1 mr-7">إذا كان غير نشط، لن يستطيع المستخدم تسجيل الدخول</p>
        </div>

        <!-- ===== معلومات إضافية ===== -->
        <div class="mb-4 p-4 bg-yellow-500/10 rounded-lg border border-yellow-500/20">
            <h4 class="font-bold text-yellow-400 mb-2">ℹ️ معلومات المستخدم</h4>
            <div class="text-sm text-yellow-300 space-y-1">
                <p><strong>تاريخ التسجيل:</strong> <?php echo e($user->created_at->format('Y-m-d H:i')); ?></p>
                <?php if($user->last_login_at): ?>
                    <p><strong>آخر تسجيل دخول:</strong> <?php echo e($user->last_login_at->diffForHumans()); ?></p>
                <?php endif; ?>
                <?php if($user->isBanned()): ?>
                    <p class="text-red-400"><strong>⚠️ محظور حتى:</strong> <?php echo e($user->banned_until->format('Y-m-d')); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <button type="submit" class="w-full btn-primary text-center text-lg">
            <i class="fas fa-save ml-2"></i> تحديث المستخدم
        </button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/admin/users/edit.blade.php ENDPATH**/ ?>