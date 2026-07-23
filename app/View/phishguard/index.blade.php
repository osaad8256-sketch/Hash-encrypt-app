@extends('layouts.app')

@section('title', 'PhishGuard - كشف التصيد')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="text-center mb-8">
            <div class="text-6xl mb-4">🛡️</div>
            <h1 class="text-3xl font-bold text-gray-800">PhishGuard</h1>
            <p class="text-gray-600 mt-2">كشف روابط التصيد والإحتيال الإلكتروني</p>
        </div>

        <form method="POST" action="{{ route('phishguard.analyze') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    🔗 أدخل الرابط للفحص:
                </label>
                <input type="url" name="url" required
                       value="{{ $url ?? '' }}"
                       placeholder="https://example.com"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
            </div>
            <button type="submit"
                    class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl hover:shadow-lg transition font-semibold text-lg">
                <i class="fas fa-search ml-2"></i>
                تحليل الرابط
            </button>
        </form>

        @isset($result)
        <div class="mt-8 p-6 bg-gray-50 rounded-xl border-2 border-gray-200">
            <h3 class="text-xl font-bold mb-4 text-center">📊 نتيجة التحليل</h3>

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
                <div class="text-sm text-gray-600 mt-1">النقاط: {{ $result['score'] }}/100</div>
            </div>

            <div class="w-full bg-gray-200 rounded-full h-4 mb-6 overflow-hidden">
                <div class="h-4 rounded-full transition-all duration-1000"
                     style="width: {{ $result['score'] }}%; background: {{ $result['color'] === 'green' ? '#22c55e' : ($result['color'] === 'orange' ? '#f59e0b' : '#ef4444') }};">
                </div>
            </div>

            <div class="space-y-2 text-sm">
                <div class="flex justify-between p-2 bg-white rounded-lg border border-gray-100">
                    <span class="text-gray-600">🌐 النطاق</span>
                    <span class="font-mono">{{ $result['domain'] }}</span>
                </div>
                <div class="flex justify-between p-2 bg-white rounded-lg border border-gray-100">
                    <span class="text-gray-600">🔒 HTTPS</span>
                    <span>{{ $result['has_https'] ? '✅ نعم' : '❌ لا' }}</span>
                </div>
                <div class="flex justify-between p-2 bg-white rounded-lg border border-gray-100">
                    <span class="text-gray-600">⭐ نطاق موثوق</span>
                    <span>{{ $result['is_trusted'] ? '✅ نعم' : '❌ لا' }}</span>
                </div>
            </div>

            @if(count($result['warnings']) > 0)
            <div class="mt-4 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                <h4 class="font-semibold text-yellow-800 mb-2">⚠️ الملاحظات:</h4>
                <ul class="space-y-1">
                    @foreach($result['warnings'] as $warning)
                        <li class="text-sm text-yellow-700">{{ $warning }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
        @endisset

        <div class="mt-8 p-6 bg-blue-50 rounded-xl border-2 border-blue-200">
            <h3 class="font-bold text-blue-800 text-lg mb-3">💡 نصائح لتجنب التصيد:</h3>
            <ul class="space-y-2 text-blue-700 text-sm">
                <li>✅ <strong>تأكد من النطاق</strong> قبل النقر على أي رابط</li>
                <li>✅ <strong>لا تثق بالروابط المختصرة</strong> (bit.ly, tinyurl, ...)</li>
                <li>✅ <strong>تأكد من وجود HTTPS</strong> في المواقع التي تدخل فيها بيانات</li>
                <li>✅ <strong>لا تدخل بياناتك الشخصية</strong> في روابط مشبوهة</li>
                <li>✅ <strong>استخدم هذه الخدمة</strong> لفحص أي رابط قبل النقر عليه</li>
            </ul>
        </div>
    </div>
</div>
@endsection
