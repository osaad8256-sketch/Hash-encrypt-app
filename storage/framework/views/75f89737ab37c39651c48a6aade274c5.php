<?php $__env->startSection('title', 'SecureShare - مشاركة آمنة'); ?>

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
    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }

    /* ===== Countdown Timer ===== */
    .countdown-timer {
        font-family: 'Courier New', monospace;
        font-weight: 700;
        padding: 2px 10px;
        border-radius: 6px;
        background: rgba(0,0,0,0.2);
        font-size: 0.9rem;
        display: inline-block;
        min-width: 80px;
        text-align: center;
    }
    .countdown-timer.urgent {
        color: #ef4444;
        animation: pulse 1s infinite;
        background: rgba(239, 68, 68, 0.15);
    }
    .countdown-timer.expired {
        color: #ef4444;
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.2);
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }
</style>

<div class="max-w-6xl mx-auto">
    <!-- ===== Header ===== -->
    <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-[#e8e8f0]">📤 SecureShare</h1>
            <p class="text-[#8892a0]">مشاركة الملفات بأمان مع صلاحية محددة</p>
        </div>
        <a href="<?php echo e(route('secureshare.create')); ?>"
           class="btn-primary inline-flex items-center">
            <i class="fas fa-upload ml-2"></i>
            رفع ملف جديد
        </a>
    </div>

    <!-- ===== الإحصائيات الأساسية ===== -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg p-4 border-r-4 border-[#00ff88]">
            <div class="text-2xl font-bold text-[#00ff88]"><?php echo e($stats['total']); ?></div>
            <div class="text-[#8892a0] text-sm">إجمالي الملفات</div>
        </div>
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg p-4 border-r-4 border-green-500">
            <div class="text-2xl font-bold text-green-500"><?php echo e($stats['active']); ?></div>
            <div class="text-[#8892a0] text-sm">🟢 نشطة</div>
        </div>
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg p-4 border-r-4 border-red-500">
            <div class="text-2xl font-bold text-red-500"><?php echo e($stats['expired']); ?></div>
            <div class="text-[#8892a0] text-sm">🔴 منتهية</div>
        </div>
    </div>

    <!-- ===== إحصائيات المستخدم ===== -->
    <?php if(isset($userStats)): ?>
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 text-center">
            <div class="text-2xl font-bold text-[#00ff88]"><?php echo e($userStats['total_files']); ?></div>
            <div class="text-[#8892a0] text-sm">📤 إجمالي الملفات</div>
        </div>
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 text-center">
            <div class="text-2xl font-bold text-green-500"><?php echo e($userStats['active_files']); ?></div>
            <div class="text-[#8892a0] text-sm">🟢 نشطة</div>
        </div>
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 text-center">
            <div class="text-2xl font-bold text-red-500"><?php echo e($userStats['expired_files']); ?></div>
            <div class="text-[#8892a0] text-sm">🔴 منتهية</div>
        </div>
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 text-center">
            <div class="text-2xl font-bold text-[#00ff88]"><?php echo e($userStats['total_downloads']); ?></div>
            <div class="text-[#8892a0] text-sm">📥 تحميلات</div>
        </div>
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 text-center">
            <div class="text-2xl font-bold text-[#00ccff]"><?php echo e($userStats['total_views'] ?? 0); ?></div>
            <div class="text-[#8892a0] text-sm">👁️ مشاهدات</div>
        </div>
    </div>
    <?php endif; ?>

    <!-- ===== قائمة الملفات ===== -->
    <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg overflow-hidden">
        <?php if($files->count() > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-[#0a0a0f] border-b border-[#1a1a2e]">
                        <tr>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">اسم الملف</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">الحجم</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">التحميلات</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">المشاهدات</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">الصلاحية</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">الحالة</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1a1a2e]">
                        <?php $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $isExpired = $file->status != 'active' || ($file->expiry_date && $file->expiry_date < now());
                            $isUrgent = !$isExpired && $file->expiry_date && $file->expiry_date->diffInDays(now()) < 1;
                        ?>
                        <tr class="hover:bg-[#1a1a2e] transition <?php echo e($isExpired ? 'opacity-60' : ''); ?>">
                            <td class="px-6 py-4">
                                <div class="font-medium text-[#e8e8f0]"><?php echo e($file->file_name); ?></div>
                                <div class="text-xs text-[#4a5568]">Token: <?php echo e(substr($file->share_token, 0, 8)); ?>...</div>
                            </td>
                            <td class="px-6 py-4 text-[#8892a0]"><?php echo e($file->file_size); ?></td>
                            <td class="px-6 py-4 text-[#8892a0]">
                                <?php echo e($file->downloads_count); ?> / <?php echo e($file->download_limit ?? '∞'); ?>

                            </td>
                            <td class="px-6 py-4 text-[#8892a0]">
                                <?php echo e($file->views_count ?? 0); ?>

                            </td>
                            <td class="px-6 py-4 text-[#8892a0]">
                                <?php if($file->expiry_date): ?>
                                    <?php if($isExpired): ?>
                                        <span class="countdown-timer expired">
                                            <i class="fas fa-clock ml-1"></i> انتهى
                                        </span>
                                    <?php else: ?>
                                        <span class="countdown-timer <?php echo e($isUrgent ? 'urgent' : ''); ?>"
                                              data-expiry="<?php echo e($file->expiry_date); ?>">
                                            <?php echo e($file->expiry_date->diffForHumans()); ?>

                                        </span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-[#8892a0]">غير محدود</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php if($isExpired): ?>
                                    <span class="px-3 py-1 bg-red-500/20 text-red-400 rounded-full text-xs font-semibold">🔴 منتهي</span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-green-500/20 text-green-400 rounded-full text-xs font-semibold">🟢 نشط</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <?php if(!$isExpired): ?>
                                        <a href="<?php echo e(route('secureshare.download', $file->share_token)); ?>"
                                           class="text-[#00ff88] hover:text-[#00cc66] transition" title="تحميل">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <a href="<?php echo e(route('secureshare.preview', $file->share_token)); ?>"
                                           class="text-[#00ff88] hover:text-[#00cc66] transition" title="معاينة">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button onclick="copyLink('<?php echo e(route('secureshare.download', $file->share_token)); ?>')"
                                                class="text-[#00ff88] hover:text-[#00cc66] transition" title="نسخ الرابط">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    <?php else: ?>
                                        <span class="text-[#4a5568] text-xs">غير متاح</span>
                                    <?php endif; ?>
                                    <form action="<?php echo e(route('secureshare.destroy', $file->id)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="text-red-500 hover:text-red-400 transition"
                                                onclick="return confirm('هل أنت متأكد من حذف الملف؟')" title="حذف">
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
                <div class="text-6xl mb-4">📤</div>
                <h3 class="text-xl font-semibold text-[#e8e8f0]">لا توجد ملفات مشتركة</h3>
                <p class="text-[#8892a0] mt-2">ارفع أول ملف الآن</p>
                <a href="<?php echo e(route('secureshare.create')); ?>"
                   class="inline-block mt-4 btn-primary">
                    <i class="fas fa-upload ml-2"></i>
                    رفع ملف
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function copyLink(url) {
    navigator.clipboard.writeText(url).then(() => {
        const btns = document.querySelectorAll('[onclick^="copyLink"]');
        btns.forEach(btn => {
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check ml-1"></i>';
            setTimeout(() => {
                btn.innerHTML = originalText;
            }, 1500);
        });
    }).catch(() => {});
}

// ===== Countdown Timer =====
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.countdown-timer[data-expiry]').forEach(function(el) {
        const expiry = el.dataset.expiry;
        if (!expiry) return;

        const expiryDate = new Date(expiry);
        const timer = setInterval(function() {
            const now = new Date();
            const diff = expiryDate - now;

            if (diff <= 0) {
                clearInterval(timer);
                el.textContent = '⏰ انتهى';
                el.classList.add('expired');
                el.classList.remove('urgent');
                // تحديث الصف
                const row = el.closest('tr');
                if (row) {
                    row.classList.add('opacity-60');
                    const statusBadge = row.querySelector('.px-3.py-1');
                    if (statusBadge) {
                        statusBadge.className = 'px-3 py-1 bg-red-500/20 text-red-400 rounded-full text-xs font-semibold';
                        statusBadge.textContent = '🔴 منتهي';
                    }
                    // إخفاء أزرار الإجراءات
                    const actions = row.querySelectorAll('.text-\\[\\#00ff88\\]');
                    actions.forEach(action => {
                        action.style.display = 'none';
                    });
                }
                return;
            }

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            let text = '';
            if (days > 0) text += days + 'ي ';
            if (hours > 0 || days > 0) text += hours + 'س ';
            text += minutes + 'د ' + seconds + 'ث';

            el.textContent = text;

            // لو باقي أقل من يوم، يظهر باللون الأحمر
            if (days < 1) {
                el.classList.add('urgent');
            } else {
                el.classList.remove('urgent');
            }
        }, 1000);
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/secureshare/index.blade.php ENDPATH**/ ?>