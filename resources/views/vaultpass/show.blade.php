@extends('layouts.app')

@section('title', 'عرض كلمة المرور - VaultPass')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="flex items-center mb-6">
            <a href="{{ route('vaultpass.index') }}" class="text-indigo-600 hover:text-indigo-900">
                <i class="fas fa-arrow-right text-xl ml-2"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mr-3">🔐 عرض كلمة المرور</h1>
        </div>

        <div class="space-y-4">
            <!-- الموقع -->
            <div class="p-4 bg-gray-50 rounded-lg">
                <div class="text-sm text-gray-500">🌐 الموقع</div>
                <div class="font-bold text-lg">{{ $password->website_name }}</div>
                @if($password->website_url)
                    <a href="{{ $password->website_url }}" target="_blank" 
                       class="text-indigo-600 hover:underline text-sm">
                        {{ $password->website_url }}
                    </a>
                @endif
            </div>

            <!-- اسم المستخدم -->
            <div class="p-4 bg-gray-50 rounded-lg">
                <div class="text-sm text-gray-500">👤 اسم المستخدم</div>
                <div class="font-bold text-lg">{{ $password->username }}</div>
            </div>

            <!-- كلمة المرور -->
            <div class="p-4 bg-gray-50 rounded-lg">
                <div class="text-sm text-gray-500">🔑 كلمة المرور</div>
                <div class="font-mono text-lg bg-white p-2 rounded border break-all" id="password-text">
                    {{ $password->decrypted_password ?? '••••••••' }}
                </div>
                <button onclick="copyPassword()" 
                        class="mt-2 bg-gray-200 hover:bg-gray-300 text-gray-800 py-1 px-4 rounded text-sm transition">
                    <i class="fas fa-copy ml-1"></i> نسخ
                </button>
            </div>

            <!-- القوة -->
            <div class="p-4 bg-gray-50 rounded-lg">
                <div class="text-sm text-gray-500">📊 قوة كلمة المرور</div>
                @php
                    $score = $password->strength_score;
                    $color = $score >= 80 ? 'green' : ($score >= 60 ? 'blue' : ($score >= 40 ? 'orange' : 'red'));
                    $label = $score >= 80 ? 'قوية' : ($score >= 60 ? 'جيدة' : ($score >= 40 ? 'متوسطة' : 'ضعيفة'));
                @endphp
                <div class="flex items-center gap-3 mt-1">
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="h-3 rounded-full" 
                             style="width: {{ $score }}%; background-color: {{ $color === 'green' ? '#22c55e' : ($color === 'blue' ? '#3b82f6' : ($color === 'orange' ? '#f59e0b' : '#ef4444')) }}">
                        </div>
                    </div>
                    <span class="text-sm font-bold" style="color: {{ $color === 'green' ? '#22c55e' : ($color === 'blue' ? '#3b82f6' : ($color === 'orange' ? '#f59e0b' : '#ef4444')) }}">
                        {{ $label }} ({{ $score }}%)
                    </span>
                </div>
            </div>

            <!-- التصنيف -->
            <div class="p-4 bg-gray-50 rounded-lg">
                <div class="text-sm text-gray-500">📂 التصنيف</div>
                <div class="font-bold">{{ $password->category }}</div>
            </div>

            <!-- الملاحظات -->
            @if($password->notes)
            <div class="p-4 bg-gray-50 rounded-lg">
                <div class="text-sm text-gray-500">📝 ملاحظات</div>
                <div class="font-bold">{{ $password->notes }}</div>
            </div>
            @endif

            <!-- آخر تحديث -->
            <div class="p-4 bg-gray-50 rounded-lg">
                <div class="text-sm text-gray-500">🕐 آخر تحديث</div>
                <div class="font-bold">{{ $password->updated_at->diffForHumans() }}</div>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('vaultpass.index') }}" 
               class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-lg hover:bg-gray-300 transition text-center">
                <i class="fas fa-arrow-right ml-1"></i> رجوع
            </a>
            <form action="{{ route('vaultpass.destroy', $password->id) }}" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition"
                        onclick="return confirm('هل أنت متأكد من حذف كلمة المرور؟')">
                    <i class="fas fa-trash ml-1"></i> حذف
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function copyPassword() {
        const password = document.getElementById('password-text')?.textContent || '';
        if (password && password !== '••••••••') {
            navigator.clipboard.writeText(password).then(() => {
                const btn = document.querySelector('[onclick="copyPassword()"]');
                if (btn) {
                    const originalText = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-check ml-1"></i> تم';
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                    }, 1500);
                }
            }).catch(() => {});
        }
    }
</script>
@endsection