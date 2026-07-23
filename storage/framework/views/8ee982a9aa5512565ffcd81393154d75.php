<?php $__env->startSection('title', 'Website Scanner - فحص المواقع'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* ===== أنيميشين عام ===== */
    .fade-up {
        opacity: 0;
        transform: translateY(30px) scale(0.98);
        animation: fadeUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
    }
    .fade-up:nth-child(1) { animation-delay: 0.05s; }
    .fade-up:nth-child(2) { animation-delay: 0.1s; }
    .fade-up:nth-child(3) { animation-delay: 0.15s; }
    .fade-up:nth-child(4) { animation-delay: 0.2s; }
    .fade-up:nth-child(5) { animation-delay: 0.25s; }
    .fade-up:nth-child(6) { animation-delay: 0.3s; }
    .fade-up:nth-child(7) { animation-delay: 0.35s; }
    .fade-up:nth-child(8) { animation-delay: 0.4s; }
    .fade-up:nth-child(9) { animation-delay: 0.45s; }
    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* ===== Float ===== */
    .float-soft {
        animation: floatSoft 6s ease-in-out infinite;
    }
    @keyframes floatSoft {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-12px); }
    }

    /* ===== Pulse ===== */
    .glow-pulse {
        animation: glowPulse 3s ease-in-out infinite;
    }
    @keyframes glowPulse {
        0%, 100% { box-shadow: 0 0 20px rgba(0, 255, 136, 0.15); }
        50% { box-shadow: 0 0 50px rgba(0, 255, 136, 0.35); }
    }

    /* ===== Result Cards Hover ===== */
    .result-card {
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        cursor: default;
        position: relative;
        overflow: hidden;
    }
    .result-card:hover {
        transform: translateY(-4px) scale(1.02);
        border-color: rgba(0, 255, 136, 0.3);
        box-shadow: 0 8px 30px rgba(0, 255, 136, 0.08);
    }
    .result-card::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(0,255,136,0.03) 0%, transparent 60%);
        opacity: 0;
        transition: opacity 0.6s;
        pointer-events: none;
    }
    .result-card:hover::after {
        opacity: 1;
    }

    /* ===== Score Bar ===== */
    .score-bar {
        position: relative;
        overflow: hidden;
        border-radius: 9999px;
    }
    .score-bar .fill {
        position: relative;
        transition: width 1.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .score-bar .fill::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        animation: shimmer 2s infinite;
    }
    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    /* ===== Vulnerability Item ===== */
    .vuln-item {
        transition: all 0.3s ease;
        position: relative;
    }
    .vuln-item:hover {
        transform: translateX(-4px);
        border-color: rgba(0, 255, 136, 0.2);
    }

    /* ===== Loading Animation ===== */
    .scan-loading {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(0,255,136,0.1);
        border-radius: 50%;
        border-top-color: #00ff88;
        animation: spin 0.8s linear infinite;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* ===== Status Badge ===== */
    .status-badge {
        display: inline-block;
        padding: 4px 14px;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        animation: badgePulse 2s ease-in-out infinite;
    }
    @keyframes badgePulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.8; }
    }

    /* ===== Card Grid ===== */
    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
    }

    @media (max-width: 640px) {
        .card-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="max-w-4xl mx-auto">
    <div class="soft-card fade-up">
        <!-- ===== Header ===== -->
        <div class="text-center mb-8">
            <div class="text-7xl mb-4 float-soft" style="filter: drop-shadow(0 0 40px rgba(0,255,136,0.2));">🛡️</div>
            <h1 class="text-4xl font-bold text-[#e8e8f0] tracking-tight">
                <span class="bg-gradient-to-r from-[#00ff88] to-[#00cc66] bg-clip-text text-transparent">Website Scanner</span>
            </h1>
            <p class="text-[#8892a0] mt-2 text-lg">فحص أمان المواقع لاكتشاف الثغرات والمخاطر</p>
        </div>

        <!-- ===== Alerts ===== -->
        <?php if(session('success')): ?>
            <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-lg mb-4 animate-pulse">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg mb-4">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <!-- ===== Form ===== -->
        <form method="POST" action="<?php echo e(route('scanner.scan')); ?>" class="space-y-4 fade-up" id="scanForm">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-[#8892a0] font-semibold mb-2 text-sm">
                    🔗 أدخل الرابط للفحص:
                </label>
                <div class="relative">
                    <input type="url" name="url" required
                           value="<?php echo e($url ?? ''); ?>"
                           placeholder="https://example.com"
                           class="w-full px-4 py-3.5 bg-[#12121a] border-2 border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition-all duration-300 text-[#e8e8f0] placeholder-[#4a5568] pl-12">
                    <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-[#4a5568] text-lg">🌐</span>
                </div>
            </div>
            <button type="submit" class="w-full btn-primary text-center text-lg glow-pulse relative overflow-hidden group" id="scanBtn">
                <span class="relative z-10 flex items-center justify-center gap-2">
                    <i class="fas fa-search"></i>
                    فحص الموقع
                </span>
                <span class="absolute inset-0 bg-gradient-to-r from-[#00ff88]/0 via-[#00ff88]/20 to-[#00ff88]/0 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></span>
            </button>
        </form>

        <!-- ===== Loading Overlay ===== -->
        <div id="loadingOverlay" class="hidden fixed inset-0 bg-[#0a0a0f]/80 backdrop-blur-sm z-50 flex items-center justify-center">
            <div class="text-center">
                <div class="scan-loading w-16 h-16 border-4 border-[#00ff88]/20 border-t-[#00ff88]"></div>
                <p class="text-[#e8e8f0] mt-4 text-lg font-semibold">جاري فحص الموقع...</p>
                <p class="text-[#8892a0] text-sm mt-2">قد يستغرق الفحص بضع ثوانٍ</p>
            </div>
        </div>

        <!-- ===== Results ===== -->
        <?php if(isset($result)): ?>
        <div class="mt-8 p-6 bg-[#12121a] rounded-xl border border-[#1a1a2e] fade-up">
            <h3 class="text-xl font-bold mb-4 text-center text-[#e8e8f0] flex items-center justify-center gap-2">
                📊 نتيجة الفحص
                <span class="text-xs bg-[#1a1a2e] px-3 py-1 rounded-full text-[#8892a0]">
                    <?php echo e(date('H:i:s')); ?>

                </span>
            </h3>

            <?php if(isset($result['error'])): ?>
                <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg">
                    <i class="fas fa-exclamation-triangle ml-2"></i>
                    <?php echo e($result['error']); ?>

                </div>
            <?php else: ?>
                <!-- ===== Score ===== -->
                <div class="text-center mb-6">
                    <div class="text-6xl mb-2 animate-bounce" style="animation-duration: 2s;">
                        <?php if(isset($result['is_safe']) && $result['is_safe']): ?>
                            ✅
                        <?php elseif(isset($result['score']) && $result['score'] >= 50): ?>
                            ⚠️
                        <?php else: ?>
                            🚨
                        <?php endif; ?>
                    </div>
                    <div class="text-3xl font-bold" style="color: <?php echo e($result['color'] ?? '#6b7280'); ?>">
                        <?php echo e($result['status'] ?? 'غير معروف'); ?>

                    </div>
                    <div class="text-sm text-[#8892a0] mt-1">
                        النقاط: <span class="font-bold text-[#e8e8f0]"><?php echo e($result['score'] ?? 0); ?></span>/100
                    </div>
                </div>

                <!-- ===== Score Bar ===== -->
                <div class="score-bar w-full bg-[#1a1a2e] rounded-full h-3 mb-6 overflow-hidden">
                    <div class="fill h-3 rounded-full transition-all duration-1000"
                         style="width: <?php echo e($result['score'] ?? 0); ?>%; background: <?php echo e($result['color'] ?? '#6b7280'); ?>">
                    </div>
                </div>

                <!-- ===== Details Grid ===== -->
                <div class="card-grid mb-4">
                    <!-- SSL -->
                    <div class="result-card bg-[#0a0a0f] p-3.5 rounded-lg border border-[#1a1a2e]">
                        <div class="text-[#8892a0] text-xs uppercase tracking-wider">🔒 SSL</div>
                        <div class="font-bold text-[#e8e8f0] text-lg">
                            <?php if(isset($result['ssl']['has_ssl']) && $result['ssl']['has_ssl']): ?>
                                ✅
                            <?php else: ?>
                                ❌
                            <?php endif; ?>
                        </div>
                        <?php if(isset($result['ssl']['has_ssl']) && $result['ssl']['has_ssl']): ?>
                            <div class="text-xs text-[#8892a0] truncate">ينتهي: <?php echo e($result['ssl']['valid_to'] ?? 'غير معروف'); ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Headers -->
                    <div class="result-card bg-[#0a0a0f] p-3.5 rounded-lg border border-[#1a1a2e]">
                        <div class="text-[#8892a0] text-xs uppercase tracking-wider">🛡️ الهيدرز</div>
                        <div class="font-bold text-[#e8e8f0] text-lg">
                            <?php if(isset($result['headers']['note'])): ?>
                                ✅
                            <?php else: ?>
                                <?php echo e($result['headers']['score'] ?? 0); ?>%
                            <?php endif; ?>
                        </div>
                        <div class="text-xs text-[#8892a0] truncate">
                            <?php if(isset($result['headers']['note'])): ?>
                                <?php echo e($result['headers']['status'] ?? 'موثوق'); ?>

                            <?php else: ?>
                                <?php echo e($result['headers']['status'] ?? ''); ?>

                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Server -->
                    <div class="result-card bg-[#0a0a0f] p-3.5 rounded-lg border border-[#1a1a2e]">
                        <div class="text-[#8892a0] text-xs uppercase tracking-wider">🌐 السيرفر</div>
                        <div class="font-bold text-[#e8e8f0] text-lg truncate"><?php echo e($result['server']['server'] ?? 'غير معروف'); ?></div>
                    </div>

                    <!-- Malware -->
                    <div class="result-card bg-[#0a0a0f] p-3.5 rounded-lg border border-[#1a1a2e]">
                        <div class="text-[#8892a0] text-xs uppercase tracking-wider">⚠️ البرامج</div>
                        <div class="font-bold text-[#e8e8f0] text-lg">
                            <?php if(isset($result['malware']['is_safe']) && $result['malware']['is_safe']): ?>
                                ✅ آمن
                            <?php else: ?>
                                🚨 خطر
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Performance -->
                    <div class="result-card bg-[#0a0a0f] p-3.5 rounded-lg border border-[#1a1a2e]">
                        <div class="text-[#8892a0] text-xs uppercase tracking-wider">📈 الأداء</div>
                        <div class="font-bold text-[#e8e8f0] text-lg"><?php echo e($result['performance']['load_time'] ?? 'غير معروف'); ?></div>
                        <div class="text-xs text-[#8892a0]"><?php echo e($result['performance']['rating'] ?? ''); ?></div>
                    </div>

                    <!-- VirusTotal -->
                    <div class="result-card bg-[#0a0a0f] p-3.5 rounded-lg border border-[#1a1a2e]">
                        <div class="text-[#8892a0] text-xs uppercase tracking-wider">🛡️ VirusTotal</div>
                        <div class="font-bold text-[#e8e8f0] text-lg">
                            <?php if(isset($result['virustotal']['is_safe']) && $result['virustotal']['is_safe']): ?>
                                ✅
                            <?php else: ?>
                                ⚠️
                            <?php endif; ?>
                        </div>
                        <?php if(isset($result['virustotal']['scanned']) && $result['virustotal']['scanned']): ?>
                            <div class="text-xs text-[#8892a0]">تم الفحص</div>
                        <?php endif; ?>
                    </div>

                    <!-- DNS -->
                    <div class="result-card bg-[#0a0a0f] p-3.5 rounded-lg border border-[#1a1a2e]">
                        <div class="text-[#8892a0] text-xs uppercase tracking-wider">🌐 DNS</div>
                        <div class="font-bold text-[#e8e8f0] text-lg">
                            <?php if(isset($result['dns']['has_dns']) && $result['dns']['has_dns']): ?>
                                ✅
                            <?php else: ?>
                                ❌
                            <?php endif; ?>
                        </div>
                        <?php if(isset($result['dns']['ip'])): ?>
                            <div class="text-xs text-[#8892a0] truncate"><?php echo e($result['dns']['ip']); ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- WHOIS -->
                    <div class="result-card bg-[#0a0a0f] p-3.5 rounded-lg border border-[#1a1a2e]">
                        <div class="text-[#8892a0] text-xs uppercase tracking-wider">📋 WHOIS</div>
                        <div class="font-bold text-[#e8e8f0] text-lg">
                            <?php if(isset($result['whois']['is_hidden']) && $result['whois']['is_hidden']): ?>
                                🔒
                            <?php elseif(isset($result['whois']['has_whois']) && $result['whois']['has_whois']): ?>
                                ✅
                            <?php else: ?>
                                ❌
                            <?php endif; ?>
                        </div>
                        <div class="text-xs text-[#8892a0] truncate">
                            <?php if(isset($result['whois']['is_hidden']) && $result['whois']['is_hidden']): ?>
                                مخفي عمداً
                            <?php elseif(isset($result['whois']['has_whois']) && $result['whois']['has_whois']): ?>
                                متاح
                            <?php else: ?>
                                غير متاح
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- HTTPS Redirection -->
                    <div class="result-card bg-[#0a0a0f] p-3.5 rounded-lg border border-[#1a1a2e]">
                        <div class="text-[#8892a0] text-xs uppercase tracking-wider">🔄 HTTPS</div>
                        <div class="font-bold text-[#e8e8f0] text-lg">
                            <?php if(isset($result['https_redirect']['redirects_to_https']) && $result['https_redirect']['redirects_to_https']): ?>
                                ✅
                            <?php else: ?>
                                ❌
                            <?php endif; ?>
                        </div>
                        <?php if(isset($result['https_redirect']['redirect_count'])): ?>
                            <div class="text-xs text-[#8892a0]"><?php echo e($result['https_redirect']['redirect_count']); ?> توجيه</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ===== Vulnerabilities ===== -->
                <?php if(isset($result['vulnerabilities']['vulnerabilities']) && count($result['vulnerabilities']['vulnerabilities']) > 0): ?>
                <div class="mt-4 p-4 bg-red-500/5 rounded-xl border border-red-500/20">
                    <h4 class="font-bold text-red-400 mb-3 flex items-center gap-2">
                        <span class="text-xl">🔍</span>
                        الثغرات المكتشفة
                        <span class="text-xs bg-red-500/20 px-2 py-0.5 rounded-full text-red-400">
                            <?php echo e(count($result['vulnerabilities']['vulnerabilities'])); ?>

                        </span>
                    </h4>
                    <div class="space-y-2">
                        <?php $__currentLoopData = $result['vulnerabilities']['vulnerabilities']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vuln): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="vuln-item flex items-start gap-3 p-3 bg-[#0a0a0f] rounded-lg border border-[#1a1a2e] hover:border-[#00ff88]/20 transition-all">
                            <div class="text-2xl flex-shrink-0"><?php echo e($vuln['icon'] ?? '🔍'); ?></div>
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-[#e8e8f0] text-sm"><?php echo e($vuln['type']); ?></div>
                                <div class="text-xs text-[#8892a0]"><?php echo e($vuln['description'] ?? ''); ?></div>
                                <?php if(isset($vuln['solution'])): ?>
                                    <div class="text-xs text-green-400 mt-1">💡 <?php echo e($vuln['solution']); ?></div>
                                <?php endif; ?>
                                <div class="flex gap-2 mt-1">
                                    <span class="text-[10px] px-2 py-0.5 rounded-full
                                        <?php echo e($vuln['risk'] == 'حرجة' ? 'bg-red-500/20 text-red-400' :
                                           ($vuln['risk'] == 'متوسطة' ? 'bg-yellow-500/20 text-yellow-400' :
                                           ($vuln['risk'] == 'آمن' ? 'bg-green-500/20 text-green-400' :
                                           'bg-blue-500/20 text-blue-400'))); ?>">
                                        <?php echo e($vuln['risk']); ?>

                                    </span>
                                    <span class="text-[10px] px-2 py-0.5 bg-[#1a1a2e] text-[#8892a0] rounded-full">
                                        <?php echo e($vuln['status']); ?>

                                    </span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- ===== Warnings ===== -->
                <?php if(isset($result['warnings']) && count($result['warnings']) > 0): ?>
                <div class="mt-4 p-4 bg-yellow-500/5 rounded-xl border border-yellow-500/20">
                    <h4 class="font-bold text-yellow-400 mb-2 flex items-center gap-2">
                        <span class="text-xl">⚠️</span>
                        الملاحظات
                    </h4>
                    <ul class="space-y-1">
                        <?php $__currentLoopData = $result['warnings']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warning): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="text-sm text-yellow-300/80 flex items-start gap-2">
                                <span class="text-yellow-400">•</span>
                                <?php echo e($warning); ?>

                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- ===== Tips ===== -->
        <div class="mt-8 p-6 bg-gradient-to-br from-[#12121a] to-[#1a1a2e] rounded-xl border border-[#1a1a2e] fade-up">
            <h3 class="font-bold text-[#00ff88] text-lg mb-3 flex items-center gap-2">
                <span class="text-2xl">💡</span>
                نصائح لحماية موقعك:
            </h3>
            <ul class="grid grid-cols-1 md:grid-cols-2 gap-2 text-[#8892a0] text-sm">
                <li class="flex items-center gap-2 p-2 rounded-lg hover:bg-[#1a1a2e] transition">
                    <span class="text-green-400">✅</span>
                    <strong class="text-[#e8e8f0]">استخدم HTTPS</strong> - شهادة SSL ضرورية
                </li>
                <li class="flex items-center gap-2 p-2 rounded-lg hover:bg-[#1a1a2e] transition">
                    <span class="text-green-400">✅</span>
                    <strong class="text-[#e8e8f0]">حدّث السيرفر بانتظام</strong> - آخر التحديثات الأمنية
                </li>
                <li class="flex items-center gap-2 p-2 rounded-lg hover:bg-[#1a1a2e] transition">
                    <span class="text-green-400">✅</span>
                    <strong class="text-[#e8e8f0]">استخدم هيدرز أمان</strong> - X-Frame-Options, CSP, HSTS
                </li>
                <li class="flex items-center gap-2 p-2 rounded-lg hover:bg-[#1a1a2e] transition">
                    <span class="text-green-400">✅</span>
                    <strong class="text-[#e8e8f0]">راقب الروابط الضارة</strong> - استخدم Google Safe Browsing
                </li>
                <li class="flex items-center gap-2 p-2 rounded-lg hover:bg-[#1a1a2e] transition">
                    <span class="text-green-400">✅</span>
                    <strong class="text-[#e8e8f0]">اعمل نسخ احتياطي</strong> - للاستعادة في حالات الطوارئ
                </li>
                <li class="flex items-center gap-2 p-2 rounded-lg hover:bg-[#1a1a2e] transition">
                    <span class="text-green-400">✅</span>
                    <strong class="text-[#e8e8f0]">فعّل إعادة التوجيه لـ HTTPS</strong> - تلقائياً من HTTP
                </li>
                <li class="flex items-center gap-2 p-2 rounded-lg hover:bg-[#1a1a2e] transition">
                    <span class="text-green-400">✅</span>
                    <strong class="text-[#e8e8f0]">سجّل DNS بشكل صحيح</strong> - تأكد من وجود سجلات A و CNAME
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
    // ===== Loading Animation on Form Submit =====
    document.getElementById('scanForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('scanBtn');
        const overlay = document.getElementById('loadingOverlay');

        btn.innerHTML = '<span class="flex items-center justify-center gap-2"><span class="scan-loading w-5 h-5 border-2"></span> جاري الفحص...</span>';
        btn.disabled = true;
        overlay.classList.remove('hidden');

        setTimeout(() => {
            overlay.classList.add('hidden');
            btn.innerHTML = '<span class="relative z-10 flex items-center justify-center gap-2"><i class="fas fa-search"></i> فحص الموقع</span>';
            btn.disabled = false;
        }, 30000);
    });

    // ===== Auto-hide loading on page load (if result exists) =====
    <?php if(isset($result)): ?>
        document.getElementById('loadingOverlay')?.classList.add('hidden');
    <?php endif; ?>
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/scanner/index.blade.php ENDPATH**/ ?>