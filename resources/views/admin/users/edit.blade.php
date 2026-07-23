@extends('admin.layouts.app')

@section('title', 'تعديل مستخدم')
@section('page_title', '✏️ تعديل مستخدم: ' . $user->name)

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

<div class="soft-card max-w-2xl mx-auto fade-up">
    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <!-- ===== الاسم ===== -->
        <div class="mb-4">
            <label class="block font-bold text-[#e8e8f0] mb-2">👤 الاسم <span class="text-red-500">*</span></label>
            <input type="text" name="name" required value="{{ old('name', $user->name) }}"
                   class="input-dark">
        </div>

        <!-- ===== البريد الإلكتروني ===== -->
        <div class="mb-4">
            <label class="block font-bold text-[#e8e8f0] mb-2">📧 البريد الإلكتروني <span class="text-red-500">*</span></label>
            <input type="email" name="email" required value="{{ old('email', $user->email) }}"
                   class="input-dark">
        </div>

        <!-- ===== ✅ صلاحية المدير ===== -->
        <div class="mb-4 p-4 bg-[#00ff88]/5 rounded-lg border border-[#00ff88]/20">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_admin" value="1" 
                       {{ $user->is_admin ? 'checked' : '' }}
                       class="w-5 h-5 text-[#00ff88] rounded focus:ring-[#00ff88]">
                <span class="font-bold text-[#00ff88]">
                    <i class="fas fa-crown ml-2"></i>
                    مدير النظام (Admin)
                </span>
            </label>
            <p class="text-sm text-[#8892a0] mt-1 mr-7">✅ لديه صلاحية كاملة على جميع أقسام الموقع</p>
        </div>

        <!-- ===== الدور ===== -->
        @if(!$user->is_admin)
        <div class="mb-4">
            <label class="block font-bold text-[#e8e8f0] mb-2">🔑 الدور</label>
            <select name="role" class="input-dark">
                <option value="">بدون دور</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" 
                        {{ $user->roles->contains($role->id) ? 'selected' : '' }}>
                        {{ $role->display_name }}
                    </option>
                @endforeach
            </select>
            <p class="text-sm text-[#8892a0] mt-1">الدور يحدد صلاحيات المستخدم</p>
        </div>
        @endif

        <!-- ===== الصلاحيات المباشرة ===== -->
        @if(!$user->is_admin)
        <div class="mb-4 p-4 bg-[#1a1a2e] rounded-lg border border-[#1a1a2e]">
            <label class="block font-bold mb-3 text-[#00ff88]">
                <i class="fas fa-shield-alt ml-2"></i>
                الصلاحيات المباشرة
            </label>
            <div class="grid grid-cols-2 gap-2">
                @foreach($permissions as $permission)
                <label class="flex items-center gap-2 p-2 border border-[#1a1a2e] rounded hover:bg-[#1a1a2e] cursor-pointer transition">
                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                        {{ $user->permissions->contains($permission->id) ? 'checked' : '' }}
                        class="text-[#00ff88] rounded focus:ring-[#00ff88]">
                    <span class="text-sm text-[#e8e8f0]">{{ $permission->display_name }}</span>
                </label>
                @endforeach
            </div>
            <p class="text-sm text-[#8892a0] mt-2">هذه الصلاحيات تضاف بجانب صلاحيات الدور</p>
        </div>
        @endif

        <!-- ===== حالة المستخدم ===== -->
        <div class="mb-4 p-4 bg-[#1a1a2e] rounded-lg border border-[#1a1a2e]">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" 
                       {{ $user->is_active ? 'checked' : '' }}
                       class="w-5 h-5 text-[#00ff88] rounded focus:ring-[#00ff88]">
                <span class="font-bold text-[#e8e8f0]">✅ نشط</span>
            </label>
            <p class="text-sm text-[#8892a0] mt-1 mr-7">إذا كان غير نشط، لن يستطيع المستخدم تسجيل الدخول</p>
        </div>

        <!-- ===== معلومات إضافية ===== -->
        <div class="mb-4 p-4 bg-yellow-500/10 rounded-lg border border-yellow-500/20">
            <h4 class="font-bold text-yellow-400 mb-2">ℹ️ معلومات المستخدم</h4>
            <div class="text-sm text-yellow-300 space-y-1">
                <p><strong>تاريخ التسجيل:</strong> {{ $user->created_at->format('Y-m-d H:i') }}</p>
                @if($user->last_login_at)
                    <p><strong>آخر تسجيل دخول:</strong> {{ $user->last_login_at->diffForHumans() }}</p>
                @endif
                @if($user->isBanned())
                    <p class="text-red-400"><strong>⚠️ محظور حتى:</strong> {{ $user->banned_until->format('Y-m-d') }}</p>
                @endif
            </div>
        </div>

        <button type="submit" class="w-full btn-primary text-center text-lg">
            <i class="fas fa-save ml-2"></i> تحديث المستخدم
        </button>
    </form>
</div>
@endsection