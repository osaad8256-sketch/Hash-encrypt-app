@extends('layouts.app')

@section('title', 'رفع ملف جديد - SecureShare')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="flex items-center mb-6">
            <a href="{{ route('secureshare.index') }}" class="text-green-600 hover:text-green-900">
                <i class="fas fa-arrow-right text-xl ml-2"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mr-3">📤 رفع ملف جديد</h1>
        </div>

        <form method="POST" action="{{ route('secureshare.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-gray-700 font-semibold mb-2">📁 اختار ملف <span class="text-red-500">*</span></label>
                <input type="file" name="file" required
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition @error('file') border-red-500 @enderror">
                <p class="text-sm text-gray-500 mt-1">الحد الأقصى: 10 ميجابايت</p>
                @error('file')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">🔢 عدد مرات التحميل المسموحة</label>
                <input type="number" name="download_limit" 
                       value="{{ old('download_limit', 1) }}"
                       min="1" max="100"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                <p class="text-sm text-gray-500 mt-1">اتركه 1 للتحميل مرة واحدة فقط</p>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">⏰ مدة صلاحية الملف (بالأيام)</label>
                <input type="number" name="expiry_days" 
                       value="{{ old('expiry_days', 7) }}"
                       min="1" max="30"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                <p class="text-sm text-gray-500 mt-1">الحد الأقصى 30 يوم</p>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">🔑 كلمة مرور للملف (اختياري)</label>
                <input type="password" name="access_password"
                       placeholder="أدخل كلمة مرور لحماية الملف"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                <p class="text-sm text-gray-500 mt-1">اتركه فارغاً إذا لم ترد حماية الملف بكلمة مرور</p>
            </div>

            <button type="submit" 
                    class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white py-3 rounded-xl hover:shadow-lg transition transform hover:scale-[1.02] font-semibold text-lg">
                <i class="fas fa-upload ml-2"></i>
                رفع الملف ومشاركته
            </button>
        </form>
    </div>
</div>
@endsection