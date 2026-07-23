@extends('admin.layouts.app')

@section('title', 'المستخدمين - لوحة التحكم')
@section('page_title', '👥 إدارة المستخدمين')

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
</style>

<div class="soft-card fade-up">
    <div class="flex flex-wrap justify-between items-center mb-4 gap-2">
        <h3 class="font-bold text-[#e8e8f0] text-lg">قائمة المستخدمين</h3>
        <span class="text-sm text-[#8892a0]">إجمالي: {{ $users->total() }}</span>
    </div>

    <!-- ===== البحث والفلترة ===== -->
    <div class="mb-4">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="🔍 بحث بالاسم أو البريد..."
                   class="input-dark flex-1 min-w-[200px]">
            <select name="status" class="input-dark w-auto">
                <option value="">جميع الحالات</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>🟢 نشط</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>🔴 غير نشط</option>
                <option value="banned" {{ request('status') == 'banned' ? 'selected' : '' }}>🚫 محظور</option>
            </select>
            <button type="submit" class="btn-primary text-sm py-2 px-4">
                <i class="fas fa-search ml-1"></i> بحث
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.users.index') }}" class="bg-[#1a1a2e] hover:bg-[#2a2a44] text-[#8892a0] px-4 py-2 rounded-lg transition text-sm flex items-center">
                    <i class="fas fa-times ml-1"></i> إلغاء
                </a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto table-dark">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">#</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">المستخدم</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">البريد</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الدور / الصلاحيات</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الحالة</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">تاريخ التسجيل</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td class="px-4 py-2 text-sm text-[#8892a0]">{{ $user->id }}</td>
                    <td class="px-4 py-2">
                        <div class="flex items-center gap-2">
                            @if($user->avatar)
                                <img src="{{ asset('storage/avatars/' . $user->avatar) }}"
                                     alt="{{ $user->name }}"
                                     class="w-8 h-8 rounded-full object-cover border border-[#00ff88]">
                            @else
                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-[#00ff88] to-[#00cc66] flex items-center justify-center text-[#0a0a0f] font-bold text-xs">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                            <span class="font-medium text-[#e8e8f0]">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-2 text-sm text-[#8892a0]">{{ $user->email }}</td>
                    <td class="px-4 py-2">
                        @if($user->is_admin)
                            <span class="bg-[#00ff88]/20 text-[#00ff88] px-2 py-1 rounded text-xs font-bold border border-[#00ff88]/30">👑 مدير</span>
                        @else
                            @foreach($user->roles as $role)
                                <span class="bg-[#1a1a2e] text-[#8892a0] px-2 py-1 rounded text-xs font-medium">{{ $role->display_name }}</span>
                            @endforeach
                            @if($user->permissions->count() > 0)
                                <span class="bg-[#00ff88]/10 text-[#00ff88] px-2 py-1 rounded text-xs font-medium">+{{ $user->permissions->count() }} صلاحيات</span>
                            @endif
                        @endif
                    </td>
                    <td class="px-4 py-2">
                        @if($user->isBanned())
                            <span class="bg-red-500/20 text-red-400 px-2 py-1 rounded text-xs font-medium">🚫 محظور</span>
                        @elseif($user->is_active)
                            <span class="bg-green-500/20 text-green-400 px-2 py-1 rounded text-xs font-medium">🟢 نشط</span>
                        @else
                            <span class="bg-gray-500/20 text-gray-400 px-2 py-1 rounded text-xs font-medium">⚪ غير نشط</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 text-sm text-[#8892a0]">
                        {{ $user->created_at->format('Y-m-d') }}
                    </td>
                    <td class="px-4 py-2">
                        <div class="flex items-center gap-2">
                            <!-- ===== زر عرض البيانات ===== -->
                            <a href="{{ route('admin.users.show', $user->id) }}"
                               class="text-blue-400 hover:text-blue-300 transition" title="عرض البيانات">
                                <i class="fas fa-eye"></i>
                            </a>

                            <a href="{{ route('admin.users.edit', $user->id) }}"
                               class="text-[#00ff88] hover:text-[#00cc66] transition" title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>

                            @if(!$user->is_admin)
                                @if($user->isBanned())
                                    <form action="{{ route('admin.users.unban', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-green-400 hover:text-green-300 transition" title="إلغاء الحظر">
                                            <i class="fas fa-check-circle"></i>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.users.ban', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-yellow-400 hover:text-yellow-300 transition" title="حظر المستخدم">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition"
                                            onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')" title="حذف">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @else
                                <span class="text-[#4a5568] text-xs">(مدير)</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-8 text-[#8892a0]">
                        <i class="fas fa-users text-4xl block mb-2 text-[#4a5568]"></i>
                        لا يوجد مستخدمين
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
