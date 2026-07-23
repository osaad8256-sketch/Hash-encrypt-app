@extends('layouts.app')

@section('title', 'تحميل الملف - SecureShare')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8 text-center">
        <div class="text-6xl mb-4">📥</div>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">تحميل الملف</h1>
        
        @if(isset($error))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6">
                <i class="fas fa-exclamation-circle ml-2"></i>
                {{ $error }}
            </div>
            
            @if(str_contains($error, 'كلمة المرور'))
            <form method="POST" action="{{ route('secureshare.download', $token) }}" class="mt-4">
                @csrf
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">🔑 أدخل كلمة المرور:</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                </div>
                <button type="submit" 
                        class="w-full mt-4 bg-indigo-600 text-white py-3 rounded-xl hover:bg-indigo-700 transition font-semibold">
                    <i class="fas fa-unlock ml-2"></i>
                    فتح الملف
                </button>
            </form>
            @endif
        @else
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6">
                <i class="fas fa-check-circle ml-2"></i>
                جاري تحميل الملف...
            </div>
            <div class="animate-pulse">
                <div class="w-16 h-16 mx-auto border-4 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
            </div>
            <p class="text-gray-600 mt-4">سيبدأ التحميل تلقائياً</p>
        @endif
    </div>
</div>
@endsection