@extends('layouts.app')

@section('title', 'آراء العملاء - CyberHub')

@section('content')
<style>
    .testimonial-card {
        background: rgba(18, 18, 26, 0.6);
        border: 1px solid rgba(0, 255, 136, 0.04);
        border-radius: 20px;
        padding: 24px;
        transition: all 0.3s;
    }
    .testimonial-card:hover {
        border-color: rgba(0, 255, 136, 0.12);
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
    }
    .testimonial-card .stars {
        color: #fbbf24;
        font-size: 1.2rem;
        letter-spacing: 2px;
    }
    .testimonial-card .user-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00ff88, #00cc66);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        font-weight: 700;
        color: #0a0a0f;
        flex-shrink: 0;
    }
    .testimonial-card .user-name {
        font-weight: 600;
        color: #e8e8f0;
    }
    .testimonial-card .user-date {
        font-size: 0.75rem;
        color: #8892a0;
    }
    .testimonial-card .message {
        color: #e8e8f0;
        font-size: 1rem;
        line-height: 1.7;
        margin-top: 8px;
        padding: 12px 16px;
        background: rgba(0, 0, 0, 0.2);
        border-radius: 12px;
        border-right: 3px solid #00ff88;
    }

    .stat-box {
        background: rgba(18, 18, 26, 0.5);
        border: 1px solid rgba(0, 255, 136, 0.04);
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s;
    }
    .stat-box:hover {
        border-color: rgba(0, 255, 136, 0.1);
        transform: translateY(-4px);
    }
    .stat-box .num {
        font-size: 2rem;
        font-weight: 800;
        color: #00ff88;
    }
    .stat-box .label {
        color: #8892a0;
        font-size: 0.85rem;
        margin-top: 2px;
    }
    .stat-box .num-yellow { color: #fbbf24; }
</style>

<div class="max-w-4xl mx-auto">
    <div class="soft-card">
        <div class="text-center mb-8">
            <div class="text-5xl mb-3">💬</div>
            <h1 class="text-3xl font-bold text-[#e8e8f0]">آراء العملاء</h1>
            <p class="text-[#8892a0] mt-2">ما يقوله مستخدمونا عن CyberHub</p>
        </div>

        <!-- ===== إحصائيات التقييمات ===== -->
        @if(isset($stats))
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
            <div class="stat-box">
                <div class="num">{{ $stats['total'] }}</div>
                <div class="label">إجمالي التقييمات</div>
            </div>
            <div class="stat-box">
                <div class="num num-yellow">{{ $stats['average'] }}</div>
                <div class="label">متوسط التقييم</div>
            </div>
            <div class="stat-box">
                <div class="num num-yellow">{{ $stats['five_star'] }}</div>
                <div class="label">⭐ 5 نجوم</div>
            </div>
            <div class="stat-box">
                <div class="num num-yellow">{{ $stats['four_star'] }}</div>
                <div class="label">⭐ 4 نجوم</div>
            </div>
        </div>
        @endif

        <!-- ===== عرض التقييمات ===== -->
        @if($feedbacks->count() > 0)
            <div class="space-y-4">
                @foreach($feedbacks as $feedback)
                <div class="testimonial-card">
                    <div class="flex items-start gap-4">
                        <div class="user-avatar">
                            {{ strtoupper(substr($feedback->user->name, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-wrap justify-between items-start">
                                <div>
                                    <div class="user-name">{{ $feedback->user->name }}</div>
                                    <div class="user-date">{{ $feedback->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="stars">
                                    @for($i=1; $i<=5; $i++)
                                        <span class="{{ $i <= $feedback->rating ? 'fas fa-star' : 'far fa-star' }}"></span>
                                    @endfor
                                </div>
                            </div>
                            @if($feedback->message)
                                <div class="message">"{{ $feedback->message }}"</div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-6xl mb-4">💬</div>
                <h3 class="text-xl font-semibold text-[#e8e8f0]">لا توجد آراء حتى الآن</h3>
                <p class="text-[#8892a0] mt-2">كن أول من يقيم الموقع!</p>
                <a href="{{ route('dashboard') }}" class="inline-block mt-4 btn-primary">
                    <i class="fas fa-home ml-2"></i>
                    العودة للرئيسية
                </a>
            </div>
        @endif

        <!-- ===== زر العودة ===== -->
        @if($feedbacks->count() > 0)
        <div class="mt-6 text-center">
            <a href="{{ route('dashboard') }}" class="btn-primary inline-block">
                <i class="fas fa-home ml-2"></i>
                العودة للرئيسية
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
