<?php $__env->startSection('title', 'Send Emails'); ?>
<?php $__env->startSection('page_title', '📧 Send Emails to Users'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .fade-up {
        opacity: 0;
        transform: translateY(30px);
        animation: fadeUp 0.7s ease forwards;
    }
    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="soft-card fade-up max-w-3xl mx-auto">
    <h3 class="text-xl font-bold text-[#e8e8f0] mb-6">📧 Send Email</h3>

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

    <!-- ===== Search Bar ===== -->
    <div class="mb-4">
        <form method="GET" action="<?php echo e(route('admin.email.index')); ?>" class="flex gap-2">
            <div class="flex-1 relative">
                <input type="text" name="search"
                       value="<?php echo e($search ?? ''); ?>"
                       placeholder="🔍 Search by name or email..."
                       class="w-full px-4 py-2.5 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]">
            </div>
            <button type="submit"
                    class="btn-primary text-sm py-2 px-5">
                <i class="fas fa-search"></i> Search
            </button>
            <?php if(isset($search) && $search): ?>
                <a href="<?php echo e(route('admin.email.index')); ?>"
                   class="bg-[#1a1a2e] hover:bg-[#2a2a44] text-[#8892a0] px-4 py-2 rounded-lg transition text-sm flex items-center">
                    <i class="fas fa-times"></i> Clear
                </a>
            <?php endif; ?>
        </form>
        <?php if(isset($search) && $search): ?>
            <p class="text-xs text-[#8892a0] mt-2">
                <i class="fas fa-info-circle"></i>
                Showing results for: <strong class="text-[#e8e8f0]">"<?php echo e($search); ?>"</strong>
                (<?php echo e($users->count()); ?> found)
            </p>
        <?php endif; ?>
    </div>

    <form method="POST" action="<?php echo e(route('admin.email.send')); ?>" class="space-y-4">
        <?php echo csrf_field(); ?>

        <!-- ===== Select Recipients ===== -->
        <div>
            <label class="block text-[#8892a0] font-semibold mb-2">
                👥 Select Recipients <span class="text-red-500">*</span>
            </label>

            <?php if($users->count() > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 max-h-64 overflow-y-auto">
                    <label class="flex items-center gap-2 text-[#e8e8f0] cursor-pointer hover:bg-[#1a1a2e] p-2 rounded">
                        <input type="checkbox" id="select-all" class="text-[#00ff88] rounded">
                        <span class="font-bold text-[#00ff88]">✅ Select All</span>
                        <span class="text-xs text-[#8892a0]">(<?php echo e($users->count()); ?>)</span>
                    </label>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="flex items-center gap-2 text-[#e8e8f0] cursor-pointer hover:bg-[#1a1a2e] p-2 rounded">
                        <input type="checkbox" name="recipients[]" value="<?php echo e($user->id); ?>" class="user-checkbox text-[#00ff88] rounded">
                        <span><?php echo e($user->name); ?> <span class="text-[#8892a0] text-sm">(<?php echo e($user->email); ?>)</span></span>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-8 text-center text-[#8892a0]">
                    <i class="fas fa-users text-4xl block mb-2 text-[#4a5568]"></i>
                    <p>No users found matching "<strong class="text-[#e8e8f0]"><?php echo e($search); ?></strong>"</p>
                    <a href="<?php echo e(route('admin.email.index')); ?>" class="text-[#00ff88] hover:underline text-sm mt-2 inline-block">
                        <i class="fas fa-arrow-left"></i> Show all users
                    </a>
                </div>
            <?php endif; ?>

            <?php $__errorArgs = ['recipients'];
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

        <!-- ===== Subject ===== -->
        <div>
            <label class="block text-[#8892a0] font-semibold mb-2">
                📝 Subject <span class="text-red-500">*</span>
            </label>
            <input type="text" name="subject" required
                   placeholder="Email subject..."
                   class="w-full px-4 py-3 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]">
            <?php $__errorArgs = ['subject'];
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

        <!-- ===== Message ===== -->
        <div>
            <label class="block text-[#8892a0] font-semibold mb-2">
                📄 Message <span class="text-red-500">*</span>
            </label>
            <textarea name="message" rows="8" required
                      placeholder="Write your message here... You can use HTML for formatting"
                      class="w-full px-4 py-3 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]"></textarea>
            <?php $__errorArgs = ['message'];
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

        <!-- ===== Footer ===== -->
        <div class="flex justify-between items-center p-4 bg-[#1a1a2e] rounded-xl">
            <span class="text-[#8892a0]">
                Selected: <span id="selected-count" class="text-[#00ff88] font-bold">0</span> users
            </span>
            <button type="submit"
                    class="btn-primary text-center text-lg glow-pulse">
                <i class="fas fa-paper-plane ml-2"></i>
                Send Email
            </button>
        </div>
    </form>
</div>

<script>
    // ===== Update selected count =====
    document.querySelectorAll('.user-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateCount);
    });

    document.getElementById('select-all')?.addEventListener('change', function() {
        document.querySelectorAll('.user-checkbox').forEach(cb => {
            cb.checked = this.checked;
        });
        updateCount();
    });

    function updateCount() {
        const checked = document.querySelectorAll('.user-checkbox:checked').length;
        document.getElementById('selected-count').textContent = checked;
    }

    // ===== Auto-select all when search results are few =====
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('.user-checkbox');
        if (checkboxes.length > 0 && checkboxes.length <= 5) {
            checkboxes.forEach(cb => cb.checked = true);
            updateCount();
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/admin/email/index.blade.php ENDPATH**/ ?>