<?php $__env->startSection('title', 'Dashboard - CyberHub'); ?>
<?php $__env->startSection('page_title', '📊 Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* ============================================= */
    /* BASE ANIMATIONS */
    /* ============================================= */
    .fade-up {
        opacity: 0;
        transform: translateY(40px);
        animation: fadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    .fade-up:nth-child(1) { animation-delay: 0.05s; }
    .fade-up:nth-child(2) { animation-delay: 0.1s; }
    .fade-up:nth-child(3) { animation-delay: 0.15s; }
    .fade-up:nth-child(4) { animation-delay: 0.2s; }
    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }

    /* ============================================= */
    /* STATS CARDS - GLASSMORPHISM */
    /* ============================================= */
    .stats-card {
        background: rgba(18, 18, 26, 0.5);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.04);
        border-radius: 20px;
        padding: 22px 18px;
        text-align: center;
        transition: all 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        position: relative;
        overflow: hidden;
        cursor: default;
    }
    .stats-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at 30% 30%, rgba(0, 255, 136, 0.03), transparent 60%);
        opacity: 0;
        transition: opacity 0.6s;
    }
    .stats-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, #00ff88, transparent);
        opacity: 0;
        transition: opacity 0.4s;
    }
    .stats-card:hover::before { opacity: 1; }
    .stats-card:hover::after { opacity: 1; }
    .stats-card:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: rgba(0, 255, 136, 0.15);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
    }
    .stats-card .num {
        font-size: 2.2rem;
        font-weight: 800;
        background: linear-gradient(135deg, #00ff88, #00cc66);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        transition: all 0.4s;
        font-family: 'Inter', sans-serif;
        letter-spacing: -1px;
    }
    .stats-card:hover .num { transform: scale(1.1); }
    .stats-card .label {
        color: #8892a0;
        font-size: 0.8rem;
        margin-top: 4px;
        font-weight: 500;
        letter-spacing: 0.3px;
    }
    .stats-card .icon-bg {
        position: absolute;
        right: -5px;
        bottom: -5px;
        font-size: 4.5rem;
        opacity: 0.04;
        pointer-events: none;
        transition: all 0.6s;
    }
    .stats-card:hover .icon-bg {
        opacity: 0.08;
        transform: scale(1.1) rotate(-5deg);
    }
    .stats-card .num-purple {
        background: linear-gradient(135deg, #a78bfa, #7c3aed);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .stats-card .num-blue {
        background: linear-gradient(135deg, #60a5fa, #3b82f6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .stats-card .num-orange {
        background: linear-gradient(135deg, #fb923c, #f97316);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .stats-card .num-red {
        background: linear-gradient(135deg, #f87171, #ef4444);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .stats-card .num-green {
        background: linear-gradient(135deg, #34d399, #10b981);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .stats-card .num-yellow {
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* ============================================= */
    /* SOFT CARD */
    /* ============================================= */
    .soft-card {
        background: rgba(18, 18, 26, 0.6);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.04);
        border-radius: 24px;
        padding: 24px;
        transition: all 0.5s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .soft-card:hover {
        border-color: rgba(0, 255, 136, 0.1);
        box-shadow: 0 8px 50px rgba(0, 0, 0, 0.2);
        transform: translateY(-2px);
    }

    /* ============================================= */
    /* QUICK ACTIONS */
    /* ============================================= */
    .quick-action {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 18px;
        background: rgba(18, 18, 26, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.04);
        border-radius: 16px;
        transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        text-decoration: none;
        color: #e8e8f0;
        cursor: pointer;
    }
    .quick-action:hover {
        border-color: rgba(0, 255, 136, 0.2);
        transform: translateY(-4px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
    }
    .quick-action .icon-wrap {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
        transition: all 0.4s;
    }
    .quick-action:hover .icon-wrap { transform: scale(1.1) rotate(-5deg); }
    .quick-action .icon-wrap.green { background: rgba(0, 255, 136, 0.12); color: #00ff88; }
    .quick-action .icon-wrap.blue { background: rgba(96, 165, 250, 0.12); color: #60a5fa; }
    .quick-action .icon-wrap.purple { background: rgba(167, 139, 250, 0.12); color: #a78bfa; }
    .quick-action .icon-wrap.yellow { background: rgba(251, 191, 36, 0.12); color: #fbbf24; }
    .quick-action .icon-wrap.red { background: rgba(248, 113, 113, 0.12); color: #f87171; }
    .quick-action .text .title { font-weight: 600; font-size: 0.9rem; }
    .quick-action .text .sub { font-size: 0.7rem; color: #8892a0; }

    /* ============================================= */
    /* CHART */
    /* ============================================= */
    .chart-wrapper {
        position: relative;
        height: 340px;
        width: 100%;
        padding: 10px 0;
    }
    .chart-wrapper canvas {
        width: 100% !important;
        height: 100% !important;
    }

    .chart-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 20px;
    }
    .chart-stat-item {
        background: rgba(10, 10, 15, 0.4);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.03);
        border-radius: 14px;
        padding: 14px 16px;
        text-align: center;
        transition: all 0.4s;
        position: relative;
        overflow: hidden;
    }
    .chart-stat-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--color, #00ff88), transparent);
        opacity: 0;
        transition: opacity 0.4s;
    }
    .chart-stat-item:hover::before { opacity: 1; }
    .chart-stat-item:hover {
        transform: translateY(-3px);
        border-color: rgba(255,255,255,0.06);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }
    .chart-stat-item .value {
        font-size: 1.4rem;
        font-weight: 800;
        color: #e8e8f0;
        font-family: 'Inter', sans-serif;
        letter-spacing: -0.5px;
    }
    .chart-stat-item .value.green { color: #34d399; }
    .chart-stat-item .value.blue { color: #60a5fa; }
    .chart-stat-item .value.purple { color: #a78bfa; }
    .chart-stat-item .label {
        font-size: 0.6rem;
        color: #8892a0;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
        margin-top: 2px;
    }

    /* ============================================= */
    /* LIVE BADGE */
    /* ============================================= */
    .live-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(239, 68, 68, 0.12);
        color: #f87171;
        padding: 5px 16px 5px 12px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
        border: 1px solid rgba(239, 68, 68, 0.12);
        backdrop-filter: blur(10px);
    }
    .live-badge .dot {
        width: 8px;
        height: 8px;
        background: #ef4444;
        border-radius: 50%;
        animation: pulse-dot 1.2s ease-in-out infinite;
        box-shadow: 0 0 12px rgba(239, 68, 68, 0.3);
    }
    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(0.6); }
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .chart-header .title-group h3 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #e8e8f0;
        letter-spacing: -0.5px;
    }
    .chart-header .title-group p {
        font-size: 0.75rem;
        color: #8892a0;
        margin-top: 2px;
    }
    .chart-header .right-group {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    /* ============================================= */
    /* SECTION TITLES */
    /* ============================================= */
    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #e8e8f0;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        letter-spacing: -0.3px;
    }
    .section-title .badge-count {
        background: rgba(0,255,136,0.08);
        color: #00ff88;
        font-size: 0.6rem;
        padding: 2px 10px;
        border-radius: 20px;
        font-weight: 600;
    }

    /* ============================================= */
    /* RECENT ITEMS */
    /* ============================================= */
    .recent-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid rgba(255,255,255,0.03);
        transition: all 0.3s;
    }
    .recent-item:hover {
        padding-left: 8px;
        border-color: rgba(0,255,136,0.06);
    }
    .recent-item:last-child { border-bottom: none; }
    .recent-item .main .title {
        font-weight: 500;
        color: #e8e8f0;
        font-size: 0.9rem;
    }
    .recent-item .main .sub {
        font-size: 0.75rem;
        color: #8892a0;
    }
    .recent-item .meta { text-align: right; flex-shrink: 0; }
    .recent-item .meta .count { font-size: 0.8rem; color: #8892a0; }
    .recent-item .meta .time { font-size: 0.65rem; color: #4a5568; }

    /* ============================================= */
    /* SYSTEM HEALTH */
    /* ============================================= */
    .health-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        background: rgba(10, 10, 15, 0.3);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.03);
        transition: all 0.3s;
    }
    .health-item:hover {
        border-color: rgba(0,255,136,0.08);
        background: rgba(10, 10, 15, 0.5);
    }
    .health-item .left { display: flex; align-items: center; gap: 12px; }
    .health-item .left .icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }
    .health-item .left .icon.green { background: rgba(52, 211, 153, 0.12); color: #34d399; }
    .health-item .left .icon.blue { background: rgba(96, 165, 250, 0.12); color: #60a5fa; }
    .health-item .left .icon.yellow { background: rgba(251, 191, 36, 0.12); color: #fbbf24; }
    .health-item .left .icon.red { background: rgba(248, 113, 113, 0.12); color: #f87171; }
    .health-item .left .info .name { font-weight: 500; color: #e8e8f0; font-size: 0.85rem; }
    .health-item .left .info .detail { font-size: 0.7rem; color: #8892a0; }
    .health-item .status {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .health-item .status .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }
    .health-item .status .dot.green { background: #34d399; box-shadow: 0 0 12px rgba(52, 211, 153, 0.3); }
    .health-item .status .dot.yellow { background: #fbbf24; box-shadow: 0 0 12px rgba(251, 191, 36, 0.3); }
    .health-item .status .dot.red { background: #f87171; box-shadow: 0 0 12px rgba(248, 113, 113, 0.3); }
    .health-item .status .text-green { color: #34d399; }
    .health-item .status .text-yellow { color: #fbbf24; }
    .health-item .status .text-red { color: #f87171; }

    /* ============================================= */
    /* TOP USERS */
    /* ============================================= */
    .top-user {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 12px;
        border-radius: 10px;
        transition: all 0.3s;
    }
    .top-user:hover { background: rgba(255,255,255,0.02); }
    .top-user .rank {
        font-size: 0.8rem;
        font-weight: 700;
        color: #4a5568;
        width: 24px;
        text-align: center;
    }
    .top-user .rank.gold { color: #fbbf24; }
    .top-user .rank.silver { color: #9ca3af; }
    .top-user .rank.bronze { color: #d97706; }
    .top-user .avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00ff88, #00cc66);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 700;
        color: #0a0a0f;
        flex-shrink: 0;
    }
    .top-user .info { flex: 1; }
    .top-user .info .name { font-weight: 500; color: #e8e8f0; font-size: 0.85rem; }
    .top-user .info .email { font-size: 0.65rem; color: #8892a0; }
    .top-user .count { font-size: 0.8rem; font-weight: 600; color: #00ff88; }

    /* ============================================= */
    /* RESPONSIVE */
    /* ============================================= */
    @media (max-width: 768px) {
        .chart-wrapper { height: 260px; }
        .chart-stats-grid { grid-template-columns: repeat(3, 1fr); gap: 8px; }
        .chart-stat-item { padding: 10px 12px; }
        .chart-stat-item .value { font-size: 1.1rem; }
        .stats-card .num { font-size: 1.6rem; }
        .stats-card { padding: 16px 12px; }
        .quick-action { padding: 12px 14px; }
        .quick-action .text .title { font-size: 0.8rem; }
    }
    @media (max-width: 480px) {
        .chart-wrapper { height: 200px; }
        .chart-stats-grid { grid-template-columns: repeat(3, 1fr); gap: 6px; }
        .chart-stat-item { padding: 8px 6px; border-radius: 10px; }
        .chart-stat-item .value { font-size: 0.9rem; }
        .stats-card .num { font-size: 1.2rem; }
        .stats-card { padding: 12px 8px; border-radius: 14px; }
        .quick-action { padding: 10px 12px; gap: 10px; }
        .quick-action .text .title { font-size: 0.7rem; }
        .quick-action .text .sub { display: none; }
        .health-item { flex-direction: column; align-items: flex-start; gap: 8px; }
    }
</style>

<!-- ============================================= -->
<!-- QUICK ACTIONS -->
<!-- ============================================= -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6 fade-up">
    <a href="<?php echo e(route('admin.users.create')); ?>" class="quick-action">
        <div class="icon-wrap green"><i class="fas fa-user-plus"></i></div>
        <div class="text">
            <div class="title">Add User</div>
            <div class="sub">Create new account</div>
        </div>
    </a>
    <a href="<?php echo e(route('admin.email.index')); ?>" class="quick-action">
        <div class="icon-wrap blue"><i class="fas fa-envelope"></i></div>
        <div class="text">
            <div class="title">Send Email</div>
            <div class="sub">Mass mailing</div>
        </div>
    </a>
    <a href="<?php echo e(route('admin.sections')); ?>" class="quick-action">
        <div class="icon-wrap purple"><i class="fas fa-layer-group"></i></div>
        <div class="text">
            <div class="title">Sections</div>
            <div class="sub">Manage modules</div>
        </div>
    </a>
    <a href="<?php echo e(route('admin.settings')); ?>" class="quick-action">
        <div class="icon-wrap yellow"><i class="fas fa-cog"></i></div>
        <div class="text">
            <div class="title">Settings</div>
            <div class="sub">System config</div>
        </div>
    </a>
</div>

<!-- ============================================= -->
<!-- EXPORT PDF BUTTON -->
<!-- ============================================= -->
<div class="flex justify-end mb-4 fade-up">
    <a href="<?php echo e(route('admin.export.pdf')); ?>" class="btn-primary">
        <i class="fas fa-file-pdf"></i> Export PDF
    </a>
</div>

<!-- ============================================= -->
<!-- MAIN STATISTICS - 8 CARDS -->
<!-- ============================================= -->
<div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3 mb-6">
    <div class="stats-card fade-up">
        <div class="num stat-value" data-stat="users"><?php echo e($stats['users']); ?></div>
        <div class="label">👥 Total Users</div>
        <div class="icon-bg">👥</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-green stat-value" data-stat="active_users"><?php echo e($stats['active_users']); ?></div>
        <div class="label">✅ Active</div>
        <div class="icon-bg">✅</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-purple stat-value" data-stat="admins"><?php echo e($stats['admins']); ?></div>
        <div class="label">🛡️ Admins</div>
        <div class="icon-bg">🛡️</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-yellow stat-value" data-stat="passwords"><?php echo e($stats['passwords']); ?></div>
        <div class="label">🔐 Passwords</div>
        <div class="icon-bg">🔐</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-orange stat-value" data-stat="files"><?php echo e($stats['files']); ?></div>
        <div class="label">📤 Files</div>
        <div class="icon-bg">📤</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-red stat-value" data-stat="breaches"><?php echo e($stats['breaches']); ?></div>
        <div class="label">🔍 Breach Checks</div>
        <div class="icon-bg">🔍</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-blue stat-value" data-stat="short_links"><?php echo e($stats['short_links']); ?></div>
        <div class="label">🔗 Short Links</div>
        <div class="icon-bg">🔗</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-green stat-value" data-stat="short_clicks"><?php echo e($stats['short_clicks']); ?></div>
        <div class="label">👆 Clicks</div>
        <div class="icon-bg">👆</div>
    </div>
</div>

<!-- ============================================= -->
<!-- FILE STATISTICS - 5 CARDS -->
<!-- ============================================= -->
<div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-6">
    <div class="stats-card fade-up">
        <div class="num num-green"><?php echo e($fileStats['total_files'] ?? 0); ?></div>
        <div class="label">📤 Total Files</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-green"><?php echo e($fileStats['active_files'] ?? 0); ?></div>
        <div class="label">🟢 Active</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-red"><?php echo e($fileStats['expired_files'] ?? 0); ?></div>
        <div class="label">🔴 Expired</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-blue"><?php echo e($fileStats['total_downloads'] ?? 0); ?></div>
        <div class="label">📥 Downloads</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-yellow"><?php echo e($fileStats['total_views'] ?? 0); ?></div>
        <div class="label">👁️ Views</div>
    </div>
</div>

<!-- ============================================= -->
<!-- ADDITIONAL STATISTICS - 6 CARDS -->
<!-- ============================================= -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
    <div class="stats-card fade-up">
        <div class="num num-red"><?php echo e($additionalStats['weak_passwords']); ?></div>
        <div class="label text-xs">🔐 Weak Passwords</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-green"><?php echo e($additionalStats['strong_passwords']); ?></div>
        <div class="label text-xs">🔐 Strong Passwords</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-green"><?php echo e($additionalStats['active_files']); ?></div>
        <div class="label text-xs">📤 Active Files</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-red"><?php echo e($additionalStats['expired_files']); ?></div>
        <div class="label text-xs">📤 Expired Files</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-blue"><?php echo e($additionalStats['total_links']); ?></div>
        <div class="label text-xs">🔗 Total Links</div>
    </div>
    <div class="stats-card fade-up">
        <div class="num num-yellow"><?php echo e($additionalStats['total_clicks']); ?></div>
        <div class="label text-xs">👆 Total Clicks</div>
    </div>
</div>

<!-- ============================================= -->
<!-- SYSTEM HEALTH CHECK -->
<!-- ============================================= -->
<div class="soft-card fade-up mb-6">
    <div class="section-title">
        🏥 System Health Check
        <span class="badge-count">Live</span>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div class="health-item">
            <div class="left">
                <div class="icon green"><i class="fas fa-server"></i></div>
                <div class="info">
                    <div class="name">Server Status</div>
                    <div class="detail">Running smoothly</div>
                </div>
            </div>
            <div class="status">
                <span class="dot green"></span>
                <span class="text-green">Online</span>
            </div>
        </div>
        <div class="health-item">
            <div class="left">
                <div class="icon blue"><i class="fas fa-database"></i></div>
                <div class="info">
                    <div class="name">Database</div>
                    <div class="detail">Connected & healthy</div>
                </div>
            </div>
            <div class="status">
                <span class="dot green"></span>
                <span class="text-green">Online</span>
            </div>
        </div>
        <div class="health-item">
            <div class="left">
                <div class="icon yellow"><i class="fas fa-shield-alt"></i></div>
                <div class="info">
                    <div class="name">Security Status</div>
                    <div class="detail">All systems secure</div>
                </div>
            </div>
            <div class="status">
                <span class="dot green"></span>
                <span class="text-green">Secure</span>
            </div>
        </div>
        <div class="health-item">
            <div class="left">
                <div class="icon blue"><i class="fas fa-plug"></i></div>
                <div class="info">
                    <div class="name">API Services</div>
                    <div class="detail">All APIs operational</div>
                </div>
            </div>
            <div class="status">
                <span class="dot green"></span>
                <span class="text-green">Online</span>
            </div>
        </div>
        <div class="health-item">
            <div class="left">
                <div class="icon yellow"><i class="fas fa-envelope"></i></div>
                <div class="info">
                    <div class="name">Mail Service</div>
                    <div class="detail">SMTP configured</div>
                </div>
            </div>
            <div class="status">
                <span class="dot green"></span>
                <span class="text-green">Ready</span>
            </div>
        </div>
        <div class="health-item">
            <div class="left">
                <div class="icon red"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="info">
                    <div class="name">Security Alerts</div>
                    <div class="detail"><?php echo e($stats['breaches'] ?? 0); ?> checks performed</div>
                </div>
            </div>
            <div class="status">
                <span class="dot green"></span>
                <span class="text-green">No threats</span>
            </div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- TOP USERS -->
<!-- ============================================= -->
<div class="soft-card fade-up mb-6">
    <div class="section-title">
        🏆 Top Active Users
        <span class="badge-count">Leaderboard</span>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
        <?php
            $topUsers = App\Models\User::withCount(['passwords', 'sharedFiles'])
                ->orderBy('passwords_count', 'desc')
                ->take(6)
                ->get();
        ?>
        <?php $__empty_1 = true; $__currentLoopData = $topUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="top-user">
            <span class="rank <?php echo e($index == 0 ? 'gold' : ($index == 1 ? 'silver' : ($index == 2 ? 'bronze' : ''))); ?>">
                #<?php echo e($index + 1); ?>

            </span>
            <div class="avatar"><?php echo e(strtoupper(substr($user->name, 0, 1))); ?></div>
            <div class="info">
                <div class="name"><?php echo e($user->name); ?></div>
                <div class="email"><?php echo e($user->email); ?></div>
            </div>
            <div class="count"><?php echo e($user->passwords_count + $user->shared_files_count); ?> activities</div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="text-center py-4 text-[#8892a0] col-span-2">No user data available</div>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================= -->
<!-- CHART SECTION -->
<!-- ============================================= -->
<div class="soft-card fade-up mb-6">
    <div class="chart-header">
        <div class="title-group">
            <h3>📈 Performance Overview</h3>
            <p>Last 7 days activity tracking</p>
        </div>
        <div class="right-group">
            <span class="live-badge">
                <span class="dot"></span>
                LIVE
            </span>
            <span class="update-time" id="lastUpdate">⏱️ Updating...</span>
        </div>
    </div>

    <div class="chart-wrapper">
        <canvas id="statsChart"></canvas>
    </div>

    <div class="chart-stats-grid">
        <div class="chart-stat-item" style="--color: #34d399;">
            <div class="value green" id="totalUsers">0</div>
            <div class="label">Total Users</div>
        </div>
        <div class="chart-stat-item" style="--color: #60a5fa;">
            <div class="value blue" id="totalFiles">0</div>
            <div class="label">Files Uploaded</div>
        </div>
        <div class="chart-stat-item" style="--color: #a78bfa;">
            <div class="value purple" id="activeUsers">0</div>
            <div class="label">Active Users</div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- RECENT LINKS & USERS -->
<!-- ============================================= -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="soft-card fade-up">
        <div class="section-title">
            🔗 Recent Short Links
            <span class="badge-count"><?php echo e(isset($recentLinks) ? $recentLinks->count() : 0); ?></span>
        </div>
        <?php if(isset($recentLinks) && $recentLinks->count() > 0): ?>
            <?php $__currentLoopData = $recentLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="recent-item">
                <div class="main">
                    <div class="title">
                        <a href="<?php echo e(route('shortener.redirect', $link->code)); ?>" target="_blank" class="text-[#00ff88] hover:underline">
                            <?php echo e($link->code); ?>

                        </a>
                    </div>
                    <div class="sub"><?php echo e(Str::limit($link->original_url, 40)); ?></div>
                </div>
                <div class="meta">
                    <div class="count">👆 <?php echo e($link->clicks); ?></div>
                    <div class="time"><?php echo e($link->user->name ?? 'Unknown'); ?></div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <div class="text-center py-6 text-[#8892a0]">No short links found</div>
        <?php endif; ?>
    </div>

    <div class="soft-card fade-up">
        <div class="section-title">
            👥 Recent Users
            <span class="badge-count"><?php echo e($recentUsers->count()); ?></span>
        </div>
        <?php $__currentLoopData = $recentUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="recent-item">
            <div class="main">
                <div class="title"><?php echo e($user->name); ?></div>
                <div class="sub"><?php echo e($user->email); ?></div>
            </div>
            <div class="meta">
                <div class="time"><?php echo e($user->created_at->diffForHumans()); ?></div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<!-- ============================================= -->
<!-- RECENT ACTIVITY -->
<!-- ============================================= -->
<div class="soft-card fade-up">
    <div class="section-title">
        📋 Recent Activity
        <span class="badge-count"><?php echo e($recentActivity->count()); ?></span>
    </div>
    <?php $__currentLoopData = $recentActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="recent-item">
        <div class="main">
            <div class="title"><?php echo e($activity->action); ?></div>
            <div class="sub"><?php echo e($activity->user->name ?? 'System'); ?></div>
        </div>
        <div class="meta">
            <div class="time">
                <?php if($activity->created_at instanceof \Carbon\Carbon): ?>
                    <?php echo e($activity->created_at->diffForHumans()); ?>

                <?php else: ?>
                    <?php echo e($activity->created_at); ?>

                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<!-- ============================================= -->
<!-- SCRIPTS -->
<!-- ============================================= -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // =============================================
    // LIVE STATS
    // =============================================
    let chartInstance = null;

    function fetchLiveStats() {
        fetch('<?php echo e(route("admin.api.stats")); ?>')
            .then(response => response.json())
            .then(data => {
                document.querySelectorAll('.stat-value').forEach(el => {
                    const key = el.dataset.stat;
                    if (data[key] !== undefined) {
                        animateNumber(el, data[key]);
                    }
                });

                if (data.users !== undefined) {
                    document.getElementById('totalUsers').textContent = data.users;
                }
                if (data.files !== undefined) {
                    document.getElementById('totalFiles').textContent = data.files;
                }
                if (data.active_users !== undefined) {
                    document.getElementById('activeUsers').textContent = data.active_users;
                }

                const now = new Date();
                document.getElementById('lastUpdate').textContent = '⏱️ Updated: ' +
                    now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            })
            .catch(error => console.log('Error fetching stats:', error));
    }

    function animateNumber(element, newValue) {
        const currentValue = parseInt(element.textContent) || 0;
        if (currentValue !== newValue) {
            const diff = newValue - currentValue;
            const steps = 20;
            const step = diff / steps;
            let current = currentValue;

            const interval = setInterval(() => {
                current += step;
                if (Math.abs(current - newValue) < Math.abs(step)) {
                    current = newValue;
                    clearInterval(interval);
                }
                element.textContent = Math.round(current);
            }, 40);
        }
    }

    // =============================================
    // CHART
    // =============================================
    function loadChart() {
        fetch('<?php echo e(route("admin.api.chart")); ?>')
            .then(response => response.json())
            .then(data => {
                const ctx = document.getElementById('statsChart').getContext('2d');

                if (chartInstance) {
                    chartInstance.destroy();
                }

                const grad1 = ctx.createLinearGradient(0, 0, 0, 320);
                grad1.addColorStop(0, 'rgba(0, 255, 136, 0.35)');
                grad1.addColorStop(0.5, 'rgba(0, 255, 136, 0.10)');
                grad1.addColorStop(1, 'rgba(0, 255, 136, 0.01)');

                const grad2 = ctx.createLinearGradient(0, 0, 0, 320);
                grad2.addColorStop(0, 'rgba(96, 165, 250, 0.35)');
                grad2.addColorStop(0.5, 'rgba(96, 165, 250, 0.10)');
                grad2.addColorStop(1, 'rgba(96, 165, 250, 0.01)');

                const grad3 = ctx.createLinearGradient(0, 0, 0, 320);
                grad3.addColorStop(0, 'rgba(52, 211, 153, 0.35)');
                grad3.addColorStop(0.5, 'rgba(52, 211, 153, 0.10)');
                grad3.addColorStop(1, 'rgba(52, 211, 153, 0.01)');

                chartInstance = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [
                            {
                                label: '👥 New Users',
                                data: data.users,
                                borderColor: '#00ff88',
                                backgroundColor: grad1,
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: '#00ff88',
                                pointBorderColor: '#0a0a0f',
                                pointBorderWidth: 2,
                                pointRadius: 5,
                                pointHoverRadius: 9,
                                borderWidth: 3,
                            },
                            {
                                label: '📤 Files Uploaded',
                                data: data.files,
                                borderColor: '#60a5fa',
                                backgroundColor: grad2,
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: '#60a5fa',
                                pointBorderColor: '#0a0a0f',
                                pointBorderWidth: 2,
                                pointRadius: 5,
                                pointHoverRadius: 9,
                                borderWidth: 3,
                            },
                            {
                                label: '🟢 Active Users',
                                data: data.active_users,
                                borderColor: '#34d399',
                                backgroundColor: grad3,
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: '#34d399',
                                pointBorderColor: '#0a0a0f',
                                pointBorderWidth: 2,
                                pointRadius: 5,
                                pointHoverRadius: 9,
                                borderWidth: 3,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { intersect: false, mode: 'index' },
                        plugins: {
                            legend: {
                                labels: {
                                    color: '#8892a0',
                                    font: { size: 11, family: 'Inter', weight: '500' },
                                    padding: 16,
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    boxWidth: 8,
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(10, 10, 15, 0.92)',
                                borderColor: 'rgba(0, 255, 136, 0.12)',
                                borderWidth: 1,
                                titleColor: '#e8e8f0',
                                bodyColor: '#8892a0',
                                padding: 14,
                                cornerRadius: 12,
                                displayColors: true,
                                usePointStyle: true,
                            }
                        },
                        scales: {
                            x: {
                                grid: { color: 'rgba(255,255,255,0.02)', drawBorder: false, drawTicks: false },
                                ticks: { color: '#4a5568', font: { size: 10, family: 'Inter' } }
                            },
                            y: {
                                grid: { color: 'rgba(255,255,255,0.02)', drawBorder: false, drawTicks: false },
                                ticks: { color: '#4a5568', font: { size: 10, family: 'Inter' }, stepSize: 1, beginAtZero: true, padding: 8 }
                            }
                        },
                        animation: { duration: 1800, easing: 'easeInOutQuart' }
                    }
                });

                const totalUsers = data.users.reduce((a, b) => a + b, 0);
                const totalFiles = data.files.reduce((a, b) => a + b, 0);
                const totalActive = data.active_users.reduce((a, b) => a + b, 0);

                document.getElementById('totalUsers').textContent = totalUsers;
                document.getElementById('totalFiles').textContent = totalFiles;
                document.getElementById('activeUsers').textContent = totalActive;
            })
            .catch(error => console.log('Error loading chart:', error));
    }

    // =============================================
    // INIT
    // =============================================
    document.addEventListener('DOMContentLoaded', function() {
        loadChart();
        setTimeout(fetchLiveStats, 1500);
        setInterval(fetchLiveStats, 10000);
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>