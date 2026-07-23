<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - CyberHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .cyber-bg {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: -1;
            background:
                radial-gradient(ellipse at 20% 50%, rgba(0, 255, 136, 0.08) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 50%, rgba(124, 58, 237, 0.08) 0%, transparent 60%),
                radial-gradient(ellipse at 50% 100%, rgba(0, 200, 255, 0.04) 0%, transparent 40%),
                #0a0a0f;
            animation: bgPulse 12s ease-in-out infinite alternate;
        }
        @keyframes bgPulse {
            0% { opacity: 0.7; transform: scale(1); }
            100% { opacity: 1; transform: scale(1.02); }
        }

        .cyber-grid {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: -1;
            background-image:
                linear-gradient(rgba(0, 255, 136, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 136, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
        }
        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .orb {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
            filter: blur(80px);
            opacity: 0.12;
            animation: orbFloat 25s ease-in-out infinite alternate;
        }
        .orb-1 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, #00ff88, transparent);
            top: -20%;
            left: -20%;
        }
        .orb-2 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, #7c3aed, transparent);
            bottom: -20%;
            right: -20%;
            animation-delay: -8s;
        }
        .orb-3 {
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, #00ccff, transparent);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -15s;
        }
        @keyframes orbFloat {
            0% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(40px, -40px) scale(1.1); }
            66% { transform: translate(-30px, 30px) scale(0.9); }
            100% { transform: translate(20px, -20px) scale(1.05); }
        }

        .particle {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
            background: radial-gradient(circle, rgba(0, 255, 136, 0.3), transparent);
            animation: particleFloat var(--duration) linear infinite;
            opacity: 0;
        }
        @keyframes particleFloat {
            0% { transform: translateY(100vh) scale(0) rotate(0deg); opacity: 0; }
            10% { opacity: 0.5; }
            90% { opacity: 0.5; }
            100% { transform: translateY(-10vh) scale(1) rotate(720deg); opacity: 0; }
        }

        .login-card {
            background: rgba(18, 18, 26, 0.85);
            backdrop-filter: blur(30px) saturate(1.2);
            border: 1px solid rgba(0, 255, 136, 0.08);
            border-radius: 36px;
            padding: 44px 36px;
            width: 100%;
            max-width: 440px;
            animation: cardFloat 8s ease-in-out infinite;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 50% 0%, rgba(0,255,136,0.04) 0%, transparent 50%);
            animation: cardShine 10s linear infinite;
        }
        .login-card:hover {
            border-color: rgba(0, 255, 136, 0.2);
            box-shadow: 0 8px 60px rgba(0, 255, 136, 0.06);
            transform: translateY(-4px);
        }
        @keyframes cardShine {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes cardFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .cyber-logo {
            font-size: 2.8rem;
            font-weight: 900;
            letter-spacing: -1px;
            background: linear-gradient(135deg, #00ff88 0%, #00cc66 40%, #00ff88 70%, #00cc66 100%);
            background-size: 300% 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: logoShine 4s ease-in-out infinite alternate;
            filter: drop-shadow(0 0 40px rgba(0, 255, 136, 0.15));
        }
        .cyber-logo .shield {
            -webkit-text-fill-color: initial;
            color: #00ff88;
            text-shadow: 0 0 40px rgba(0, 255, 136, 0.3);
        }
        @keyframes logoShine {
            0% { background-position: 0% 50%; }
            100% { background-position: 100% 50%; }
        }

        .input-dark {
            background: rgba(10, 10, 15, 0.6);
            border: 1px solid rgba(0, 255, 136, 0.06);
            color: #e8e8f0;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            width: 100%;
            padding: 14px 18px 14px 48px;
            border-radius: 16px;
            font-size: 0.95rem;
        }
        .input-dark:focus {
            border-color: #00ff88;
            box-shadow: 0 0 30px rgba(0, 255, 136, 0.08), inset 0 0 30px rgba(0, 255, 136, 0.02);
            outline: none;
            transform: scale(1.01);
        }
        .input-dark::placeholder {
            color: #4a5568;
        }
        .input-icon {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #4a5568;
            transition: all 0.3s;
            font-size: 1.1rem;
        }
        .input-group:focus-within .input-icon {
            color: #00ff88;
        }

        .btn-primary {
            background: linear-gradient(135deg, #00ff88, #00cc66);
            color: #0a0a0f;
            font-weight: 700;
            padding: 16px 36px;
            border-radius: 40px;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 0 40px rgba(0, 255, 136, 0.15);
            border: none;
            cursor: pointer;
            width: 100%;
            font-size: 1.05rem;
            position: relative;
            overflow: hidden;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 60%);
            animation: btnShine 3s infinite;
        }
        @keyframes btnShine {
            0% { transform: translateX(-100%) rotate(45deg); }
            100% { transform: translateX(100%) rotate(45deg); }
        }
        .btn-primary:hover {
            transform: scale(1.03) translateY(-3px);
            box-shadow: 0 0 60px rgba(0, 255, 136, 0.35);
        }
        .btn-primary:active {
            transform: scale(0.97);
        }

        .btn-google {
            background: #fff;
            color: #1a1a2e;
            font-weight: 600;
            padding: 14px 20px;
            border-radius: 40px;
            transition: all 0.3s;
            border: 1px solid rgba(0,0,0,0.08);
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .btn-google:hover {
            background: #f8f9fa;
            transform: scale(1.01);
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        .btn-google i {
            color: #ea4335;
            font-size: 1.3rem;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .divider::before {
            margin-left: 15px;
        }
        .divider::after {
            margin-right: 15px;
        }
        .divider span {
            color: #4a5568;
            font-size: 0.85rem;
        }

        .link-soft {
            color: #8892a0;
            transition: all 0.3s;
            text-decoration: none;
            position: relative;
        }
        .link-soft::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: #00ff88;
            transition: width 0.3s;
        }
        .link-soft:hover {
            color: #00ff88;
            text-shadow: 0 0 20px rgba(0, 255, 136, 0.15);
        }
        .link-soft:hover::after {
            width: 100%;
        }

        .fade-up {
            opacity: 0;
            transform: translateY(40px) scale(0.96);
            animation: fadeUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        .fade-up:nth-child(1) { animation-delay: 0.05s; }
        .fade-up:nth-child(2) { animation-delay: 0.1s; }
        .fade-up:nth-child(3) { animation-delay: 0.15s; }
        .fade-up:nth-child(4) { animation-delay: 0.2s; }
        .fade-up:nth-child(5) { animation-delay: 0.25s; }
        .fade-up:nth-child(6) { animation-delay: 0.3s; }
        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .error-message {
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.15);
            color: #f87171;
            padding: 14px 18px;
            border-radius: 14px;
            font-size: 0.9rem;
            animation: shake 0.5s ease;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-10px); }
            40% { transform: translateX(10px); }
            60% { transform: translateX(-6px); }
            80% { transform: translateX(6px); }
        }

        .checkbox-custom {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(0, 255, 136, 0.2);
            border-radius: 8px;
            background: rgba(10, 10, 15, 0.6);
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
            flex-shrink: 0;
        }
        .checkbox-custom:checked {
            background: #00ff88;
            border-color: #00ff88;
        }
        .checkbox-custom:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #0a0a0f;
            font-weight: 900;
            font-size: 13px;
        }
        .checkbox-custom:hover {
            border-color: #00ff88;
        }

        .footer-text {
            color: #4a5568;
            font-size: 0.7rem;
            text-align: center;
            margin-top: 24px;
        }
        .footer-text .highlight {
            color: #00ff88;
            font-weight: 600;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 20px;
                border-radius: 28px;
                margin: 12px;
            }
            .cyber-logo {
                font-size: 2.2rem;
            }
        }
    </style>
</head>
<body>

    <div class="cyber-bg"></div>
    <div class="cyber-grid"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div id="particles"></div>

    <div class="min-h-screen flex items-center justify-center p-4 relative z-10">

        <div class="login-card">

            <div class="text-center mb-8 fade-up">
                <div class="text-6xl mb-4 float-soft" style="filter: drop-shadow(0 0 50px rgba(0,255,136,0.15));">🛡️</div>
                <h1 class="cyber-logo">
                    <span class="shield">🛡️</span> CyberHub
                </h1>
                <p class="text-[#8892a0] mt-2 text-sm">منصة الأمن السيبراني المتكاملة</p>
            </div>

            @if($errors->any())
                <div class="error-message fade-up">
                    <i class="fas fa-exclamation-circle ml-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('error'))
                <div class="error-message fade-up">
                    <i class="fas fa-exclamation-circle ml-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-lg mb-4">
                    <i class="fas fa-check-circle ml-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- ===== زر تسجيل الدخول بجوجل ===== -->
            <a href="{{ route('auth.google.redirect') }}"
               class="btn-google fade-up">
                <i class="fab fa-google"></i>
                تسجيل الدخول بجوجل
            </a>

            <div class="divider fade-up">
                <span>أو</span>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div class="input-group relative fade-up">
                    <input type="email" name="email" value="{{ old('email') }}" required
                           placeholder="example@email.com"
                           class="input-dark"
                           autofocus>
                    <span class="input-icon">
                        <i class="fas fa-envelope"></i>
                    </span>
                </div>

                <div class="input-group relative fade-up">
                    <input type="password" name="password" id="password" required
                           placeholder="••••••••"
                           class="input-dark">
                    <span class="input-icon cursor-pointer hover:text-[#00ff88] transition"
                          onclick="togglePassword()">
                        <i id="eyeIcon" class="fas fa-eye"></i>
                    </span>
                </div>

                <div class="flex items-center justify-between fade-up">
                    <label class="flex items-center gap-2 text-[#8892a0] text-sm cursor-pointer hover:text-[#e8e8f0] transition">
                        <input type="checkbox" name="remember" class="checkbox-custom">
                        تذكرني
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="link-soft text-sm flex items-center gap-1">
                            <i class="fas fa-key"></i>
                            نسيت كلمة المرور؟
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-primary fade-up relative group">
                    <span class="relative z-10 flex items-center justify-center gap-2">
                        <i class="fas fa-sign-in-alt"></i>
                        تسجيل الدخول
                    </span>
                </button>

                <div class="text-center mt-2 fade-up">
                    <p class="text-[#8892a0] text-sm">
                        ليس لديك حساب؟
                        <a href="{{ route('register') }}" class="link-soft font-bold">
                            <i class="fas fa-user-plus ml-1"></i>
                            إنشاء حساب جديد
                        </a>
                    </p>
                </div>

            </form>

            <div class="footer-text fade-up">
                <i class="fas fa-shield-alt ml-1 highlight"></i>
                <span class="highlight">Argon2id</span> ·
                <span class="highlight">AES-256-GCM</span> ·
                <span class="highlight">TLS 1.3</span>
            </div>

        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }

        (function() {
            const container = document.getElementById('particles');
            const colors = ['#00ff88', '#7c3aed', '#00ccff'];
            for (let i = 0; i < 40; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.width = (2 + Math.random() * 5) + 'px';
                particle.style.height = particle.style.width;
                particle.style.setProperty('--duration', (8 + Math.random() * 15) + 's');
                particle.style.animationDelay = (Math.random() * 15) + 's';
                particle.style.background = `radial-gradient(circle, ${colors[Math.floor(Math.random() * colors.length)]}, transparent)`;
                container.appendChild(particle);
            }
        })();

        setTimeout(() => {
            const error = document.querySelector('.error-message');
            if (error) {
                error.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
                error.style.opacity = '0';
                error.style.transform = 'translateY(-20px)';
                setTimeout(() => { error.remove(); }, 800);
            }
        }, 5000);
    </script>

</body>
</html>
