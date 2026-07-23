@extends('layouts.app')

@section('title', 'تاريخ الفحوصات - VaultCheck')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="flex items-center mb-6">
            <a href="{{ route('vaultcheck.index') }}" class="text-indigo-600 hover:text-indigo-900">
                <i class="fas fa-arrow-right text-xl ml-2"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mr-3">📋 تاريخ الفحوصات</h1>
        </div>

        @if($history->count() > 0)
            <div class="space-y-4">
                @foreach($history as $check)
                <div class="border-b border-gray-200 pb-4 last:border-0">
                    <div class="flex justify-between items-center">
                        <div>
                            <div class="font-semibold text-gray-800">{{ $check->email }}</div>
                            <div class="text-sm text-gray-500">
                                <i class="fas fa-calendar ml-1"></i>
                                {{ $check->checked_at->format('Y-m-d H:i:s') }}
                            </div>
                        </div>
                        <div>
                            @if($check->breaches_found > 0)
                                <span class="px-4 py-2 bg-red-100 text-red-700 rounded-full text-sm font-semibold">
                                    <i class="fas fa-exclamation-triangle ml-1"></i>
                                    {{ $check->breaches_found }} تسريب
                                </span>
                            @else
                                <span class="px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                    <i class="fas fa-check-circle ml-1"></i>
                                    آمن
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-6xl mb-4">📭</div>
                <h3 class="text-xl font-semibold text-gray-700">لا توجد فحوصات سابقة</h3>
                <p class="text-gray-500 mt-2">قم بإجراء أول فحص الآن</p>
                <a href="{{ route('vaultcheck.index') }}"
                   class="inline-block mt-4 bg-indigo-600 text-white px-6 py-3 rounded-xl hover:bg-indigo-700 transition">
                    <i class="fas fa-search ml-2"></i>
                    فحص بريد إلكتروني
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
