<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔧 الموقع تحت الصيانة - CyberHub</title>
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
        .rotate { animation: rotate 3s linear infinite; }
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-2xl mx-auto p-6">
        <div class="bg-white rounded-3xl shadow-2xl p-8 text-center">
            <!-- Icon -->
            <div class="text-8xl mb-6 pulse rotate">
                🔧
            </div>
            
            <!-- Title -->
            <h1 class="text-4xl font-bold text-gray-800 mb-4">
                🔒 الموقع في وضع الصيانة
            </h1>
            
            <!-- Message -->
            <div class="bg-yellow-50 border-r-4 border-yellow-500 p-4 rounded-lg mb-6 text-right">
                <p class="text-yellow-800 text-lg">
                    <i class="fas fa-info-circle ml-2"></i>
                    {{ $message ?? 'الموقع في وضع الصيانة، سيتم العودة قريباً' }}
                </p>
            </div>
            
            <!-- Details -->
            <div class="bg-gray-50 rounded-xl p-6 mb-6 text-right">
                <p class="text-gray-600">
                    <i class="fas fa-clock ml-2 text-gray-400"></i>
                    يتم تحديث الموقع وإضافة ميزات جديدة
                </p>
                <p class="text-gray-500 text-sm mt-2">
                    <i class="fas fa-shield-alt ml-2 text-indigo-400"></i>
                    فريق CyberHub يعمل على تحسين الخدمة
                </p>
                <p class="text-gray-400 text-xs mt-2">
                    <i class="fas fa-code ml-1"></i>
                    نعتذر عن الإزعاج، سنعود قريباً 🚀
                </p>
            </div>
            
            <!-- Progress Bar -->
            <div class="w-full bg-gray-200 rounded-full h-2 mb-6 overflow-hidden">
                <div class="h-2 rounded-full gradient-bg animate-pulse" style="width: 75%;"></div>
            </div>
            
            <!-- Footer -->
            <div class="text-sm text-gray-400">
                <i class="fas fa-lock ml-1"></i>
                CyberHub - منصة الأمن السيبراني © 2026
            </div>
        </div>
    </div>
</body>
</html>