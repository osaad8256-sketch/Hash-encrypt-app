@extends('layouts.app')

@section('title', 'PhishGuard - كشف التصيد')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="soft-card">
        <div class="text-center mb-8">
            <div class="text-6xl mb-4">🛡️</div>
            <h1 class="text-3xl font-bold text-[#e8e8f0]">PhishGuard</h1>
            <p class="text-[#8892a0] mt-2">كشف روابط التصيد والإحتيال الإلكتروني</p>
        </div>

        <form method="POST" action="{{ route('phishguard.analyze') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[#8892a0] font-semibold mb-2">
                    🔗 أدخل الرابط للفحص:
                </label>
                <input type="url" name="url" required
                       value="{{ $url ?? '' }}"
                       placeholder="https://example.com"
                       class="w-full px-4 py-3 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]">
            </div>
            <button type="submit" 
                    class="w-full btn-primary text-center text-lg">
                <i class="fas fa-search ml-2"></i>
                تحليل الرابط
            </button>
        </form>

        @isset($result)
        <div class="mt-8 p-6 bg-[#12121a] rounded-xl border border-[#1a1a2e]">
            <h3 class="text-xl font-bold mb-4 text-center text-[#e8e8f0]">📊 نتيجة التحليل</h3>

            <div class="text-center mb-6">
                <div class="text-5xl mb-2">
                    @if($result['is_safe'] && $result['score'] >= 80)
                        ✅
                    @elseif($result['is_safe'])
                        ⚠️
                    @else
                        🚨
                    @endif
                </div>
                <div class="text-2xl font-bold" style="color: {{ $result['color'] === 'green' ? '#22c55e' : ($result['color'] === 'orange' ? '#f59e0b' : '#ef4444') }}">
                    {{ $result['status'] }}
                </div>
                <div class="text-sm text-[#8892a0] mt-1">النقاط: {{ $result['score'] }}/100</div>
            </div>

            <div class="w-full bg-[#1a1a2e] rounded-full h-4 mb-6 overflow-hidden">
                <div class="h-4 rounded-full transition-all duration-1000"
                     style="width: {{ $result['score'] }}%; background: {{ $result['color'] === 'green' ? '#22c55e' : ($result['color'] === 'orange' ? '#f59e0b' : '#ef4444') }}">
                </div>
            </div>

            <div class="space-y-2 text-sm">
                <div class="flex justify-between p-2 bg-[#0a0a0f] rounded-lg border border-[#1a1a2e]">
                    <span class="text-[#8892a0]">🌐 النطاق</span>
                    <span class="text-[#e8e8f0] font-mono">{{ $result['domain'] }}</span>
                </div>
                <div class="flex justify-between p-2 bg-[#0a0a0f] rounded-lg border border-[#1a1a2e]">
                    <span class="text-[#8892a0]">🔒 HTTPS</span>
                    <span class="text-[#e8e8f0]">{{ $result['has_https'] ? '✅ نعم' : '❌ لا' }}</span>
                </div>
                <div class="flex justify-between p-2 bg-[#0a0a0f] rounded-lg border border-[#1a1a2e]">
                    <span class="text-[#8892a0]">⭐ نطاق موثوق</span>
                    <span class="text-[#e8e8f0]">{{ $result['is_trusted'] ? '✅ نعم' : '❌ لا' }}</span>
                </div>
            </div>

            @if(isset($google_result))
            <div class="mt-4 p-4 rounded-lg border 
                {{ $google_result['is_safe'] && !$google_result['error'] ? 'bg-green-500/10 border-green-500/30' : ($google_result['error'] ? 'bg-yellow-500/10 border-yellow-500/30' : 'bg-red-500/10 border-red-500/30') }}">
                <div class="flex items-center gap-2 text-[#e8e8f0]">
                    <i class="fas {{ $google_result['is_safe'] && !$google_result['error'] ? 'fa-check-circle text-green-400' : ($google_result['error'] ? 'fa-exclamation-triangle text-yellow-400' : 'fa-exclamation-triangle text-red-400') }}"></i>
                    <span>
                        @if($google_result['error'])
                            ⚠️ Google Safe Browsing: {{ $google_result['error'] }}
                        @elseif($google_result['is_safe'])
                            ✅ Google Safe Browsing: الرابط آمن
                        @else
                            🚨 Google Safe Browsing: الرابط خطر! ({{ $google_result['count'] }} تهديد)
                        @endif
                    </span>
                </div>
            </div>
            @endif

            @if(count($result['warnings']) > 0)
            <div class="mt-4 p-4 bg-yellow-500/10 rounded-lg border border-yellow-500/30">
                <h4 class="font-semibold text-yellow-400 mb-2">⚠️ الملاحظات:</h4>
                <ul class="space-y-1">
                    @foreach($result['warnings'] as $warning)
                        <li class="text-sm text-yellow-300">{{ $warning }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @if($result['url'] !== $result['expanded_url'])
            <div class="mt-3 p-3 bg-blue-500/10 rounded-lg border border-blue-500/30">
                <div class="text-xs text-blue-400">🔗 الرابط الأصلي بعد الفك:</div>
                <div class="text-sm font-mono break-all text-[#e8e8f0]">{{ $result['expanded_url'] }}</div>
            </div>
            @endif
        </div>
        @endisset

        <div class="mt-8 p-6 bg-[#12121a] rounded-xl border border-[#1a1a2e]">
            <h3 class="font-bold text-[#00ff88] text-lg mb-3">💡 نصائح لتجنب التصيد:</h3>
            <ul class="space-y-2 text-[#8892a0] text-sm">
                <li>✅ <strong class="text-[#e8e8f0]">تأكد من النطاق</strong> قبل النقر على أي رابط</li>
                <li>✅ <strong class="text-[#e8e8f0]">لا تثق بالروابط المختصرة</strong> (bit.ly, tinyurl, ...)</li>
                <li>✅ <strong class="text-[#e8e8f0]">تأكد من وجود HTTPS</strong> في المواقع التي تدخل فيها بيانات</li>
                <li>✅ <strong class="text-[#e8e8f0]">لا تدخل بياناتك الشخصية</strong> في روابط مشبوهة</li>
                <li>✅ <strong class="text-[#e8e8f0]">استخدم هذه الخدمة</strong> لفحص أي رابط قبل النقر عليه</li>
            </ul>
        </div>
    </div>
</div>
@endsection