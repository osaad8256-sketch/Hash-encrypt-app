@extends('layouts.app')

@section('title', 'AnonMail - بريد مؤقت')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-lg p-6">
        <h1 class="text-3xl font-bold text-center mb-2">📧 AnonMail</h1>
        <p class="text-center text-gray-600 mb-6">بريد إلكتروني مؤقت لحماية خصوصيتك</p>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('anonmail.create') }}" class="mb-6">
            @csrf
            <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 font-bold text-lg">
                ➕ إنشاء بريد مؤقت جديد
            </button>
        </form>

        @if(isset($emails) && $emails->count() > 0)
            <div>
                <h3 class="font-bold text-lg mb-3">📬 بريدك المؤقت:</h3>
                @foreach($emails as $email)
                <div class="border p-4 rounded-lg mb-3 flex justify-between items-center">
                    <div>
                        <div class="font-bold text-blue-600">{{ $email->email_address }}</div>
                        <div class="text-sm text-gray-500">ينتهي: {{ $email->expires_at->diffForHumans() }}</div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('anonmail.inbox', $email->email_address) }}"
                           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                            📥 الوارد
                        </a>
                        <form method="POST" action="{{ route('anonmail.destroy', $email->id) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 text-sm"
                                    onclick="return confirm('حذف البريد؟')">
                                🗑️
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 bg-gray-100 rounded-lg">
                <div class="text-6xl mb-4">📭</div>
                <h3 class="text-xl font-bold text-gray-600">لا يوجد بريد مؤقت</h3>
                <p class="text-gray-500">اضغط على الزر أعلاه للبدء</p>
            </div>
        @endif
    </div>
</div>
@endsection
