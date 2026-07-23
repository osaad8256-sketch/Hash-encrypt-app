<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberHub Report</title>
    <style>
        /* ===== Reset & Base ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', 'Arial', 'Helvetica', sans-serif;
            background: #ffffff;
            color: #1a1a2e;
            padding: 30px;
            direction: ltr;
        }

        /* ===== Header ===== */
        .header {
            text-align: center;
            border-bottom: 3px solid #00ff88;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 32px;
            font-weight: 900;
            color: #0a0a0f;
            letter-spacing: -1px;
        }

        .header h1 span {
            color: #00cc66;
        }

        .header .subtitle {
            color: #666;
            font-size: 14px;
            margin-top: 4px;
        }

        .header .date {
            color: #999;
            font-size: 12px;
            margin-top: 2px;
        }

        .badge {
            display: inline-block;
            background: #00ff88;
            color: #0a0a0f;
            padding: 2px 14px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ===== Stats Grid ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 25px;
        }

        .stat-box {
            background: #f5f7fc;
            border-radius: 10px;
            padding: 16px 12px;
            text-align: center;
            border-left: 3px solid #00ff88;
        }

        .stat-box .num {
            font-size: 26px;
            font-weight: 800;
            color: #00cc66;
        }

        .stat-box .label {
            font-size: 11px;
            color: #666;
            margin-top: 2px;
            font-weight: 500;
        }

        /* ===== Section ===== */
        .section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #0a0a0f;
            border-bottom: 2px solid #00ff88;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }

        /* ===== Table ===== */
        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        table thead {
            background: #0a0a0f;
            color: #ffffff;
        }

        table thead th {
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        table tbody td {
            padding: 9px 12px;
            border-bottom: 1px solid #eef0f5;
            color: #1a1a2e;
        }

        table tbody tr:hover {
            background: #f8faff;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .status-badge.green {
            background: #d4edda;
            color: #155724;
        }

        .status-badge.red {
            background: #f8d7da;
            color: #721c24;
        }

        .status-badge.blue {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-badge.yellow {
            background: #fff3cd;
            color: #856404;
        }

        /* ===== Footer ===== */
        .footer {
            text-align: center;
            border-top: 2px solid #eef0f5;
            padding-top: 18px;
            margin-top: 25px;
            font-size: 11px;
            color: #999;
        }

        .footer .highlight {
            color: #00cc66;
            font-weight: 700;
        }

        .footer .security-badges {
            margin-top: 4px;
            font-size: 10px;
            color: #aaa;
        }

        .footer .security-badges span {
            margin: 0 6px;
        }

        /* ===== Responsive ===== */
        @media (max-width: 600px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>

    <!-- ========================================== -->
    <!-- HEADER -->
    <!-- ========================================== -->
    <div class="header">
        <h1>🛡️ <span>CyberHub</span></h1>
        <div class="subtitle">All-in-One Cybersecurity Platform — Complete System Report</div>
        <div class="date">📅 Generated: {{ $stats['generated_at'] ?? now()->format('Y-m-d H:i:s') }}</div>
        <div style="margin-top: 6px;">
            <span class="badge">🔒 Secure Report</span>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- STATISTICS -->
    <!-- ========================================== -->
    <div class="section">
        <div class="section-title">📊 System Overview</div>
        <div class="stats-grid">
            <div class="stat-box">
                <div class="num">{{ $stats['users'] ?? 0 }}</div>
                <div class="label">👥 Total Users</div>
            </div>
            <div class="stat-box">
                <div class="num">{{ $stats['active_users'] ?? 0 }}</div>
                <div class="label">✅ Active Users</div>
            </div>
            <div class="stat-box">
                <div class="num">{{ $stats['admins'] ?? 0 }}</div>
                <div class="label">🛡️ Admins</div>
            </div>
            <div class="stat-box">
                <div class="num">{{ $stats['passwords'] ?? 0 }}</div>
                <div class="label">🔐 Passwords Stored</div>
            </div>
            <div class="stat-box">
                <div class="num">{{ $stats['files'] ?? 0 }}</div>
                <div class="label">📤 Files Shared</div>
            </div>
            <div class="stat-box">
                <div class="num">{{ $stats['breaches'] ?? 0 }}</div>
                <div class="label">🔍 Breach Checks</div>
            </div>
            <div class="stat-box">
                <div class="num">{{ $stats['short_links'] ?? 0 }}</div>
                <div class="label">🔗 Short Links</div>
            </div>
            <div class="stat-box">
                <div class="num">{{ $stats['short_clicks'] ?? 0 }}</div>
                <div class="label">👆 Total Clicks</div>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- FILE STATISTICS -->
    <!-- ========================================== -->
    <div class="section">
        <div class="section-title">📤 File Statistics</div>
        <div class="stats-grid" style="grid-template-columns: repeat(5, 1fr);">
            <div class="stat-box" style="border-left-color: #00ff88;">
                <div class="num">{{ $stats['files'] ?? 0 }}</div>
                <div class="label">Total Files</div>
            </div>
            <div class="stat-box" style="border-left-color: #34d399;">
                <div class="num">{{ $stats['active_files'] ?? 0 }}</div>
                <div class="label">🟢 Active</div>
            </div>
            <div class="stat-box" style="border-left-color: #f87171;">
                <div class="num">{{ $stats['expired_files'] ?? 0 }}</div>
                <div class="label">🔴 Expired</div>
            </div>
            <div class="stat-box" style="border-left-color: #60a5fa;">
                <div class="num">{{ $stats['total_downloads'] ?? 0 }}</div>
                <div class="label">📥 Downloads</div>
            </div>
            <div class="stat-box" style="border-left-color: #fbbf24;">
                <div class="num">{{ $stats['total_views'] ?? 0 }}</div>
                <div class="label">👁️ Views</div>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- RECENT USERS -->
    <!-- ========================================== -->
    <div class="section">
        <div class="section-title">👥 Recent Users</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Joined</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentUsers ?? [] as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at ? $user->created_at->format('Y-m-d') : 'N/A' }}</td>
                        <td>
                            @if($user->is_active)
                                <span class="status-badge green">✅ Active</span>
                            @else
                                <span class="status-badge red">❌ Inactive</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #999; padding: 20px;">
                            No users registered yet
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- RECENT ACTIVITY -->
    <!-- ========================================== -->
    <div class="section">
        <div class="section-title">📋 Recent Activity</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>User</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentActivity ?? [] as $activity)
                    <tr>
                        <td>{{ $activity->action ?? 'Unknown action' }}</td>
                        <td>{{ $activity->user->name ?? 'System' }}</td>
                        <td>
                            @if($activity->created_at instanceof \Carbon\Carbon)
                                {{ $activity->created_at->format('Y-m-d H:i:s') }}
                            @else
                                {{ $activity->created_at ?? 'N/A' }}
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: #999; padding: 20px;">
                            No activity recorded yet
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- FOOTER -->
    <!-- ========================================== -->
    <div class="footer">
        <p>© 2026 <span class="highlight">CyberHub</span> — All-in-One Cybersecurity Platform</p>
        <div class="security-badges">
            <span>🔒 Argon2id</span>
            <span>·</span>
            <span>AES-256-GCM</span>
            <span>·</span>
            <span>TLS 1.3</span>
            <span>·</span>
            <span>🔐 End-to-End Encryption</span>
        </div>
        <p style="margin-top: 4px; font-size: 9px; color: #ccc;">
            This report is automatically generated by CyberHub. All data is encrypted and secure.
        </p>
    </div>

</body>
</html>
