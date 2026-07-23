@extends('admin.layouts.app')

@section('title', 'إدارة الأقسام')
@section('page_title', '📂 إدارة أقسام الموقع')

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
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-[#e8e8f0] text-lg">التحكم في أقسام الموقع</h3>
        <span class="text-sm text-[#8892a0]">يمكنك تفعيل/إيقاف أي قسم</span>
    </div>

    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if(isset($sections) && $sections->count() > 0)
    <div class="overflow-x-auto table-dark">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">#</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">القسم</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الرابط</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الحالة</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-[#8892a0] uppercase">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sections as $section)
                <tr>
                    <td class="px-4 py-2 text-[#8892a0]">{{ $section->id }}</td>
                    <td class="px-4 py-2">
                        <i class="fas {{ $section->icon }} ml-2 text-[#00ff88]"></i>
                        <span class="font-medium text-[#e8e8f0]">{{ $section->name }}</span>
                    </td>
                    <td class="px-4 py-2 text-sm text-[#8892a0]">{{ $section->route }}</td>
                    <td class="px-4 py-2">
                        @if($section->is_active)
                            <span class="bg-green-500/20 text-green-400 px-3 py-1 rounded-full text-xs font-medium">🟢 نشط</span>
                        @else
                            <span class="bg-red-500/20 text-red-400 px-3 py-1 rounded-full text-xs font-medium">🔴 مغلق</span>
                        @endif
                    </td>
                    <td class="px-4 py-2">
                        <form action="{{ route('admin.sections.toggle', $section->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                    class="px-4 py-2 rounded text-sm font-medium transition
                                    {{ $section->is_active ? 'bg-red-500/20 text-red-400 hover:bg-red-500/30' : 'bg-green-500/20 text-green-400 hover:bg-green-500/30' }}">
                                {{ $section->is_active ? '🔒 إيقاف' : '🔓 تفعيل' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4 p-4 bg-blue-500/10 rounded-lg border border-blue-500/20">
        <h4 class="font-bold text-blue-400">💡 ملاحظة:</h4>
        <p class="text-blue-300 text-sm">عند إيقاف قسم، لن يتمكن المستخدمين من الوصول إليه. سيظهر لهم رسالة أن القسم غير متاح.</p>
    </div>
    @else
    <div class="text-center py-12">
        <div class="text-6xl mb-4">📂</div>
        <h3 class="text-xl font-bold text-[#8892a0]">لا توجد أقسام</h3>
        <p class="text-[#4a5568] mt-2">لم يتم إضافة أي أقسام بعد</p>
    </div>
    @endif
</div>
@endsection