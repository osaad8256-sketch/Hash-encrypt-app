@extends('layouts.app')

@section('title', 'VaultPass - مدير كلمات المرور')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- ===== Header ===== -->
    <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-[#e8e8f0]">🔐 VaultPass</h1>
            <p class="text-[#8892a0]">مدير كلمات المرور الآمن</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('vaultpass.export') }}" 
               class="bg-[#12121a] border border-[#1a1a2e] text-[#00ff88] px-4 py-2 rounded-lg hover:bg-[#1a1a2e] transition inline-flex items-center">
                <i class="fas fa-file-export ml-2"></i> تصدير CSV
            </a>
            <a href="{{ route('vaultpass.create') }}" 
               class="btn-primary inline-flex items-center">
                <i class="fas fa-plus ml-2"></i> إضافة جديدة
            </a>
        </div>
    </div>

    <!-- ===== الإحصائيات ===== -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg p-4 border-r-4 border-[#00ff88]">
            <div class="text-2xl font-bold text-[#00ff88]">{{ $stats['total'] }}</div>
            <div class="text-[#8892a0] text-sm">إجمالي كلمات المرور</div>
        </div>
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg p-4 border-r-4 border-red-500">
            <div class="text-2xl font-bold text-red-500">{{ $stats['weak'] }}</div>
            <div class="text-[#8892a0] text-sm">ضعيفة (بحاجة تحديث)</div>
        </div>
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg p-4 border-r-4 border-green-500">
            <div class="text-2xl font-bold text-green-500">{{ $stats['strong'] }}</div>
            <div class="text-[#8892a0] text-sm">قوية جداً</div>
        </div>
        <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg p-4 border-r-4 border-purple-500">
            <div class="text-2xl font-bold text-purple-500">{{ count($stats['categories']) }}</div>
            <div class="text-[#8892a0] text-sm">تصنيف مختلف</div>
        </div>
    </div>

    <!-- ===== فلتر التصنيفات ===== -->
    <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg p-4 mb-6">
        <h3 class="font-semibold text-[#e8e8f0] mb-2">📂 التصنيفات:</h3>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('vaultpass.index') }}" 
               class="px-4 py-2 bg-[#1a1a2e] text-[#8892a0] rounded-lg text-sm hover:bg-[#2a2a44] transition">
                الكل
            </a>
            @foreach($categories as $category)
                <a href="{{ route('vaultpass.index') }}?category={{ $category }}" 
                   class="px-4 py-2 bg-[#1a1a2e] text-[#8892a0] rounded-lg text-sm hover:bg-[#2a2a44] transition">
                    {{ $category }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- ===== قائمة كلمات المرور ===== -->
    <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl shadow-lg overflow-hidden">
        @if($passwords->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-[#0a0a0f] border-b border-[#1a1a2e]">
                        <tr>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">الموقع</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">اسم المستخدم</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">القوة</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">التصنيف</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-[#8892a0] uppercase">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1a1a2e]">
                        @foreach($passwords as $item)
                        <tr class="hover:bg-[#1a1a2e] transition">
                            <td class="px-6 py-4">
                                <div class="font-medium text-[#e8e8f0]">{{ $item->website_name }}</div>
                                @if($item->website_url)
                                    <a href="{{ $item->website_url }}" target="_blank" 
                                       class="text-sm text-[#00ff88] hover:underline">
                                        {{ Str::limit($item->website_url, 30) }}
                                    </a>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-[#8892a0]">{{ $item->username }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $score = $item->strength_score;
                                    $color = $score >= 80 ? 'green' : ($score >= 60 ? 'blue' : ($score >= 40 ? 'orange' : 'red'));
                                    $label = $score >= 80 ? 'قوية' : ($score >= 60 ? 'جيدة' : ($score >= 40 ? 'متوسطة' : 'ضعيفة'));
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-semibold text-white"
                                      style="background-color: {{ $color === 'green' ? '#22c55e' : ($color === 'blue' ? '#3b82f6' : ($color === 'orange' ? '#f59e0b' : '#ef4444')) }}">
                                    {{ $label }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-[#1a1a2e] rounded-full text-xs text-[#8892a0]">
                                    {{ $item->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('vaultpass.show', $item->id) }}" 
                                       class="text-[#00ff88] hover:text-[#00cc66] transition" title="عرض">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('vaultpass.destroy', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-400 transition"
                                                onclick="return confirm('هل أنت متأكد من حذف كلمة المرور؟')" title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-6xl mb-4">🔐</div>
                <h3 class="text-xl font-semibold text-[#e8e8f0]">لا توجد كلمات مرور</h3>
                <p class="text-[#8892a0] mt-2">أضف أول كلمة مرور الآن</p>
                <a href="{{ route('vaultpass.create') }}" 
                   class="inline-block mt-4 btn-primary">
                    <i class="fas fa-plus ml-2"></i>
                    إضافة كلمة مرور
                </a>
            </div>
        @endif
    </div>
</div>
@endsection