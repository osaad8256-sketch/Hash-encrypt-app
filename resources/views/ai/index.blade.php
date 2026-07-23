@extends('layouts.app')

@section('title', 'AI Assistant - CyberHub')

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
            <div class="text-6xl mb-4 float-soft">🤖</div>
            <h1 class="text-3xl font-bold text-[#e8e8f0]">AI Security Assistant</h1>
            <p class="text-[#8892a0] mt-2">مساعدك الذكي في الأمن السيبراني</p>
            <p class="text-sm text-yellow-400 mt-2">⚠️ يتطلب مفتاح OpenAI API - سجل في platform.openai.com</p>
        </div>

        <!-- ===== Tab Navigation ===== -->
        <div class="flex flex-wrap gap-2 mb-6 fade-up">
            <button onclick="showTab('password')" id="tab-password" class="px-4 py-2 bg-[#00ff88] text-[#0a0a0f] rounded-lg hover:bg-[#00cc66] transition font-semibold">
                🔑 توليد كلمة مرور
            </button>
            <button onclick="showTab('analyze')" id="tab-analyze" class="px-4 py-2 bg-[#1a1a2e] text-[#8892a0] rounded-lg hover:bg-[#2a2a44] transition">
                🔍 تحليل رابط
            </button>
            <button onclick="showTab('advice')" id="tab-advice" class="px-4 py-2 bg-[#1a1a2e] text-[#8892a0] rounded-lg hover:bg-[#2a2a44] transition">
                💡 استشارة أمنية
            </button>
            <button onclick="showTab('evaluate')" id="tab-evaluate" class="px-4 py-2 bg-[#1a1a2e] text-[#8892a0] rounded-lg hover:bg-[#2a2a44] transition">
                📊 تقييم كلمة مرور
            </button>
        </div>

        <!-- ===== Tab: Generate Password ===== -->
        <div id="password-tab" class="space-y-4 fade-up">
            <h3 class="font-bold text-[#e8e8f0] text-lg">🔑 توليد كلمة مرور ذكية</h3>
            <div class="flex gap-2">
                <input type="text" id="keywords" placeholder="كلمات مفتاحية (مثل: my dog)" 
                       class="flex-1 px-4 py-2 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]">
                <button onclick="generatePassword()" class="btn-primary glow-pulse">
                    توليد
                </button>
            </div>
            <div id="generated-password" class="p-4 bg-[#12121a] rounded-lg border border-[#1a1a2e] hidden">
                <div class="font-mono text-lg text-[#e8e8f0] break-all" id="password-result"></div>
                <button onclick="copyText('password-result')" class="mt-2 text-sm bg-[#1a1a2e] text-[#8892a0] px-4 py-1 rounded hover:bg-[#2a2a44] transition">
                    📋 نسخ
                </button>
            </div>
        </div>

        <!-- ===== Tab: Analyze Link ===== -->
        <div id="analyze-tab" class="space-y-4 hidden fade-up">
            <h3 class="font-bold text-[#e8e8f0] text-lg">🔍 تحليل رابط بالذكاء الاصطناعي</h3>
            <div class="flex gap-2">
                <input type="url" id="link-url" placeholder="https://example.com" 
                       class="flex-1 px-4 py-2 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]">
                <button onclick="analyzeLink()" class="btn-primary glow-pulse">
                    تحليل
                </button>
            </div>
            <div id="link-result" class="hidden p-4 rounded-lg border"></div>
        </div>

        <!-- ===== Tab: Security Advice ===== -->
        <div id="advice-tab" class="space-y-4 hidden fade-up">
            <h3 class="font-bold text-[#e8e8f0] text-lg">💡 استشارة أمنية</h3>
            <div class="flex gap-2">
                <input type="text" id="advice-question" placeholder="اسأل عن أي شيء أمني..." 
                       class="flex-1 px-4 py-2 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]">
                <button onclick="getAdvice()" class="btn-primary glow-pulse">
                    اسأل
                </button>
            </div>
            <div id="advice-result" class="hidden p-4 bg-[#12121a] rounded-lg border border-[#1a1a2e]">
                <div id="advice-text" class="text-[#e8e8f0]"></div>
            </div>
        </div>

        <!-- ===== Tab: Evaluate Password ===== -->
        <div id="evaluate-tab" class="space-y-4 hidden fade-up">
            <h3 class="font-bold text-[#e8e8f0] text-lg">📊 تقييم كلمة مرور بالذكاء الاصطناعي</h3>
            <div class="flex gap-2">
                <input type="password" id="eval-password" placeholder="أدخل كلمة المرور..." 
                       class="flex-1 px-4 py-2 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]">
                <button onclick="evaluatePassword()" class="btn-primary glow-pulse">
                    تقييم
                </button>
            </div>
            <div id="eval-result" class="hidden p-4 bg-[#12121a] rounded-lg border border-[#1a1a2e]">
                <div id="eval-score" class="text-2xl font-bold text-[#00ff88]"></div>
                <div id="eval-feedback" class="text-[#e8e8f0] mt-2"></div>
                <div id="eval-suggestions" class="text-sm text-[#8892a0] mt-2"></div>
            </div>
        </div>
    </div>
</div>

<script>
    function showTab(tab) {
        document.querySelectorAll('[id$="-tab"]').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('[id^="tab-"]').forEach(el => {
            el.classList.remove('bg-[#00ff88]', 'text-[#0a0a0f]');
            el.classList.add('bg-[#1a1a2e]', 'text-[#8892a0]');
        });
        document.getElementById(tab + '-tab').classList.remove('hidden');
        document.getElementById('tab-' + tab).classList.remove('bg-[#1a1a2e]', 'text-[#8892a0]');
        document.getElementById('tab-' + tab).classList.add('bg-[#00ff88]', 'text-[#0a0a0f]');
    }

    function generatePassword() {
        var keywords = document.getElementById('keywords').value.split(' ');
        fetch('{{ route("ai.generate-password") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ keywords: keywords })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('password-result').textContent = data.password;
            document.getElementById('generated-password').classList.remove('hidden');
        });
    }

    function analyzeLink() {
        var url = document.getElementById('link-url').value;
        fetch('{{ route("ai.analyze-link") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ url: url })
        })
        .then(response => response.json())
        .then(data => {
            var result = document.getElementById('link-result');
            result.classList.remove('hidden');
            if (data.safe) {
                result.className = 'p-4 rounded-lg border border-green-500/30 bg-green-500/10 text-green-400';
                result.innerHTML = '✅ الرابط آمن (نسبة المخاطرة: ' + data.risk_score + '%)';
            } else {
                result.className = 'p-4 rounded-lg border border-red-500/30 bg-red-500/10 text-red-400';
                result.innerHTML = '🚨 الرابط مشبوه! (نسبة المخاطرة: ' + data.risk_score + '%)<br>⚠️ ' + (data.warnings || []).join(', ');
            }
        });
    }

    function getAdvice() {
        var question = document.getElementById('advice-question').value;
        fetch('{{ route("ai.security-advice") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ question: question })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('advice-text').textContent = data.advice;
            document.getElementById('advice-result').classList.remove('hidden');
        });
    }

    function evaluatePassword() {
        var password = document.getElementById('eval-password').value;
        fetch('{{ route("ai.evaluate-password") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ password: password })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('eval-result').classList.remove('hidden');
            document.getElementById('eval-score').textContent = 'النقاط: ' + data.score + '/100';
            document.getElementById('eval-feedback').textContent = data.feedback;
            document.getElementById('eval-suggestions').textContent = data.suggestions ? '💡 ' + data.suggestions.join(', ') : '';
        });
    }

    function copyText(id) {
        var text = document.getElementById(id).textContent;
        navigator.clipboard.writeText(text);
        // من غير رسالة
    }
</script>
@endsection