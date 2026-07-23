@extends('layouts.app')

@section('title', 'VaultCheck - كشف تسريب البيانات')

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
    .float-soft {
        animation: floatSoft 6s ease-in-out infinite;
    }
    @keyframes floatSoft {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .glow-pulse {
        animation: glowPulse 3s ease-in-out infinite;
    }
    @keyframes glowPulse {
        0%, 100% { box-shadow: 0 0 20px rgba(0, 255, 136, 0.1); }
        50% { box-shadow: 0 0 40px rgba(0, 255, 136, 0.3); }
    }
</style>

<div class="max-w-4xl mx-auto">
    <div class="soft-card fade-up">
        <div class="text-center mb-8">
            <div class="text-6xl mb-4 float-soft">🔍</div>
            <h1 class="text-3xl font-bold text-[#e8e8f0]">VaultCheck</h1>
            <p class="text-[#8892a0] mt-2">كشف إذا كانت بياناتك قد تسربت في أي اختراق معروف</p>
        </div>

        <!-- ===== الإحصائيات ===== -->
        @if(isset($stats) && $stats['total'] > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 fade-up">
            <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-[#00ff88]">{{ $stats['total'] }}</div>
                <div class="text-[#8892a0] text-sm">إجمالي الفحوصات</div>
            </div>
            <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-red-500">{{ $stats['breached'] }}</div>
                <div class="text-[#8892a0] text-sm">تم اكتشاف تسريبات</div>
            </div>
            <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 text-center">
                <div class="text-2xl font-bold text-green-500">{{ $stats['safe'] }}</div>
                <div class="text-[#8892a0] text-sm">آمنة</div>
            </div>
        </div>
        @endif

        <!-- ===== Form ===== -->
        <form method="POST" action="{{ route('vaultcheck.check') }}" class="space-y-4 fade-up">
            @csrf
            <div>
                <label class="block text-[#8892a0] font-semibold mb-2">
                    📧 أدخل بريدك الإلكتروني للفحص:
                </label>
                <input type="email" name="email" required
                       value="{{ old('email', $email ?? '') }}"
                       placeholder="example@email.com"
                       class="w-full px-4 py-3 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" 
                    class="w-full btn-primary text-center text-lg glow-pulse">
                <i class="fas fa-search ml-2"></i>
                فحص البريد الإلكتروني
            </button>
        </form>

        <!-- ===== النتائج ===== -->
        @isset($result)
        <div class="mt-8 p-6 bg-[#12121a] rounded-xl border border-[#1a1a2e] fade-up">
            <h3 class="text-xl font-bold mb-4 text-center text-[#e8e8f0]">📊 نتيجة الفحص</h3>
            
            @if(isset($result['error']))
                <div class="bg-yellow-500/10 border border-yellow-500/30 text-yellow-400 p-4 rounded-lg">
                    <i class="fas fa-exclamation-triangle ml-2"></i>
                    {{ $result['error'] }}
                </div>
            @else
                @if($result['breached'])
                    <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg mb-4">
                        <i class="fas fa-exclamation-triangle ml-2 text-2xl"></i>
                        <strong>⚠️ تم العثور على {{ $result['count'] }} تسريب!</strong>
                    </div>
                    
                    <div class="space-y-3 max-h-96 overflow-y-auto">
                        @foreach($result['breaches'] as $breach)
                        <div class="bg-[#0a0a0f] p-4 rounded-lg border border-[#1a1a2e]">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold text-[#e8e8f0]">{{ $breach['Name'] ?? 'غير معروف' }}</h4>
                                    <p class="text-sm text-[#8892a0] mt-1">
                                        <i class="fas fa-calendar ml-1"></i>
                                        تاريخ التسريب: {{ $breach['BreachDate'] ?? 'غير معروف' }}
                                    </p>
                                </div>
                                <span class="px-3 py-1 bg-red-500/20 text-red-400 rounded-full text-xs font-semibold">
                                    ⚠️ مخترق
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-lg text-center">
                        <i class="fas fa-check-circle ml-2 text-2xl"></i>
                        <strong>✅ لم يتم العثور على أي تسريب لهذا البريد الإلكتروني!</strong>
                        <p class="mt-2 text-sm">بريدك الإلكتروني آمن حالياً</p>
                    </div>
                @endif
                
                <div class="mt-4 text-center">
                    <a href="{{ route('vaultcheck.history') }}" 
                       class="text-[#00ff88] hover:text-[#00cc66] text-sm transition">
                        <i class="fas fa-history ml-1"></i>
                        عرض تاريخ الفحوصات
                    </a>
                </div>
            @endif
        </div>
        @endisset

        <!-- ===== نصائح ===== -->
        <div class="mt-8 p-6 bg-[#12121a] rounded-xl border border-[#1a1a2e] fade-up">
            <h3 class="font-bold text-[#00ff88] text-lg mb-3">💡 نصائح لحماية بياناتك:</h3>
            <ul class="space-y-2 text-[#8892a0]">
                <li>✅ <strong class="text-[#e8e8f0]">استخدم كلمات مرور فريدة</strong> لكل حساب</li>
                <li>✅ <strong class="text-[#e8e8f0]">فعّل المصادقة الثنائية (2FA)</strong> على حساباتك المهمة</li>
                <li>✅ <strong class="text-[#e8e8f0]">غيّر كلمات المرور</strong> بانتظام (كل 3-6 أشهر)</li>
                <li>✅ <strong class="text-[#e8e8f0]">لا تعيد استخدام</strong> نفس كلمة المرور في مواقع مختلفة</li>
                <li>✅ <strong class="text-[#e8e8f0]">استخدم مدير كلمات المرور</strong> لتخزينها بأمان</li>
            </ul>
        </div>
    </div>
</div>
@endsection