@extends('admin.layouts.app')

@section('title', 'بيانات المستخدم - لوحة التحكم')
@section('page_title', '👤 بيانات المستخدم: ' . $user->name)

@section('content')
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

    .profile-avatar-lg {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #00ff88;
        box-shadow: 0 0 40px rgba(0, 255, 136, 0.15);
    }
    [data-theme="light"] .profile-avatar-lg {
        border-color: #4299e1;
        box-shadow: 0 0 40px rgba(66, 153, 225, 0.15);
    }

    .profile-avatar-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00ff88, #00cc66);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        font-weight: 700;
        color: #0a0a0f;
        border: 3px solid #00ff88;
        box-shadow: 0 0 40px rgba(0, 255, 136, 0.15);
    }
    [data-theme="light"] .profile-avatar-placeholder {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: #fff;
        border-color: #4299e1;
        box-shadow: 0 0 40px rgba(66, 153, 225, 0.15);
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 16px;
        border-bottom: 1px solid rgba(0, 255, 136, 0.04);
    }
    .info-row:last-child {
        border-bottom: none;
    }
    [data-theme="light"] .info-row {
        border-bottom-color: rgba(0, 0, 0, 0.04);
    }
    .info-row .label {
        color: #8892a0;
        font-weight: 500;
    }
    .info-row .value {
        color: #e8e8f0;
        font-weight: 600;
    }
    [data-theme="light"] .info-row .value {
        color: #2d3748;
    }

    .stat-mini {
        background: rgba(18, 18, 26, 0.6);
        border: 1px solid rgba(0, 255, 136, 0.04);
        border-radius: 12px;
        padding: 12px 16px;
        text-align: center;
        transition: all 0.3s;
    }
    .stat-mini:hover {
        border-color: rgba(0, 255, 136, 0.12);
        transform: translateY(-2px);
    }
    [data-theme="light"] .stat-mini {
        background: rgba(255, 255, 255, 0.5);
    }
    .stat-mini .num {
        font-size: 1.5rem;
        font-weight: 700;
        color: #00ff88;
    }
    [data-theme="light"] .stat-mini .num {
        color: #3182ce;
    }
    .stat-mini .label {
        font-size: 0.75rem;
        color: #8892a0;
    }
</style>

<div class="max-w-4xl mx-auto">
    <!-- ===== زر الرجوع ===== -->
    <div class="mb-4">
        <a href="{{ route('admin.users.index') }}" class="text-[#8892a0] hover:text-[#00ff88] transition">
            <i class="fas fa-arrow-right ml-1"></i>
            العودة لقائمة المستخدمين
        </a>
    </div>

    <div class="soft-card fade-up">
        <!-- ===== صورة الملف الشخصي ===== -->
        <div class="text-center mb-6">
            @if($user->avatar)
                <img src="{{ asset('storage/avatars/' . $user->avatar) }}"
                     alt="{{ $user->name }}"
                     class="profile-avatar-lg mx-auto">
            @else
                <div class="profile-avatar-placeholder mx-auto">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
            @endif

            <h2 class="text-2xl font-bold text-[#e8e8f0] mt-3">{{ $user->name }}</h2>
            <p class="text-[#8892a0] text-sm">{{ $user->email }}</p>

            <div class="mt-3 flex justify-center gap-2 flex-wrap">
                @if($user->is_active)
                    <span class="px-3 py-1 bg-green-500/20 text-green-400 rounded-full text-xs font-semibold">🟢 نشط</span>
                @else
                    <span class="px-3 py-1 bg-red-500/20 text-red-400 rounded-full text-xs font-semibold">🔴 غير نشط</span>
                @endif

                @if($user->is_admin)
                    <span class="px-3 py-1 bg-[#00ff88]/20 text-[#00ff88] rounded-full text-xs font-semibold border border-[#00ff88]/30">👑 مدير</span>
                @endif

                @if($user->isBanned())
                    <span class="px-3 py-1 bg-red-500/20 text-red-400 rounded-full text-xs font-semibold">🚫 محظور</span>
                @endif
            </div>
        </div>

        <!-- ===== الإحصائيات ===== -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
            <div class="stat-mini">
                <div class="num">{{ $stats['total_passwords'] }}</div>
                <div class="label">🔐 كلمات مرور</div>
            </div>
            <div class="stat-mini">
                <div class="num">{{ $stats['total_files'] }}</div>
                <div class="label">📤 ملفات</div>
            </div>
            <div class="stat-mini">
                <div class="num">{{ $stats['total_breaches'] }}</div>
                <div class="label">🔍 فحوصات</div>
            </div>
            <div class="stat-mini">
                <div class="num">{{ $stats['total_downloads'] }}</div>
                <div class="label">📥 تحميلات</div>
            </div>
            <div class="stat-mini">
                <div class="num">{{ $stats['total_views'] }}</div>
                <div class="label">👁️ مشاهدات</div>
            </div>
        </div>

        <!-- ===== معلومات المستخدم ===== -->
        <div class="bg-[#0a0a0f] rounded-xl border border-[#1a1a2e] overflow-hidden">
            <div class="info-row">
                <span class="label"><i class="fas fa-user ml-2"></i> الاسم</span>
                <span class="value">{{ $user->name }}</span>
            </div>
            <div class="info-row">
                <span class="label"><i class="fas fa-envelope ml-2"></i> البريد الإلكتروني</span>
                <span class="value">{{ $user->email }}</span>
            </div>
            @if($user->phone)
            <div class="info-row">
                <span class="label"><i class="fas fa-phone ml-2"></i> رقم الهاتف</span>
                <span class="value">{{ $user->phone }}</span>
            </div>
            @endif
            @if($user->bio)
            <div class="info-row">
                <span class="label"><i class="fas fa-info-circle ml-2"></i> نبذة تعريفية</span>
                <span class="value">{{ $user->bio }}</span>
            </div>
            @endif
            <div class="info-row">
                <span class="label"><i class="fas fa-calendar-alt ml-2"></i> تاريخ التسجيل</span>
                <span class="value">{{ $user->created_at->format('Y-m-d H:i:s') }}</span>
            </div>
            @if($user->last_login_at)
            <div class="info-row">
                <span class="label"><i class="fas fa-clock ml-2"></i> آخر دخول</span>
                <span class="value">
                    @if($user->last_login_at instanceof \Carbon\Carbon)
                        {{ $user->last_login_at->diffForHumans() }}
                    @else
                        {{ $user->last_login_at }}
                    @endif
                </span>
            </div>
            @endif
            <div class="info-row">
                <span class="label"><i class="fas fa-shield-alt ml-2"></i> الحالة</span>
                <span class="value">
                    @if($user->isBanned())
                        <span class="text-red-400">🚫 محظور حتى {{ $user->banned_until->format('Y-m-d') }}</span>
                    @elseif($user->is_active)
                        <span class="text-green-400">✅ نشط</span>
                    @else
                        <span class="text-gray-400">⏸️ غير نشط</span>
                    @endif
                </span>
            </div>
            <div class="info-row">
                <span class="label"><i class="fas fa-key ml-2"></i> الدور</span>
                <span class="value">
                    @if($user->is_admin)
                        <span class="text-[#00ff88] font-bold">👑 مدير النظام</span>
                    @else
                        @foreach($user->roles as $role)
                            <span class="bg-[#1a1a2e] text-[#8892a0] px-2 py-1 rounded text-xs font-medium">{{ $role->display_name }}</span>
                        @endforeach
                        @if($user->roles->count() == 0)
                            <span class="text-[#8892a0] text-sm">بدون دور</span>
                        @endif
                    @endif
                </span>
            </div>
            <div class="info-row">
                <span class="label"><i class="fas fa-lock ml-2"></i> الصلاحيات</span>
                <span class="value">
                    @if($user->is_admin)
                        <span class="text-[#00ff88] text-sm">✅ جميع الصلاحيات</span>
                    @else
                        @if($user->permissions->count() > 0)
                            <div class="flex flex-wrap gap-1">
                                @foreach($user->permissions as $permission)
                                    <span class="bg-[#00ff88]/10 text-[#00ff88] px-2 py-0.5 rounded text-xs">{{ $permission->display_name }}</span>
                                @endforeach
                            </div>
                        @else
                            <span class="text-[#8892a0] text-sm">لا توجد صلاحيات مباشرة</span>
                        @endif
                    @endif
                </span>
            </div>
            <div class="info-row">
                <span class="label"><i class="fas fa-ip ml-2"></i> عنوان IP</span>
                <span class="value">{{ $user->ip_address ?? 'غير معروف' }}</span>
            </div>
        </div>

        <!-- ===== أزرار الإجراءات ===== -->
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('admin.users.edit', $user->id) }}"
               class="btn-primary inline-flex items-center text-sm">
                <i class="fas fa-edit ml-2"></i>
                تعديل المستخدم
            </a>

            @if(!$user->is_admin)
                @if($user->isBanned())
                    <form action="{{ route('admin.users.unban', $user->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition text-sm inline-flex items-center">
                            <i class="fas fa-check-circle ml-2"></i>
                            إلغاء الحظر
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.users.ban', $user->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold py-2 px-4 rounded-lg transition text-sm inline-flex items-center">
                            <i class="fas fa-ban ml-2"></i>
                            حظر المستخدم
                        </button>
                    </form>
                @endif

                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition text-sm inline-flex items-center"
                            onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">
                        <i class="fas fa-trash-alt ml-2"></i>
                        حذف المستخدم
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
