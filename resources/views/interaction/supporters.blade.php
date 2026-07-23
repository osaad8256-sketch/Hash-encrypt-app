@extends('layouts.app')

@section('title', 'الداعمون - CyberHub')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="soft-card">
        <h1 class="text-2xl font-bold text-[#e8e8f0] mb-6">🙏 الداعمون</h1>

        @if($supporters->count() > 0)
            <div class="space-y-3">
                @foreach($supporters as $support)
                <div class="flex justify-between items-center p-4 bg-[#12121a] rounded-xl border border-[#1a1a2e]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-[#00ff88] to-[#00cc66] flex items-center justify-center text-[#0a0a0f] font-bold">
                            {{ strtoupper(substr($support->display_name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-semibold text-[#e8e8f0]">{{ $support->display_name }}</div>
                            @if($support->message)
                                <div class="text-sm text-[#8892a0]">"{{ $support->message }}"</div>
                            @endif
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-[#00ff88] font-bold">${{ number_format($support->amount, 2) }}</div>
                        <div class="text-xs text-[#4a5568]">{{ $support->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-4">
                {{ $supporters->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-6xl mb-4">🙏</div>
                <h3 class="text-xl font-semibold text-[#e8e8f0]">لا يوجد داعمين حتى الآن</h3>
                <p class="text-[#8892a0] mt-2">كن أول من يدعم الموقع!</p>
            </div>
        @endif
    </div>
</div>
@endsection
