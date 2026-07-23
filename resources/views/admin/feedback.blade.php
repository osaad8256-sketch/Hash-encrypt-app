@extends('admin.layouts.app')

@section('title', 'تقييمات المستخدمين')
@section('page_title', '💙 تقييمات المستخدمين')

@section('content')
<div class="soft-card">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-[#12121a] p-4 rounded-xl text-center">
            <div class="text-3xl font-bold text-[#00ff88]">{{ $total }}</div>
            <div class="text-[#8892a0] text-sm">إجمالي التقييمات</div>
        </div>
        <div class="bg-[#12121a] p-4 rounded-xl text-center">
            <div class="text-3xl font-bold text-yellow-400">{{ $average }}</div>
            <div class="text-[#8892a0] text-sm">متوسط التقييم</div>
        </div>
        <div class="bg-[#12121a] p-4 rounded-xl text-center">
            <div class="text-3xl font-bold text-[#00ff88]">{{ $ratings->sum('count') }}</div>
            <div class="text-[#8892a0] text-sm">عدد المشاركات</div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="text-right">المستخدم</th>
                    <th class="text-right">التقييم</th>
                    <th class="text-right">الرسالة</th>
                    <th class="text-right">التاريخ</th>
                </tr>
            </thead>
            <tbody>
                @foreach($latest as $feedback)
                <tr>
                    <td>{{ $feedback->user->name }}</td>
                    <td>
                        @for($i=1; $i<=5; $i++)
                            <span class="text-{{ $i <= $feedback->rating ? 'yellow-400' : 'gray-500' }}">
                                ★
                            </span>
                        @endfor
                    </td>
                    <td>{{ $feedback->message ?? '-' }}</td>
                    <td>{{ $feedback->created_at->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
