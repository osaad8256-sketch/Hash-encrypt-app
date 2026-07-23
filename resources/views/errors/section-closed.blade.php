<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>القسم غير متاح - CyberHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .pulse { animation: pulse 2s infinite; }
        @keyframes pulse {
            0% { opacity: 0.6; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.05); }
            100% { opacity: 0.6; transform: scale(1); }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-2xl mx-auto p-6">
        <div class="bg-white rounded-3xl shadow-2xl p-8 text-center">
            <!-- Icon -->
            <div class="text-8xl mb-6 pulse">
                @if(isset($section_icon))
                    <i class="fas {{ $section_icon }} text-gray-400"></i>
                @else
                    🔧
                @endif
            </div>

            <!-- Title -->
            <h1 class="text-3xl font-bold text-gray-800 mb-4">
                ⚠️ هذا القسم غير متاح حالياً
            </h1>

            <!-- Message -->
            <div class="bg-yellow-50 border-r-4 border-yellow-500 p-4 rounded-lg mb-6 text-right">
                <p class="text-yellow-800 text-lg">
                    <i class="fas fa-info-circle ml-2"></i>
                    @if(isset($section_name))
                        قسم "{{ $section_name }}"
                    @else
                        هذا القسم
                    @endif
                    مغلق حالياً للصيانة أو التطوير.
                </p>
            </div>

            <!-- Details -->
            <div class="bg-gray-50 rounded-xl p-6 mb-6 text-right">
                <p class="text-gray-600">
                    <i class="fas fa-clock ml-2 text-gray-400"></i>
                    سيتم إعادة فتح القسم قريباً. نعتذر عن الإزعاج.
                </p>
                <p class="text-gray-500 text-sm mt-2">
                    <i class="fas fa-shield-alt ml-2 text-indigo-400"></i>
                    فريق CyberHub يعمل على تحسين الخدمة
                </p>
            </div>

            <!-- Buttons -->
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="{{ route('dashboard') }}"
                   class="gradient-bg text-white px-8 py-3 rounded-xl hover:shadow-lg transition transform hover:scale-105 font-semibold inline-flex items-center gap-2">
                    <i class="fas fa-home"></i>
                    العودة للرئيسية
                </a>
                <a href="{{ url()->previous() }}"
                   class="bg-gray-200 text-gray-700 px-8 py-3 rounded-xl hover:bg-gray-300 transition font-semibold inline-flex items-center gap-2">
                    <i class="fas fa-arrow-right"></i>
                    العودة للصفحة السابقة
                </a>
            </div>

            <!-- Footer -->
            <div class="mt-8 pt-6 border-t border-gray-200 text-sm text-gray-400">
                <i class="fas fa-lock ml-1"></i>
                CyberHub - منصة الأمن السيبراني © 2026
            </div>
        </div>
    </div>
</body>
</html>
