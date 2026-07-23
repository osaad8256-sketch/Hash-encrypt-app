@extends('layouts.app')

@section('title', 'AnonMail - بريد مؤقت')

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
</style>

<div class="max-w-4xl mx-auto">
    <div class="soft-card fade-up">
        <div class="text-center mb-8">
            <div class="text-6xl mb-4 float-soft">📧</div>
            <h1 class="text-3xl font-bold text-[#e8e8f0]">AnonMail</h1>
            <p class="text-[#8892a0] mt-2">بريد إلكتروني مؤقت لحماية خصوصيتك</p>
        </div>

        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('anonmail.create') }}" class="mb-6 fade-up">
            @csrf
            <button type="submit" class="w-full btn-primary text-center text-lg">
                <i class="fas fa-plus-circle ml-2"></i>
                إنشاء بريد مؤقت جديد
            </button>
        </form>

        @if(isset($emails) && $emails->count() > 0)
            <div class="space-y-3 fade-up">
                <h3 class="font-bold text-[#e8e8f0] text-lg mb-3">📬 بريدك المؤقت:</h3>
                @foreach($emails as $email)
                <div class="flex justify-between items-center p-4 bg-[#12121a] rounded-xl border border-[#1a1a2e] hover:border-[#00ff88]/30 transition">
                    <div>
                        <div class="font-semibold text-[#e8e8f0]">{{ $email->email_address }}</div>
                        <div class="text-sm text-[#8892a0]">
                            <i class="fas fa-clock ml-1"></i>
                            ينتهي: {{ $email->expires_at->diffForHumans() }}
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('anonmail.inbox', $email->email_address) }}" 
                           class="bg-[#00ff88] text-[#0a0a0f] px-4 py-2 rounded-lg hover:bg-[#00cc66] transition text-sm font-semibold">
                            <i class="fas fa-inbox ml-1"></i>
                            الوارد
                        </a>
                        <form method="POST" action="{{ route('anonmail.destroy', $email->id) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500/20 text-red-400 px-4 py-2 rounded-lg hover:bg-red-500/30 transition text-sm"
                                    onclick="return confirm('هل أنت متأكد من حذف هذا البريد؟')">
                                <i class="fas fa-trash ml-1"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 bg-[#12121a] rounded-xl border border-[#1a1a2e] fade-up">
                <div class="text-6xl mb-4">📭</div>
                <h3 class="text-xl font-semibold text-[#e8e8f0]">لا يوجد بريد مؤقت</h3>
                <p class="text-[#8892a0] mt-2">اضغط على الزر أعلاه للبدء</p>
            </div>
        @endif
    </div>
</div>
@endsection