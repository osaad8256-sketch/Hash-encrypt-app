@extends('layouts.app')

@section('title', 'معاينة الملف - SecureShare')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="flex items-center mb-6">
            <a href="{{ route('secureshare.index') }}" class="text-indigo-600 hover:text-indigo-900">
                <i class="fas fa-arrow-right text-xl ml-2"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mr-3">👁️ معاينة الملف</h1>
        </div>

        <div class="mb-4 p-4 bg-gray-50 rounded-lg">
            <div class="font-bold text-lg">{{ $file->file_name }}</div>
            <div class="text-sm text-gray-500">الحجم: {{ $file->file_size }} | التحميلات: {{ $file->downloads_count }}/{{ $file->download_limit ?? '∞' }}</div>
        </div>

        @if($can_preview)
            <div class="bg-gray-100 rounded-lg p-4 text-center">
                @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif']))
                    <img src="data:image/{{ $extension }};base64,{{ $content }}" 
                         class="max-w-full max-h-96 mx-auto rounded-lg" alt="{{ $file->file_name }}">
                @elseif($extension == 'pdf')
                    <embed src="data:application/pdf;base64,{{ $content }}" 
                           type="application/pdf" width="100%" height="500px">
                @elseif($extension == 'txt')
                    <pre class="text-left p-4 bg-white rounded-lg overflow-auto max-h-96">{{ base64_decode($content) }}</pre>
                @else
                    <div class="text-gray-500 py-8">
                        <i class="fas fa-file text-4xl block mb-2"></i>
                        <p>لا يمكن معاينة هذا النوع من الملفات</p>
                        <a href="{{ route('secureshare.download', $file->share_token) }}" 
                           class="inline-block mt-4 bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                            <i class="fas fa-download ml-2"></i> تحميل الملف
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div class="text-center py-12 bg-gray-50 rounded-lg">
                <i class="fas fa-file text-6xl text-gray-400 mb-4"></i>
                <p class="text-gray-600">لا يمكن معاينة هذا النوع من الملفات</p>
                <a href="{{ route('secureshare.download', $file->share_token) }}" 
                   class="inline-block mt-4 bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-download ml-2"></i> تحميل الملف
                </a>
            </div>
        @endif
    </div>
</div>
@endsection