<?php $__env->startSection('title', 'VaultPass - مدير كلمات المرور'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto">
    <!-- ===== Header ===== -->
    <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-[#e8e8f0]">🔐 VaultPass</h1>
            <p class="text-[#8892a0]">مدير كلمات المرور الآمن</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="<?php echo e(route('vaultpass.export')); ?>" 
               class="bg-[#12121a] border border-[#1a1a2e] text-[#00ff88] px-4 py-2 rounded-lg hover:bg-[#1a1a2e] transition inline-flex items-center">
                <i class="fas fa-file-export ml-2"></i> تصدير CSV
            </a>
            <a href="<?php echo e(route('vaultpass.create')); ?>" 
               class="btn-primary inline-flex items-center">
                <i class="fas fa-plus ml-2"></i> إضافة جديدة
            </a>
        </div>
    </div>

    <!-- ===== الإحصائيات ===== -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg p-4 border-r-4 border-[#00ff88]">
            <div class="text-2xl font-bold text-[#00ff88]"><?php echo e($stats['total']); ?></div>
            <div class="text-[#8892a0] text-sm">إجمالي كلمات المرور</div>
        </div>
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg p-4 border-r-4 border-red-500">
            <div class="text-2xl font-bold text-red-500"><?php echo e($stats['weak']); ?></div>
            <div class="text-[#8892a0] text-sm">ضعيفة (بحاجة تحديث)</div>
        </div>
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg p-4 border-r-4 border-green-500">
            <div class="text-2xl font-bold text-green-500"><?php echo e($stats['strong']); ?></div>
            <div class="text-[#8892a0] text-sm">قوية جداً</div>
        </div>
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg p-4 border-r-4 border-purple-500">
            <div class="text-2xl font-bold text-purple-500"><?php echo e(count($stats['categories'])); ?></div>
            <div class="text-[#8892a0] text-sm">تصنيف مختلف</div>
        </div>
    </div>

    <!-- ===== فلتر التصنيفات ===== -->
    <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg p-4 mb-6">
        <h3 class="font-semibold text-[#e8e8f0] mb-2">📂 التصنيفات:</h3>
        <div class="flex flex-wrap gap-2">
            <a href="<?php echo e(route('vaultpass.index')); ?>" 
               class="px-4 py-2 bg-[#1a1a2e] text-[#8892a0] rounded-lg text-sm hover:bg-[#2a2a44] transition">
                الكل
            </a>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('vaultpass.index')); ?>?category=<?php echo e($category); ?>" 
                   class="px-4 py-2 bg-[#1a1a2e] text-[#8892a0] rounded-lg text-sm hover:bg-[#2a2a44] transition">
                    <?php echo e($category); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <!-- ===== قائمة كلمات المرور ===== -->
    <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg overflow-hidden">
        <?php if($passwords->count() > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-[#0a0a0f] border-b border-[#1a1a2e]">
                        <tr>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">الموقع</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">اسم المستخدم</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">القوة</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">التصنيف</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1a1a2e]">
                        <?php $__currentLoopData = $passwords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-[#1a1a2e] transition">
                            <td class="px-6 py-4">
                                <div class="font-medium text-[#e8e8f0]"><?php echo e($item->website_name); ?></div>
                                <?php if($item->website_url): ?>
                                    <a href="<?php echo e($item->website_url); ?>" target="_blank" 
                                       class="text-sm text-[#00ff88] hover:underline">
                                        <?php echo e(Str::limit($item->website_url, 30)); ?>

                                    </a>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-[#8892a0]"><?php echo e($item->username); ?></td>
                            <td class="px-6 py-4">
                                <?php
                                    $score = $item->strength_score;
                                    $color = $score >= 80 ? 'green' : ($score >= 60 ? 'blue' : ($score >= 40 ? 'orange' : 'red'));
                                    $label = $score >= 80 ? 'قوية' : ($score >= 60 ? 'جيدة' : ($score >= 40 ? 'متوسطة' : 'ضعيفة'));
                                ?>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold text-white"
                                      style="background-color: <?php echo e($color === 'green' ? '#22c55e' : ($color === 'blue' ? '#3b82f6' : ($color === 'orange' ? '#f59e0b' : '#ef4444'))); ?>">
                                    <?php echo e($label); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-[#1a1a2e] rounded-full text-xs text-[#8892a0]">
                                    <?php echo e($item->category); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="<?php echo e(route('vaultpass.show', $item->id)); ?>" 
                                       class="text-[#00ff88] hover:text-[#00cc66] transition" title="عرض">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="<?php echo e(route('vaultpass.destroy', $item->id)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="text-red-500 hover:text-red-400 transition"
                                                onclick="return confirm('هل أنت متأكد من حذف كلمة المرور؟')" title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-12">
                <div class="text-6xl mb-4">🔐</div>
                <h3 class="text-xl font-semibold text-[#e8e8f0]">لا توجد كلمات مرور</h3>
                <p class="text-[#8892a0] mt-2">أضف أول كلمة مرور الآن</p>
                <a href="<?php echo e(route('vaultpass.create')); ?>" 
                   class="inline-block mt-4 btn-primary">
                    <i class="fas fa-plus ml-2"></i>
                    إضافة كلمة مرور
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/vaultpass/index.blade.php ENDPATH**/ ?>