<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'CyberHub - Cybersecurity Platform'); ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <style>
        * {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0a0a0f;
            color: #e8e8f0;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* ===== الخلفية ===== */
        .cyber-bg {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: -1;
            background:
                radial-gradient(ellipse at 20% 50%, rgba(0, 255, 136, 0.05) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 50%, rgba(124, 58, 237, 0.05) 0%, transparent 60%),
                radial-gradient(ellipse at 50% 100%, rgba(0, 200, 255, 0.02) 0%, transparent 40%),
                #0a0a0f;
            animation: bgPulse 15s ease-in-out infinite alternate;
        }
        @keyframes bgPulse {
            0% { opacity: 0.7; }
            100% { opacity: 1; }
        }

        .cyber-grid {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: -1;
            background-image:
                linear-gradient(rgba(0, 255, 136, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 136, 0.02) 1px, transparent 1px);
            background-size: 60px 60px;
            animation: gridMove 25s linear infinite;
        }
        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(60px, 60px); }
        }

        .particle {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
            background: radial-gradient(circle, rgba(0, 255, 136, 0.2), transparent);
            animation: particleFloat var(--duration) linear infinite;
            opacity: 0;
        }
        @keyframes particleFloat {
            0% { transform: translateY(100vh) scale(0) rotate(0deg); opacity: 0; }
            10% { opacity: 0.5; }
            90% { opacity: 0.5; }
            100% { transform: translateY(-10vh) scale(1) rotate(720deg); opacity: 0; }
        }

        .orb {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
            filter: blur(60px);
            opacity: 0.1;
            animation: orbFloat 20s ease-in-out infinite alternate;
        }
        .orb-1 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, #00ff88, transparent);
            top: -10%;
            left: -10%;
        }
        .orb-2 {
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, #7c3aed, transparent);
            bottom: -10%;
            right: -10%;
            animation-delay: -5s;
        }
        .orb-3 {
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, #00ccff, transparent);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -10s;
        }
        @keyframes orbFloat {
            0% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(10px, -10px) scale(1.05); }
        }

        /* ========================================== */
        /* NAVBAR - NEW SLIM DESIGN */
        /* ========================================== */
        .cyber-nav {
            background: rgba(10, 10, 15, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 255, 136, 0.05);
            position: sticky;
            top: 0;
            z-index: 50;
            padding: 0 16px;
            min-height: 52px;
            display: flex;
            align-items: center;
            transition: all 0.3s;
        }
        .cyber-nav.scrolled {
            background: rgba(10, 10, 15, 0.95);
            border-bottom: 1px solid rgba(0, 255, 136, 0.08);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.3);
        }
        .cyber-nav .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            gap: 8px;
            flex-wrap: nowrap;
        }
        .cyber-nav .nav-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }
        .cyber-nav .nav-center {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: nowrap;
            overflow-x: auto;
            padding: 4px 0;
            flex: 1;
            justify-content: center;
            scrollbar-width: none;
        }
        .cyber-nav .nav-center::-webkit-scrollbar {
            display: none;
        }
        .cyber-nav .nav-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .cyber-nav .cyber-logo {
            font-size: 1.4rem !important;
            font-weight: 800 !important;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #00ff88 0%, #00cc66 50%, #00ff88 100%);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: logoShine 4s ease-in-out infinite alternate;
            text-decoration: none;
            white-space: nowrap;
        }
        .cyber-nav .cyber-logo .shield {
            -webkit-text-fill-color: initial;
            color: #00ff88;
        }
        @keyframes logoShine {
            0% { background-position: 0% 50%; }
            100% { background-position: 100% 50%; }
        }

        .cyber-nav a.nav-link {
            color: #8892a0;
            transition: all 0.3s;
            font-weight: 500;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.78rem;
            text-decoration: none;
            white-space: nowrap;
            position: relative;
        }
        .cyber-nav a.nav-link .nav-icon {
            margin-right: 3px;
            font-size: 0.7rem;
        }
        .cyber-nav a.nav-link:hover {
            color: #00ff88;
            background: rgba(0, 255, 136, 0.06);
        }
        .cyber-nav a.nav-link.admin-link {
            color: #f87171;
        }
        .cyber-nav a.nav-link.admin-link:hover {
            color: #ef4444;
            background: rgba(239, 68, 68, 0.08);
        }

        .cyber-nav .nav-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            object-fit: cover;
            border: 1.5px solid rgba(0, 255, 136, 0.15);
            transition: all 0.3s;
        }
        .cyber-nav .nav-avatar:hover {
            border-color: #00ff88;
            transform: scale(1.05);
        }
        .cyber-nav .nav-avatar-placeholder {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #00ff88, #00cc66);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.7rem;
            color: #0a0a0f;
        }

        .cyber-nav .user-name {
            color: #00ff88;
            font-size: 0.78rem;
            font-weight: 500;
            white-space: nowrap;
        }

        .cyber-nav .logout-btn {
            color: #f87171;
            font-size: 0.78rem;
            transition: color 0.3s;
            background: none;
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }
        .cyber-nav .logout-btn:hover {
            color: #ef4444;
        }

        .cyber-nav .login-link {
            color: #00ff88;
            font-size: 0.78rem;
            text-decoration: none;
            transition: color 0.3s;
            white-space: nowrap;
        }
        .cyber-nav .login-link:hover {
            color: #00cc66;
        }

        .cyber-nav .register-btn {
            background: linear-gradient(135deg, #00ff88, #00cc66);
            color: #0a0a0f;
            font-weight: 600;
            padding: 4px 16px;
            border-radius: 30px;
            font-size: 0.75rem;
            text-decoration: none;
            transition: all 0.3s;
            white-space: nowrap;
        }
        .cyber-nav .register-btn:hover {
            transform: scale(1.04);
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.2);
        }

        .cyber-nav .live-clock {
            font-size: 0.65rem;
            color: #4a5568;
            white-space: nowrap;
        }

        .cyber-nav .notification-badge {
            position: relative;
            display: inline-flex;
            align-items: center;
            color: #8892a0;
            transition: color 0.3s;
            text-decoration: none;
        }
        .cyber-nav .notification-badge:hover {
            color: #00ff88;
        }
        .cyber-nav .notification-badge .badge-count {
            position: absolute;
            top: -5px;
            right: -8px;
            background: #ef4444;
            color: #fff;
            font-size: 0.5rem;
            font-weight: 700;
            min-width: 16px;
            height: 16px;
            padding: 0 4px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #0a0a0f;
            animation: badge-pulse 2s ease-in-out infinite;
        }
        @keyframes badge-pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* ===== Mobile Hamburger ===== */
        .hamburger-btn {
            display: none;
            background: none;
            border: none;
            color: #8892a0;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 4px 8px;
        }
        .hamburger-btn:hover {
            color: #00ff88;
        }

        .mobile-menu {
            display: none;
            flex-direction: column;
            gap: 2px;
            padding: 8px 0 12px;
            border-top: 1px solid rgba(255,255,255,0.04);
        }
        .mobile-menu.open {
            display: flex;
        }
        .mobile-menu a {
            color: #8892a0;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            transition: all 0.3s;
        }
        .mobile-menu a:hover {
            color: #00ff88;
            background: rgba(0, 255, 136, 0.05);
        }
        .mobile-menu a.admin-link {
            color: #f87171;
        }
        .mobile-menu a.admin-link:hover {
            color: #ef4444;
            background: rgba(239, 68, 68, 0.05);
        }

        /* ========================================== */
        /* CARDS */
        /* ========================================== */
        .soft-card {
            background: rgba(18, 18, 26, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0, 255, 136, 0.05);
            border-radius: 24px;
            padding: 24px;
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
        }
        .soft-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 50% 0%, rgba(0,255,136,0.02) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.6s;
        }
        .soft-card:hover::before { opacity: 1; }
        .soft-card:hover {
            border-color: rgba(0, 255, 136, 0.12);
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.2);
            transform: translateY(-4px);
        }

        /* ===== Buttons ===== */
        .btn-primary {
            background: linear-gradient(135deg, #00ff88, #00cc66);
            color: #0a0a0f;
            font-weight: 700;
            padding: 10px 28px;
            border-radius: 40px;
            transition: all 0.3s;
            box-shadow: 0 0 30px rgba(0, 255, 136, 0.15);
            display: inline-block;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
            text-decoration: none;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%);
            animation: btnShine 3s infinite;
        }
        @keyframes btnShine {
            0% { transform: translateX(-100%) rotate(45deg); }
            100% { transform: translateX(100%) rotate(45deg); }
        }
        .btn-primary:hover {
            transform: scale(1.04) translateY(-2px);
            box-shadow: 0 0 50px rgba(0, 255, 136, 0.3);
        }

        .input-dark {
            background: rgba(10, 10, 15, 0.6);
            border: 1px solid rgba(0, 255, 136, 0.06);
            color: #e8e8f0;
            transition: all 0.3s;
            width: 100%;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 0.9rem;
        }
        .input-dark:focus {
            border-color: #00ff88;
            box-shadow: 0 0 25px rgba(0, 255, 136, 0.06);
            outline: none;
        }
        .input-dark::placeholder { color: #4a5568; }

        .table-dark {
            background: rgba(18, 18, 26, 0.4);
            border: 1px solid rgba(0, 255, 136, 0.04);
            border-radius: 16px;
            overflow: hidden;
        }
        .table-dark thead {
            background: rgba(10, 10, 15, 0.6);
            border-bottom: 1px solid rgba(0, 255, 136, 0.06);
        }
        .table-dark th {
            color: #8892a0;
            font-weight: 600;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 14px;
        }
        .table-dark td {
            padding: 10px 14px;
            border-bottom: 1px solid rgba(0, 255, 136, 0.04);
            color: #e8e8f0;
        }
        .table-dark tr:hover td { background: rgba(0, 255, 136, 0.02); }

        /* ===== Stats Cards ===== */
        .stats-card {
            background: rgba(18, 18, 26, 0.5);
            border: 1px solid rgba(0, 255, 136, 0.04);
            border-radius: 16px;
            padding: 18px 14px;
            transition: all 0.3s;
            text-align: center;
        }
        .stats-card:hover {
            border-color: rgba(0, 255, 136, 0.1);
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }
        .stats-card .num {
            font-size: 1.8rem;
            font-weight: 800;
            color: #00ff88;
        }
        .stats-card .num-purple { color: #a78bfa; }
        .stats-card .num-blue { color: #60a5fa; }
        .stats-card .num-red { color: #f87171; }
        .stats-card .num-green { color: #34d399; }
        .stats-card .num-yellow { color: #fbbf24; }
        .stats-card .label {
            color: #8892a0;
            font-size: 0.75rem;
            margin-top: 2px;
        }

        /* ===== NProgress ===== */
        #nprogress .bar {
            background: #00ff88 !important;
            height: 2px !important;
        }
        #nprogress .peg {
            box-shadow: 0 0 10px #00ff88, 0 0 5px #00ff88 !important;
        }

        /* ===== Toastr ===== */
        .toast-success {
            background-color: #00ff88 !important;
            color: #0a0a0f !important;
        }
        .toast-error {
            background-color: #ef4444 !important;
            color: #fff !important;
        }
        .toast-warning {
            background-color: #f59e0b !important;
            color: #fff !important;
        }
        .toast-info {
            background-color: #60a5fa !important;
            color: #fff !important;
        }

        /* ===== Animations ===== */
        .scroll-fade {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .scroll-fade.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .float-soft {
            animation: floatSoft 6s ease-in-out infinite;
        }
        @keyframes floatSoft {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        /* ===== Back to Top ===== */
        .back-to-top {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #00ff88, #00cc66);
            color: #0a0a0f;
            border: none;
            border-radius: 50%;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(0, 255, 136, 0.25);
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .back-to-top:hover {
            transform: scale(1.1) translateY(-3px);
            box-shadow: 0 8px 40px rgba(0, 255, 136, 0.35);
        }

        /* ===== Welcome Toast ===== */
        .welcome-toast {
            position: fixed;
            top: 16px;
            right: 16px;
            z-index: 99999;
            background: rgba(18, 18, 26, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0, 255, 136, 0.12);
            border-radius: 14px;
            padding: 16px 20px;
            max-width: 340px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            transform: translateX(120%);
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .welcome-toast.show { transform: translateX(0); }
        .welcome-toast .icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(0, 255, 136, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 8px;
        }
        .welcome-toast .title {
            font-weight: 700;
            font-size: 1rem;
            color: #e8e8f0;
        }
        .welcome-toast .sub {
            font-size: 0.8rem;
            color: #8892a0;
        }
        .welcome-toast .close-btn {
            position: absolute;
            top: 8px;
            right: 10px;
            background: none;
            border: none;
            color: #4a5568;
            font-size: 1rem;
            cursor: pointer;
            transition: color 0.3s;
        }
        .welcome-toast .close-btn:hover { color: #f87171; }

        /* ========================================== */
        /* RESPONSIVE */
        /* ========================================== */
        @media (max-width: 1024px) {
            .cyber-nav .nav-center a.nav-link {
                font-size: 0.7rem;
                padding: 3px 8px;
            }
            .cyber-nav .nav-center .nav-icon {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .cyber-nav {
                min-height: 44px;
                padding: 0 12px;
                flex-wrap: wrap;
            }
            .cyber-nav .nav-center {
                display: none;
            }
            .hamburger-btn {
                display: block;
            }
            .cyber-nav .cyber-logo {
                font-size: 1.2rem !important;
            }
            .cyber-nav .user-name {
                font-size: 0.7rem;
            }
            .cyber-nav .nav-avatar,
            .cyber-nav .nav-avatar-placeholder {
                width: 24px;
                height: 24px;
                font-size: 0.6rem;
            }
            .cyber-nav .logout-btn {
                font-size: 0.7rem;
            }
            .cyber-nav .login-link {
                font-size: 0.7rem;
            }
            .cyber-nav .register-btn {
                font-size: 0.65rem;
                padding: 3px 12px;
            }
            .cyber-nav .notification-badge .badge-count {
                font-size: 0.4rem;
                min-width: 14px;
                height: 14px;
                top: -4px;
                right: -6px;
            }
            .cyber-nav .live-clock {
                font-size: 0.55rem;
            }
            .soft-card { padding: 16px; border-radius: 16px; }
            .orb { display: none; }
            .stats-card .num { font-size: 1.4rem; }
            .stats-card { padding: 12px 10px; }
            .welcome-toast { max-width: 90%; right: 10px; top: 10px; padding: 14px 16px; }
        }

        @media (max-width: 480px) {
            .cyber-nav {
                min-height: 40px;
                padding: 0 8px;
            }
            .cyber-nav .cyber-logo {
                font-size: 1rem !important;
            }
            .cyber-nav .nav-right {
                gap: 6px;
            }
            .cyber-nav .user-name {
                display: none;
            }
            .cyber-nav .nav-avatar,
            .cyber-nav .nav-avatar-placeholder {
                width: 22px;
                height: 22px;
                font-size: 0.5rem;
            }
            .cyber-nav .register-btn {
                font-size: 0.6rem;
                padding: 2px 10px;
            }
            .cyber-nav .live-clock {
                display: none;
            }
            .soft-card { padding: 12px; border-radius: 14px; }
            .stats-card .num { font-size: 1.2rem; }
            .stats-card .label { font-size: 0.65rem; }
            .back-to-top { width: 36px; height: 36px; font-size: 0.85rem; bottom: 16px; right: 16px; }
        }
    </style>
</head>
<body>

    <!-- ========================================== -->
    <!-- BACKGROUND -->
    <!-- ========================================== -->
    <div class="cyber-bg"></div>
    <div class="cyber-grid"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div id="particles"></div>

    <!-- ========================================== -->
    <!-- WELCOME TOAST -->
    <!-- ========================================== -->
    <?php if(auth()->guard()->check()): ?>
    <?php if(session('show_welcome')): ?>
    <div class="welcome-toast show" id="welcomeToast">
        <button class="close-btn" onclick="closeWelcomeToast()">
            <i class="fas fa-times"></i>
        </button>
        <div class="icon">🎉</div>
        <div class="title">Welcome, <?php echo e(Auth::user()->name); ?>!</div>
        <div class="sub">Your cybersecurity journey starts now. 🛡️</div>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <!-- ========================================== -->
    <!-- NAVBAR -->
    <!-- ========================================== -->
    <nav class="cyber-nav" id="navbar">
        <div class="nav-inner">
            <!-- ===== LEFT ===== -->
            <div class="nav-left">
                <a href="<?php echo e(route('dashboard')); ?>" class="cyber-logo">
                    <span class="shield">🛡️</span> CyberHub
                </a>
                <span class="live-clock" id="liveClock">🕐 --:--:--</span>
            </div>

            <!-- ===== CENTER ===== -->
            <div class="nav-center">
                <a href="<?php echo e(route('vaultpass.index')); ?>" class="nav-link">
                    <span class="nav-icon">🔐</span> VaultPass
                </a>
                <a href="<?php echo e(route('secureshare.index')); ?>" class="nav-link">
                    <span class="nav-icon">📤</span> SecureShare
                </a>
                <a href="<?php echo e(route('vaultcheck.index')); ?>" class="nav-link">
                    <span class="nav-icon">🔍</span> VaultCheck
                </a>
                <a href="<?php echo e(route('phishguard.index')); ?>" class="nav-link">
                    <span class="nav-icon">🛡️</span> PhishGuard
                </a>
                <a href="<?php echo e(route('shortener.index')); ?>" class="nav-link">
                    <span class="nav-icon">🔗</span> Shortener
                </a>
                <a href="<?php echo e(route('passguard.index')); ?>" class="nav-link">
                    <span class="nav-icon">🔑</span> PassGuard
                </a>
                <a href="<?php echo e(route('privacy.index')); ?>" class="nav-link">
                    <span class="nav-icon">🧹</span> PrivacyCleaner
                </a>
                <a href="<?php echo e(route('scanner.index')); ?>" class="nav-link">
                    <span class="nav-icon">🛡️</span> Scanner
                </a>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(Auth::user()->is_admin): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link admin-link">⚙️ Admin</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- ===== RIGHT ===== -->
            <div class="nav-right">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('admin.notifications')); ?>" class="notification-badge" title="Notifications">
                        <i class="fas fa-bell"></i>
                        <?php
                            $unreadCount = auth()->user()->unreadNotifications->count();
                        ?>
                        <?php if($unreadCount > 0): ?>
                            <span class="badge-count"><?php echo e($unreadCount); ?></span>
                        <?php endif; ?>
                    </a>

                    <a href="<?php echo e(route('profile.edit')); ?>" class="nav-link" style="padding: 2px 6px;">
                        <?php if(Auth::user()->avatar): ?>
                            <img src="<?php echo e(asset('storage/avatars/' . Auth::user()->avatar)); ?>" alt="<?php echo e(Auth::user()->name); ?>" class="nav-avatar">
                        <?php else: ?>
                            <div class="nav-avatar-placeholder"><?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?></div>
                        <?php endif; ?>
                    </a>
                    <span class="user-name"><?php echo e(Auth::user()->name); ?></span>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="login-link">Login</a>
                    <a href="<?php echo e(route('register')); ?>" class="register-btn">Register</a>
                <?php endif; ?>

                <!-- ===== Hamburger ===== -->
                <button class="hamburger-btn" id="hamburgerBtn" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- ===== Mobile Menu ===== -->
        <div class="mobile-menu" id="mobileMenu">
            <a href="<?php echo e(route('vaultpass.index')); ?>">🔐 VaultPass</a>
            <a href="<?php echo e(route('secureshare.index')); ?>">📤 SecureShare</a>
            <a href="<?php echo e(route('vaultcheck.index')); ?>">🔍 VaultCheck</a>
            <a href="<?php echo e(route('phishguard.index')); ?>">🛡️ PhishGuard</a>
            <a href="<?php echo e(route('shortener.index')); ?>">🔗 Shortener</a>
            <a href="<?php echo e(route('passguard.index')); ?>">🔑 PassGuard</a>
            <a href="<?php echo e(route('privacy.index')); ?>">🧹 PrivacyCleaner</a>
            <a href="<?php echo e(route('scanner.index')); ?>">🛡️ Scanner</a>
            <?php if(auth()->guard()->check()): ?>
                <?php if(Auth::user()->is_admin): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="admin-link">⚙️ Admin</a>
                <?php endif; ?>
                <a href="<?php echo e(route('profile.edit')); ?>">👤 Profile</a>
                <a href="<?php echo e(route('admin.notifications')); ?>">🔔 Notifications</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- ========================================== -->
    <!-- MAIN CONTENT -->
    <!-- ========================================== -->
    <main class="container mx-auto px-4 py-6">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- ========================================== -->
    <!-- FOOTER -->
    <!-- ========================================== -->
    <footer class="border-t border-[#1a1a2e] py-6 mt-12">
        <div class="container mx-auto px-4 text-center">
            <div class="flex flex-wrap justify-center gap-4 md:gap-6 mb-3 text-sm">
                <a href="<?php echo e(route('vaultpass.index')); ?>" class="text-[#4a5568] hover:text-[#00ff88] transition">🔐 VaultPass</a>
                <a href="<?php echo e(route('secureshare.index')); ?>" class="text-[#4a5568] hover:text-[#00ff88] transition">📤 SecureShare</a>
                <a href="<?php echo e(route('vaultcheck.index')); ?>" class="text-[#4a5568] hover:text-[#00ff88] transition">🔍 VaultCheck</a>
                <a href="<?php echo e(route('phishguard.index')); ?>" class="text-[#4a5568] hover:text-[#00ff88] transition">🛡️ PhishGuard</a>
                <a href="<?php echo e(route('shortener.index')); ?>" class="text-[#4a5568] hover:text-[#00ff88] transition">🔗 Shortener</a>
                <a href="<?php echo e(route('passguard.index')); ?>" class="text-[#4a5568] hover:text-[#00ff88] transition">🔑 PassGuard</a>
                <a href="<?php echo e(route('privacy.index')); ?>" class="text-[#4a5568] hover:text-[#00ff88] transition">🧹 PrivacyCleaner</a>
                <a href="<?php echo e(route('scanner.index')); ?>" class="text-[#4a5568] hover:text-[#00ff88] transition">🛡️ Scanner</a>
            </div>
            <p class="text-sm text-[#4a5568]">© 2026 <span class="text-[#00ff88]">CyberHub</span> — Cybersecurity Platform</p>
            <p class="text-xs text-[#2d3748] mt-1 flex justify-center items-center gap-2">
                <span>🔒 Argon2id</span>
                <span>·</span>
                <span>AES-256-GCM</span>
                <span>·</span>
                <span>TLS 1.3</span>
            </p>
        </div>
    </footer>

    <!-- ========================================== -->
    <!-- BACK TO TOP -->
    <!-- ========================================== -->
    <button onclick="scrollToTop()" class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- ========================================== -->
    <!-- FEEDBACK MODAL -->
    <!-- ========================================== -->
    <div id="feedbackModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-[999]">
        <div class="bg-[#12121a] border border-[#00ff88]/20 rounded-2xl p-8 max-w-md w-full mx-4 shadow-2xl" data-aos="zoom-in" data-aos-duration="400">
            <div class="text-center mb-6">
                <div class="text-5xl mb-3">💙</div>
                <h3 class="text-2xl font-bold text-[#e8e8f0]">Rate Your Experience</h3>
                <p class="text-[#8892a0] text-sm mt-2">Your feedback helps us improve</p>
            </div>

            <div class="flex justify-center gap-3 mb-4">
                <?php for($i = 1; $i <= 5; $i++): ?>
                <button onclick="setRating(<?php echo e($i); ?>)" id="star-<?php echo e($i); ?>" class="text-4xl hover:scale-125 transition-all duration-200 text-gray-600 hover:text-yellow-400 focus:outline-none">
                    <i class="far fa-star"></i>
                </button>
                <?php endfor; ?>
            </div>

            <div id="ratingText" class="text-center text-[#8892a0] text-sm mb-4 min-h-[24px]">
                Select stars to rate
            </div>

            <textarea id="feedbackMessage" rows="3" placeholder="Share your thoughts..." class="input-dark mb-4 resize-none"></textarea>

            <div class="flex gap-3">
                <button onclick="closeFeedback()" class="flex-1 bg-[#1a1a2e] hover:bg-[#2a2a44] text-[#8892a0] font-semibold py-2.5 rounded-lg transition-all duration-200">Cancel</button>
                <button onclick="submitFeedback()" id="submitFeedbackBtn" class="flex-1 bg-gradient-to-r from-[#00ff88] to-[#00cc66] text-[#0a0a0f] font-semibold py-2.5 rounded-lg transition-all duration-200 hover:scale-105 hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="fas fa-paper-plane ml-1"></i> Submit
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- SCRIPTS -->
    <!-- ========================================== -->
    <script>
        // =============================================
        // PARTICLES
        // =============================================
        (function() {
            const container = document.getElementById('particles');
            const colors = ['#00ff88', '#7c3aed', '#00ccff'];
            for (let i = 0; i < 35; i++) {
                const p = document.createElement('div');
                p.className = 'particle';
                p.style.left = Math.random() * 100 + '%';
                p.style.width = (2 + Math.random() * 4) + 'px';
                p.style.height = p.style.width;
                p.style.setProperty('--duration', (8 + Math.random() * 12) + 's');
                p.style.animationDelay = (Math.random() * 12) + 's';
                p.style.background = `radial-gradient(circle, ${colors[Math.floor(Math.random() * colors.length)]}, transparent)`;
                container.appendChild(p);
            }
        })();

        // =============================================
        // MOBILE MENU
        // =============================================
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('open');
        }

        // =============================================
        // BACK TO TOP
        // =============================================
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        window.addEventListener('scroll', function() {
            const btn = document.getElementById('backToTop');
            if (window.scrollY > 300) {
                btn.classList.add('visible');
            } else {
                btn.classList.remove('visible');
            }
        });

        // =============================================
        // LIVE CLOCK
        // =============================================
        function updateClock() {
            const now = new Date();
            const time = now.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            const clock = document.getElementById('liveClock');
            if (clock) clock.textContent = '🕐 ' + time;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // =============================================
        // WELCOME TOAST
        // =============================================
        function closeWelcomeToast() {
            const toast = document.getElementById('welcomeToast');
            if (toast) {
                toast.classList.remove('show');
                toast.style.transform = 'translateX(120%)';
                setTimeout(() => { toast.style.display = 'none'; }, 500);
            }
        }

        <?php if(session('show_welcome')): ?>
        setTimeout(() => {
            const toast = document.getElementById('welcomeToast');
            if (toast) {
                toast.classList.remove('show');
                toast.style.transform = 'translateX(120%)';
                setTimeout(() => { toast.style.display = 'none'; }, 500);
            }
        }, 6000);
        <?php endif; ?>

        // =============================================
        // SCROLL FADE
        // =============================================
        document.addEventListener('DOMContentLoaded', function() {
            const elements = document.querySelectorAll('.scroll-fade');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
            elements.forEach(el => observer.observe(el));
        });

        // =============================================
        // NAVBAR SCROLL
        // =============================================
        window.addEventListener('scroll', function() {
            document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
        });

        // =============================================
        // NPROGRESS
        // =============================================
        document.addEventListener('DOMContentLoaded', function() {
            NProgress.start();
            window.addEventListener('load', function() { NProgress.done(); });
            document.querySelectorAll('a:not([target="_blank"]):not([href^="#"])').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    if (this.hasAttribute('download')) return;
                    NProgress.start();
                });
            });
            window.addEventListener('pageshow', function() { NProgress.done(); });
        });

        // =============================================
        // TOASTR
        // =============================================
        document.addEventListener('DOMContentLoaded', function() {
            toastr.options = {
                "positionClass": "toast-top-left",
                "closeButton": true,
                "progressBar": true,
                "timeOut": "5000",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };

            <?php if(session('success')): ?>
                toastr.success('<?php echo e(session('success')); ?>', '✅ Success');
            <?php endif; ?>
            <?php if(session('error')): ?>
                toastr.error('<?php echo e(session('error')); ?>', '❌ Error');
            <?php endif; ?>
            <?php if(session('warning')): ?>
                toastr.warning('<?php echo e(session('warning')); ?>', '⚠️ Warning');
            <?php endif; ?>
        });

        // =============================================
        // AOS
        // =============================================
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 600,
                once: true,
                offset: 40,
                easing: 'ease-out-cubic'
            });
        }

        // =============================================
        // FEEDBACK SYSTEM
        // =============================================
        let selectedRating = 0;
        let feedbackShown = false;
        let isSubmitting = false;
        let feedbackTimeout = null;

        function checkUserFeedback() {
            fetch('<?php echo e(route("feedback.user")); ?>', {
                method: 'GET',
                headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.has_rated) {
                    localStorage.setItem('has_rated', 'true');
                    sessionStorage.setItem('feedback_done', 'true');
                }
            })
            .catch(error => console.error('Error:', error));
        }

        document.addEventListener('DOMContentLoaded', function() {
            checkUserFeedback();

            const hasRated = localStorage.getItem('has_rated');
            if (hasRated) return;

            const skipped = sessionStorage.getItem('feedback_skipped');
            if (skipped) {
                const skipTime = parseInt(sessionStorage.getItem('feedback_skip_time'));
                const now = Date.now();
                const elapsed = now - skipTime;
                const remaining = 30000 - elapsed;

                if (remaining > 0) {
                    setTimeout(function() {
                        <?php if(auth()->guard()->check()): ?>
                            showFeedback();
                        <?php endif; ?>
                    }, remaining);
                } else {
                    setTimeout(function() {
                        <?php if(auth()->guard()->check()): ?>
                            showFeedback();
                        <?php endif; ?>
                    }, 30000);
                }
                return;
            }

            setTimeout(function() {
                <?php if(auth()->guard()->check()): ?>
                    showFeedback();
                <?php endif; ?>
            }, 30000);
        });

        function showFeedback() {
            if (feedbackShown) return;
            if (localStorage.getItem('has_rated')) return;

            feedbackShown = true;
            document.getElementById('feedbackModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeFeedback() {
            document.getElementById('feedbackModal').classList.add('hidden');
            document.body.style.overflow = 'auto';

            sessionStorage.setItem('feedback_skipped', 'true');
            sessionStorage.setItem('feedback_skip_time', Date.now().toString());

            if (feedbackTimeout) clearTimeout(feedbackTimeout);
            feedbackTimeout = setTimeout(function() {
                if (!localStorage.getItem('has_rated') && !feedbackShown) {
                    showFeedback();
                }
            }, 30000);
        }

        function setRating(rating) {
            selectedRating = rating;

            for (let i = 1; i <= 5; i++) {
                const star = document.getElementById('star-' + i);
                if (i <= rating) {
                    star.innerHTML = '<i class="fas fa-star text-yellow-400"></i>';
                    star.className = 'text-4xl hover:scale-125 transition-all duration-200 text-yellow-400 focus:outline-none';
                } else {
                    star.innerHTML = '<i class="far fa-star text-gray-500"></i>';
                    star.className = 'text-4xl hover:scale-125 transition-all duration-200 text-gray-500 hover:text-yellow-400 focus:outline-none';
                }
            }

            const texts = ['', 'Very Poor', 'Poor', 'Good', 'Very Good', 'Excellent'];
            document.getElementById('ratingText').textContent = '⭐ ' + rating + ' - ' + texts[rating];
        }

        function submitFeedback() {
            if (selectedRating === 0) {
                toastr.warning('⚠️ Please select a rating');
                return;
            }

            if (isSubmitting) return;
            isSubmitting = true;

            const btn = document.getElementById('submitFeedbackBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin ml-1"></i> Sending...';

            const message = document.getElementById('feedbackMessage').value;
            const pageUrl = window.location.href;

            const formData = new FormData();
            formData.append('rating', selectedRating);
            formData.append('message', message);
            formData.append('page_url', pageUrl);

            fetch('<?php echo e(route("feedback.store")); ?>', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    toastr.success(data.message);
                    localStorage.setItem('has_rated', 'true');
                    sessionStorage.removeItem('feedback_skipped');
                    sessionStorage.removeItem('feedback_skip_time');
                    closeFeedback();
                    setTimeout(() => location.reload(), 1500);
                } else {
                    toastr.error('❌ Error: ' + (data.message || 'Unknown error'));
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-paper-plane ml-1"></i> Submit';
                    isSubmitting = false;
                }
            })
            .catch(error => {
                toastr.error('❌ Connection error');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-paper-plane ml-1"></i> Submit';
                isSubmitting = false;
            });
        }

        document.addEventListener('click', function(e) {
            const modal = document.getElementById('feedbackModal');
            if (e.target === modal) {
                closeFeedback();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeFeedback();
            }
        });
    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>