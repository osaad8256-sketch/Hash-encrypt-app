<?php $__env->startSection('title', 'الإعدادات - لوحة التحكم'); ?>
<?php $__env->startSection('page_title', '⚙️ إعدادات النظام'); ?>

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

<div class="soft-card max-w-3xl mx-auto fade-up">
    <form method="POST" action="<?php echo e(route('admin.settings.update')); ?>">
        <?php echo csrf_field(); ?>

        <!-- ===== إعدادات الموقع ===== -->
        <div class="mb-6">
            <h3 class="font-bold text-[#e8e8f0] text-lg mb-4">🌐 إعدادات الموقع</h3>
            
            <div class="mb-4">
                <label class="block text-[#8892a0] font-semibold mb-2">اسم الموقع</label>
                <input type="text" name="site_name" 
                       value="<?php echo e($settings['site_name'] ?? 'CyberHub'); ?>"
                       class="input-dark">
            </div>

            <div class="mb-4">
                <label class="block text-[#8892a0] font-semibold mb-2">وصف الموقع</label>
                <textarea name="site_description" rows="3"
                          class="input-dark"><?php echo e($settings['site_description'] ?? 'منصة الأمن السيبراني المتكاملة'); ?></textarea>
            </div>
        </div>

        <!-- ===== وضع الصيانة ===== -->
        <div class="mb-6 p-6 bg-yellow-500/10 rounded-xl border border-yellow-500/20">
            <h3 class="font-bold text-yellow-400 text-lg mb-4">🔧 وضع الصيانة</h3>
            
            <div class="mb-4">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="maintenance_mode" value="1"
                           <?php echo e((isset($settings['maintenance_mode']) && $settings['maintenance_mode'] == 'true') ? 'checked' : ''); ?>

                           class="w-5 h-5 text-yellow-400 rounded focus:ring-yellow-400">
                    <span class="font-bold text-[#e8e8f0]">
                        <?php echo e((isset($settings['maintenance_mode']) && $settings['maintenance_mode'] == 'true') ? '🔴 الموقع في وضع الصيانة' : '🟢 الموقع نشط'); ?>

                    </span>
                </label>
                <p class="text-sm text-[#8892a0] mt-1 mr-7">عند تفعيل وضع الصيانة، سيظهر للمستخدمين رسالة أن الموقع تحت الصيانة</p>
            </div>

            <div class="mb-4">
                <label class="block text-[#8892a0] font-semibold mb-2">رسالة الصيانة</label>
                <textarea name="maintenance_message" rows="3"
                          placeholder="أدخل رسالة تظهر للمستخدمين أثناء الصيانة..."
                          class="input-dark"><?php echo e($settings['maintenance_message'] ?? 'الموقع في وضع الصيانة، سيتم العودة قريباً'); ?></textarea>
            </div>
        </div>

        <button type="submit" class="w-full btn-primary text-center text-lg">
            <i class="fas fa-save ml-2"></i>
            حفظ الإعدادات
        </button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/admin/settings/index.blade.php ENDPATH**/ ?>