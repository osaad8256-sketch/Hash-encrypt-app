<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Password;
use App\Models\SharedFile;
use App\Models\BreachCheck;
use App\Models\AuditLog;
use App\Models\ShortLink;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminDashboardController extends Controller
{
    public function index()
    {
        if (!auth()->user()->is_admin) {
            abort(403, 'ليس لديك صلاحية للدخول إلى لوحة التحكم');
        }

        $stats = [
            'users' => User::count(),
            'active_users' => $this->getActiveUsersCount(),
            'passwords' => Password::count(),
            'files' => SharedFile::count(),
            'breaches' => BreachCheck::count(),
            'admins' => $this->getAdminsCount(),
            'short_links' => ShortLink::count(),
            'short_clicks' => ShortLink::sum('clicks'),
        ];

        $fileStats = [
            'total_files' => SharedFile::count(),
            'total_downloads' => SharedFile::sum('downloads_count'),
            'total_views' => SharedFile::sum('views_count'),
            'active_files' => SharedFile::where('status', 'active')->count(),
            'expired_files' => SharedFile::where('status', 'expired')->count(),
        ];

        $recentUsers = User::orderBy('created_at', 'desc')->take(5)->get();
        $recentLinks = ShortLink::with('user')->orderBy('created_at', 'desc')->take(5)->get();
        $recentActivity = AuditLog::with('user')->orderBy('created_at', 'desc')->take(10)->get();
        $additionalStats = $this->getAdditionalStats();

        return view('admin.dashboard', compact(
            'stats',
            'recentUsers',
            'recentActivity',
            'additionalStats',
            'recentLinks',
            'fileStats'
        ));
    }

    private function getActiveUsersCount()
    {
        try {
            return User::where('is_active', true)->count();
        } catch (\Exception $e) {
            return User::count();
        }
    }

    private function getAdminsCount()
    {
        try {
            return User::where('is_admin', true)->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getAdditionalStats()
    {
        $totalPasswords = Password::count();
        $weakPasswords = Password::where('strength_score', '<', 40)->count();
        $strongPasswords = Password::where('strength_score', '>=', 80)->count();

        $totalFiles = SharedFile::count();
        $activeFiles = SharedFile::where('status', 'active')->count();
        $expiredFiles = SharedFile::where('status', 'expired')->count();

        $totalLinks = ShortLink::count();
        $activeLinks = ShortLink::where('is_active', true)->count();
        $totalClicks = ShortLink::sum('clicks');

        return [
            'total_passwords' => $totalPasswords,
            'weak_passwords' => $weakPasswords,
            'strong_passwords' => $strongPasswords,
            'total_files' => $totalFiles,
            'active_files' => $activeFiles,
            'expired_files' => $expiredFiles,
            'total_links' => $totalLinks,
            'active_links' => $activeLinks,
            'total_clicks' => $totalClicks,
            'password_weak_percent' => $totalPasswords > 0 ? round(($weakPasswords / $totalPasswords) * 100) : 0,
            'file_active_percent' => $totalFiles > 0 ? round(($activeFiles / $totalFiles) * 100) : 0,
        ];
    }

    // ===== API: Live Stats =====
    public function getLiveStats()
    {
        if (!auth()->user()->is_admin) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json([
            'users' => User::count(),
            'active_users' => $this->getActiveUsersCount(),
            'passwords' => Password::count(),
            'files' => SharedFile::count(),
            'breaches' => BreachCheck::count(),
            'admins' => $this->getAdminsCount(),
            'short_links' => ShortLink::count(),
            'short_clicks' => ShortLink::sum('clicks'),
            'total_downloads' => SharedFile::sum('downloads_count'),
            'total_views' => SharedFile::sum('views_count'),
            'active_files' => SharedFile::where('status', 'active')->count(),
            'expired_files' => SharedFile::where('status', 'expired')->count(),
        ]);
    }

    // ===== API: Chart Data =====
    public function getChartData()
    {
        if (!auth()->user()->is_admin) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $usersData = [];
        $filesData = [];
        $activeUsersData = [];
        $labels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('Y-m-d');
            $usersData[] = User::whereDate('created_at', $date->toDateString())->count();
            $filesData[] = SharedFile::whereDate('created_at', $date->toDateString())->count();
            $activeUsersData[] = User::whereDate('last_login_at', $date->toDateString())->count();
        }

        return response()->json([
            'labels' => $labels,
            'users' => $usersData,
            'files' => $filesData,
            'active_users' => $activeUsersData,
        ]);
    }

    // ===== Export PDF =====
    public function exportPDF()
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        // ===== جمع الإحصائيات =====
        $stats = [
            'users' => User::count(),
            'active_users' => $this->getActiveUsersCount(),
            'passwords' => Password::count(),
            'files' => SharedFile::count(),
            'breaches' => BreachCheck::count(),
            'admins' => $this->getAdminsCount(),
            'short_links' => ShortLink::count(),
            'short_clicks' => ShortLink::sum('clicks'),
            'total_downloads' => SharedFile::sum('downloads_count'),
            'total_views' => SharedFile::sum('views_count'),
            'active_files' => SharedFile::where('status', 'active')->count(),
            'expired_files' => SharedFile::where('status', 'expired')->count(),
            'generated_at' => now()->format('Y-m-d H:i:s'),
        ];

        // ===== آخر المستخدمين =====
        $recentUsers = User::orderBy('created_at', 'desc')->take(10)->get();

        // ===== آخر النشاطات =====
        $recentActivity = AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // ===== توليد PDF =====
        $pdf = Pdf::loadView('admin.export.pdf', compact('stats', 'recentUsers', 'recentActivity'));

        return $pdf->download('CyberHub_Report_' . date('Y-m-d') . '.pdf');
    }
}
