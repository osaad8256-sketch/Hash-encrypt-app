@extends('admin.layouts.app')

@section('title', 'تعديل دور')
@section('page_title', '✏️ تعديل دور: ' . $role->display_name)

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
</style>

<div class="soft-card max-w-2xl mx-auto fade-up">
    <form method="POST" action="{{ route('admin.roles.update', $role->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-bold text-[#e8e8f0] mb-2">اسم الدور <span class="text-red-500">*</span></label>
            <input type="text" name="name" required value="{{ $role->name }}" class="input-dark">
        </div>

        <div class="mb-4">
            <label class="block font-bold text-[#e8e8f0] mb-2">الاسم المعروض <span class="text-red-500">*</span></label>
            <input type="text" name="display_name" required value="{{ $role->display_name }}" class="input-dark">
        </div>

        <div class="mb-4">
            <label class="block font-bold text-[#e8e8f0] mb-2">الوصف</label>
            <textarea name="description" rows="2" class="input-dark">{{ $role->description }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block font-bold text-[#e8e8f0] mb-2">الصلاحيات</label>
            <div class="grid grid-cols-2 gap-2">
                @foreach($permissions as $permission)
                <label class="flex items-center gap-2 p-2 border border-[#1a1a2e] rounded hover:bg-[#1a1a2e] cursor-pointer transition">
                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                        {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}
                        class="text-[#00ff88] rounded focus:ring-[#00ff88]">
                    <span class="text-sm text-[#e8e8f0]">{{ $permission->display_name }}</span>
                </label>
                @endforeach
            </div>
        </div>

        <button type="submit" class="w-full btn-primary text-center text-lg">
            <i class="fas fa-save ml-2"></i> تحديث الدور
        </button>
    </form>
</div>
@endsection