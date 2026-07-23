@extends('layouts.app')

@section('title', 'صندوق الوارد - AnonMail')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="flex items-center mb-6">
            <a href="{{ route('anonmail.index') }}" class="text-indigo-600 hover:text-indigo-900">
                <i class="fas fa-arrow-right text-xl ml-2"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mr-3">📬 صندوق الوارد</h1>
        </div>

        @if(isset($tempEmail))
        <div class="mb-4 p-4 bg-gray-50 rounded-xl">
            <div class="font-semibold text-gray-800">{{ $tempEmail->email_address }}</div>
            <div class="text-sm text-gray-500">
                <i class="fas fa-clock ml-1"></i>
                ينتهي: {{ $tempEmail->expires_at->diffForHumans() }}
                <span class="mx-2">|</span>
                <i class="fas fa-envelope ml-1"></i>
                {{ $localMessages->count() ?? 0 }} رسالة
            </div>
        </div>
        @endif

        @if(isset($localMessages) && $localMessages->count() > 0)
            <div class="space-y-3">
                @foreach($localMessages as $message)
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 hover:border-indigo-300 transition">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="font-semibold text-gray-800">
                                {{ $message->subject ?? '(بدون موضوع)' }}
                            </div>
                            <div class="text-sm text-gray-600 mt-1">
                                <i class="fas fa-user ml-1"></i>
                                من: {{ $message->sender ?? 'غير معروف' }}
                            </div>
                            <div class="text-sm text-gray-500 mt-2 p-3 bg-white rounded-lg border border-gray-100">
                                {{ $message->content }}
                            </div>
                        </div>
                        <div class="text-xs text-gray-400 whitespace-nowrap mr-3">
                            {{ $message->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16 bg-gray-50 rounded-xl border-2 border-dashed border-gray-300">
                <div class="text-6xl mb-4">📭</div>
                <h3 class="text-2xl font-bold text-gray-600">لا توجد رسائل</h3>
                <p class="text-gray-500 mt-2">لم يتم استقبال أي رسائل على هذا البريد المؤقت بعد</p>
                <p class="text-gray-400 text-sm mt-4">
                    <i class="fas fa-info-circle ml-1"></i>
                    يمكنك إرسال إيميل تجريبي من أي بريد آخر
                </p>
                <div class="mt-4 flex justify-center gap-3">
                    <button onclick="location.reload()" 
                            class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-sync-alt ml-1"></i>
                        تحديث
                    </button>
                    <a href="{{ route('anonmail.index') }}" 
                       class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                        <i class="fas fa-arrow-right ml-1"></i>
                        رجوع
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection