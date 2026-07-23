@extends('layouts.app')

@section('title', 'إرشادات حذف البيانات - PrivacyCleaner')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="flex items-center mb-6">
            <a href="{{ route('privacy.index') }}" class="text-indigo-600 hover:text-indigo-900">
                <i class="fas fa-arrow-right text-xl ml-2"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mr-3">📖 إرشادات حذف البيانات</h1>
        </div>

        <div class="text-center mb-8">
            @php
                $icons = [
                    'facebook' => 'fab fa-facebook text-blue-600',
                    'google' => 'fab fa-google text-red-500',
                    'twitter' => 'fab fa-twitter text-blue-400',
                    'instagram' => 'fab fa-instagram text-pink-500',
                    'linkedin' => 'fab fa-linkedin text-blue-700',
                    'tiktok' => 'fab fa-tiktok text-black',
                    'snapchat' => 'fab fa-snapchat text-yellow-500',
                    'youtube' => 'fab fa-youtube text-red-600',
                    'amazon' => 'fab fa-amazon text-yellow-500',
                    'microsoft' => 'fab fa-microsoft text-blue-600',
                    'apple' => 'fab fa-apple text-gray-600',
                ];
            @endphp
            <i class="{{ $icons[$platform] ?? 'fas fa-globe' }} text-7xl mb-4"></i>
            <h2 class="text-3xl font-bold text-gray-800">{{ $data['name'] }}</h2>
            <p class="text-gray-600 mt-2">⏳ مدة الحذف: <strong class="text-red-600">{{ $data['time'] }}</strong></p>
        </div>

        <div class="space-y-4">
            <h3 class="font-bold text-lg text-gray-800">📋 خطوات حذف البيانات:</h3>
            <ol class="space-y-3">
                @foreach($data['steps'] as $index => $step)
                <li class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                    <span class="bg-indigo-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold flex-shrink-0">
                        {{ $index + 1 }}
                    </span>
                    <span class="text-gray-700 pt-1">{{ $step }}</span>
                </li>
                @endforeach
            </ol>

            <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                <h4 class="font-bold text-blue-800">🔗 رابط الحذف المباشر:</h4>
                <a href="{{ $data['url'] }}" target="_blank" 
                   class="text-blue-600 hover:underline break-all">
                    {{ $data['url'] }}
                </a>
            </div>

            <div class="mt-4 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                <h4 class="font-bold text-yellow-800">⚠️ نصائح مهمة:</h4>
                <ul class="text-sm text-yellow-700 space-y-1 mt-2">
                    <li>• تأكد من حفظ أي بيانات مهمة قبل الحذف</li>
                    <li>• قد يستغرق الحذف الفعلي {{ $data['time'] }}</li>
                    <li>• بعض الخدمات ترسل إيميل تأكيد للحذف</li>
                    <li>• بعد الحذف، لا يمكن استعادة البيانات</li>
                </ul>
            </div>

            <div class="mt-6 text-center flex flex-wrap gap-4 justify-center">
                <a href="{{ route('privacy.index') }}" 
                   class="bg-indigo-600 text-white px-6 py-3 rounded-xl hover:bg-indigo-700 transition">
                    <i class="fas fa-arrow-right ml-2"></i>
                    العودة للرئيسية
                </a>
                <a href="{{ $data['url'] }}" target="_blank" 
                   class="bg-green-600 text-white px-6 py-3 rounded-xl hover:bg-green-700 transition">
                    <i class="fas fa-external-link-alt ml-2"></i>
                    الذهاب للحذف
                </a>
            </div>
        </div>
    </div>
</div>
@endsection