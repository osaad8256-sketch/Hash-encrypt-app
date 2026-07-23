<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel - CyberHub'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
        }

        /* ===== Sidebar ===== */
        .sidebar {
            background: linear-gradient(180deg, #0a0a0f 0%, #12121a 100%);
            border-right: 1px solid rgba(0, 255, 136, 0.06);
            min-height: 100vh;
            width: 220px;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
            padding: 16px 12px;
            z-index: 100;
        }
        .sidebar::-webkit-scrollbar {
            width: 3px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: #00ff88;
            border-radius: 10px;
        }

        .sidebar .logo {
            color: #00ff88;
            text-shadow: 0 0 30px rgba(0, 255, 136, 0.15);
            font-size: 1.5rem;
            font-weight: 900;
            text-align: center;
            display: block;
            margin-bottom: 20px;
        }
        .sidebar .logo-sub {
            text-align: center;
            color: #4a5568;
            font-size: 0.6rem;
            margin-top: -12px;
            margin-bottom: 16px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            color: #8892a0;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            white-space: nowrap;
        }
        .sidebar a i {
            width: 20px;
            text-align: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }
        .sidebar a:hover {
            background: rgba(0, 255, 136, 0.05);
            color: #00ff88;
        }
        .sidebar a.active {
            background: rgba(0, 255, 136, 0.08);
            border-right: 3px solid #00ff88;
            color: #00ff88;
        }
        .sidebar .divider {
            border-top: 1px solid rgba(255,255,255,0.05);
            margin: 12px 0;
        }

        /* ===== Main Content ===== */
        .main-content {
            margin-left: 220px;
            min-height: 100vh;
            padding: 0;
        }

        /* ===== Navbar ===== */
        .cyber-nav {
            background: rgba(10, 10, 15, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 255, 136, 0.06);
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .cyber-nav .page-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #e8e8f0;
        }
        .cyber-nav .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .cyber-nav .user-info .name {
            color: #00ff88;
            font-size: 0.85rem;
        }
        .cyber-nav .user-info .badge {
            background: rgba(0,255,136,0.1);
            color: #00ff88;
            padding: 2px 12px;
            border-radius: 20px;
            font-size: 0.65rem;
            border: 1px solid rgba(0,255,136,0.15);
        }
        .cyber-nav .user-info .logout-btn {
            color: #f87171;
            font-size: 0.85rem;
            transition: color 0.3s;
            background: none;
            border: none;
            cursor: pointer;
        }
        .cyber-nav .user-info .logout-btn:hover {
            color: #ef4444;
        }

        /* ===== Content Area ===== */
        .content-area {
            padding: 20px 24px;
        }

        /* ===== Cards ===== */
        .soft-card {
            background: rgba(18, 18, 26, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 255, 136, 0.06);
            border-radius: 16px;
            padding: 20px;
            transition: all 0.3s ease;
        }
        .soft-card:hover {
            border-color: rgba(0, 255, 136, 0.15);
        }

        .stats-card {
            background: rgba(18, 18, 26, 0.6);
            border: 1px solid rgba(0, 255, 136, 0.04);
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            transition: all 0.3s;
        }
        .stats-card:hover {
            border-color: rgba(0, 255, 136, 0.12);
            transform: translateY(-3px);
        }
        .stats-card .num {
            font-size: 1.8rem;
            font-weight: 800;
            color: #00ff88;
        }
        .stats-card .label {
            color: #8892a0;
            font-size: 0.75rem;
            margin-top: 2px;
        }

        /* ===== Buttons ===== */
        .btn-primary {
            background: linear-gradient(135deg, #00ff88, #00cc66);
            color: #0a0a0f;
            font-weight: 700;
            padding: 8px 20px;
            border-radius: 30px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        .btn-primary:hover {
            transform: scale(1.04);
            box-shadow: 0 0 30px rgba(0, 255, 136, 0.25);
        }
        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
            font-weight: 700;
            padding: 8px 20px;
            border-radius: 30px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        .btn-danger:hover {
            transform: scale(1.04);
            box-shadow: 0 0 30px rgba(239, 68, 68, 0.25);
        }

        /* ===== Tables ===== */
        .table-dark {
            background: rgba(18, 18, 26, 0.4);
            border: 1px solid rgba(0, 255, 136, 0.04);
            border-radius: 12px;
            overflow: hidden;
            width: 100%;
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
            text-align: left;
        }
        .table-dark td {
            padding: 10px 14px;
            border-bottom: 1px solid rgba(0, 255, 136, 0.04);
            color: #e8e8f0;
            font-size: 0.85rem;
        }
        .table-dark tr:hover td {
            background: rgba(0, 255, 136, 0.02);
        }

        /* ===== Inputs ===== */
        .input-dark {
            background: rgba(18, 18, 26, 0.6);
            border: 1px solid rgba(0, 255, 136, 0.06);
            border-radius: 10px;
            padding: 8px 14px;
            color: #e8e8f0;
            transition: all 0.3s;
            width: 100%;
            font-size: 0.85rem;
        }
        .input-dark:focus {
            outline: none;
            border-color: #00ff88;
            box-shadow: 0 0 15px rgba(0, 255, 136, 0.08);
        }
        .input-dark::placeholder {
            color: #4a5568;
        }

        /* ===== Alerts ===== */
        .alert-success {
            background: rgba(0,255,136,0.08);
            border: 1px solid rgba(0,255,136,0.15);
            color: #00ff88;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
        }
        .alert-error {
            background: rgba(239,68,68,0.08);
            border: 1px solid rgba(239,68,68,0.15);
            color: #f87171;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
        }
        .alert-warning {
            background: rgba(245,158,11,0.08);
            border: 1px solid rgba(245,158,11,0.15);
            color: #fbbf24;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        /* ===== Responsive ===== */
        @media (max-width: 768px) {
            .sidebar {
                width: 60px;
                padding: 12px 8px;
            }
            .sidebar .logo {
                font-size: 1rem;
            }
            .sidebar .logo-sub {
                display: none;
            }
            .sidebar a span {
                display: none;
            }
            .sidebar a {
                justify-content: center;
                padding: 10px;
            }
            .sidebar a i {
                font-size: 1.1rem;
                width: auto;
            }
            .main-content {
                margin-left: 60px;
            }
            .cyber-nav .page-title {
                font-size: 1rem;
            }
            .content-area {
                padding: 12px;
            }
            .stats-card .num {
                font-size: 1.3rem;
            }
        }
        @media (max-width: 480px) {
            .sidebar {
                width: 50px;
                padding: 8px 4px;
            }
            .sidebar .logo {
                font-size: 0.8rem;
            }
            .sidebar a {
                padding: 8px;
            }
            .main-content {
                margin-left: 50px;
            }
            .cyber-nav {
                padding: 8px 12px;
                flex-wrap: wrap;
                gap: 8px;
            }
            .cyber-nav .page-title {
                font-size: 0.85rem;
            }
            .cyber-nav .user-info .name {
                font-size: 0.7rem;
            }
            .content-area {
                padding: 8px;
            }
        }
    </style>
</head>
<body>

    <!-- ===== Sidebar ===== -->
    <div class="sidebar">
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="logo">🛡️ CyberHub</a>
        <div class="logo-sub">Admin Panel</div>

        <nav>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="<?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>
            <a href="<?php echo e(route('admin.roles.index')); ?>" class="<?php echo e(request()->routeIs('admin.roles.*') ? 'active' : ''); ?>">
                <i class="fas fa-key"></i>
                <span>Roles</span>
            </a>
            <a href="<?php echo e(route('admin.sections')); ?>" class="<?php echo e(request()->routeIs('admin.sections') ? 'active' : ''); ?>">
                <i class="fas fa-layer-group"></i>
                <span>Sections</span>
            </a>
            <a href="<?php echo e(route('admin.email.index')); ?>" class="<?php echo e(request()->routeIs('admin.email.*') ? 'active' : ''); ?>">
                <i class="fas fa-envelope"></i>
                <span>Send Emails</span>
            </a>
            <a href="<?php echo e(route('admin.settings')); ?>" class="<?php echo e(request()->routeIs('admin.settings') ? 'active' : ''); ?>">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
            <a href="<?php echo e(route('admin.notifications')); ?>" class="<?php echo e(request()->routeIs('admin.notifications') ? 'active' : ''); ?>">
                <i class="fas fa-bell"></i>
                <span>Notifications</span>
            </a>

            <div class="divider"></div>

            <a href="<?php echo e(route('dashboard')); ?>">
                <i class="fas fa-home"></i>
                <span>Back to Site</span>
            </a>
        </nav>
    </div>

    <!-- ===== Main Content ===== -->
    <div class="main-content">

        <!-- ===== Navbar ===== -->
        <div class="cyber-nav">
            <h1 class="page-title"><?php echo $__env->yieldContent('page_title', 'Admin Panel'); ?></h1>
            <div class="user-info">
                <?php if(auth()->guard()->check()): ?>
                    <span class="name"><i class="fas fa-user-circle"></i> <?php echo e(Auth::user()->name); ?></span>
                    <span class="badge">Admin</span>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- ===== Content ===== -->
        <div class="content-area">

            <?php if(session('success')): ?>
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <?php if(session('warning')): ?>
                <div class="alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo e(session('warning')); ?>

                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>

        </div>
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\hash-encrypt-app\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>