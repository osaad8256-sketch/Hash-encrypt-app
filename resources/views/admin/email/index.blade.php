@extends('admin.layouts.app')

@section('title', 'Send Emails')
@section('page_title', '📧 Send Emails to Users')

@section('content')
<style>
    .fade-up {
        opacity: 0;
        transform: translateY(30px);
        animation: fadeUp 0.7s ease forwards;
    }
    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="soft-card fade-up max-w-3xl mx-auto">
    <h3 class="text-xl font-bold text-[#e8e8f0] mb-6">📧 Send Email</h3>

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

    <!-- ===== Search Bar ===== -->
    <div class="mb-4">
        <form method="GET" action="{{ route('admin.email.index') }}" class="flex gap-2">
            <div class="flex-1 relative">
                <input type="text" name="search"
                       value="{{ $search ?? '' }}"
                       placeholder="🔍 Search by name or email..."
                       class="w-full px-4 py-2.5 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]">
            </div>
            <button type="submit"
                    class="btn-primary text-sm py-2 px-5">
                <i class="fas fa-search"></i> Search
            </button>
            @if(isset($search) && $search)
                <a href="{{ route('admin.email.index') }}"
                   class="bg-[#1a1a2e] hover:bg-[#2a2a44] text-[#8892a0] px-4 py-2 rounded-lg transition text-sm flex items-center">
                    <i class="fas fa-times"></i> Clear
                </a>
            @endif
        </form>
        @if(isset($search) && $search)
            <p class="text-xs text-[#8892a0] mt-2">
                <i class="fas fa-info-circle"></i>
                Showing results for: <strong class="text-[#e8e8f0]">"{{ $search }}"</strong>
                ({{ $users->count() }} found)
            </p>
        @endif
    </div>

    <form method="POST" action="{{ route('admin.email.send') }}" class="space-y-4">
        @csrf

        <!-- ===== Select Recipients ===== -->
        <div>
            <label class="block text-[#8892a0] font-semibold mb-2">
                👥 Select Recipients <span class="text-red-500">*</span>
            </label>

            @if($users->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 bg-[#12121a] border border-[#1a1a2e] rounded-xl p-4 max-h-64 overflow-y-auto">
                    <label class="flex items-center gap-2 text-[#e8e8f0] cursor-pointer hover:bg-[#1a1a2e] p-2 rounded">
                        <input type="checkbox" id="select-all" class="text-[#00ff88] rounded">
                        <span class="font-bold text-[#00ff88]">✅ Select All</span>
                        <span class="text-xs text-[#8892a0]">({{ $users->count() }})</span>
                    </label>
                    @foreach($users as $user)
                    <label class="flex items-center gap-2 text-[#e8e8f0] cursor-pointer hover:bg-[#1a1a2e] p-2 rounded">
                        <input type="checkbox" name="recipients[]" value="{{ $user->id }}" class="user-checkbox text-[#00ff88] rounded">
                        <span>{{ $user->name }} <span class="text-[#8892a0] text-sm">({{ $user->email }})</span></span>
                    </label>
                    @endforeach
                </div>
            @else
                <div class="bg-[#12121a] border border-[#1a1a2e] rounded-xl p-8 text-center text-[#8892a0]">
                    <i class="fas fa-users text-4xl block mb-2 text-[#4a5568]"></i>
                    <p>No users found matching "<strong class="text-[#e8e8f0]">{{ $search }}</strong>"</p>
                    <a href="{{ route('admin.email.index') }}" class="text-[#00ff88] hover:underline text-sm mt-2 inline-block">
                        <i class="fas fa-arrow-left"></i> Show all users
                    </a>
                </div>
            @endif

            @error('recipients')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- ===== Subject ===== -->
        <div>
            <label class="block text-[#8892a0] font-semibold mb-2">
                📝 Subject <span class="text-red-500">*</span>
            </label>
            <input type="text" name="subject" required
                   placeholder="Email subject..."
                   class="w-full px-4 py-3 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]">
            @error('subject')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- ===== Message ===== -->
        <div>
            <label class="block text-[#8892a0] font-semibold mb-2">
                📄 Message <span class="text-red-500">*</span>
            </label>
            <textarea name="message" rows="8" required
                      placeholder="Write your message here... You can use HTML for formatting"
                      class="w-full px-4 py-3 bg-[#12121a] border border-[#1a1a2e] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00ff88] focus:border-transparent transition text-[#e8e8f0] placeholder-[#4a5568]"></textarea>
            @error('message')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- ===== Footer ===== -->
        <div class="flex justify-between items-center p-4 bg-[#1a1a2e] rounded-xl">
            <span class="text-[#8892a0]">
                Selected: <span id="selected-count" class="text-[#00ff88] font-bold">0</span> users
            </span>
            <button type="submit"
                    class="btn-primary text-center text-lg glow-pulse">
                <i class="fas fa-paper-plane ml-2"></i>
                Send Email
            </button>
        </div>
    </form>
</div>

<script>
    // ===== Update selected count =====
    document.querySelectorAll('.user-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateCount);
    });

    document.getElementById('select-all')?.addEventListener('change', function() {
        document.querySelectorAll('.user-checkbox').forEach(cb => {
            cb.checked = this.checked;
        });
        updateCount();
    });

    function updateCount() {
        const checked = document.querySelectorAll('.user-checkbox:checked').length;
        document.getElementById('selected-count').textContent = checked;
    }

    // ===== Auto-select all when search results are few =====
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('.user-checkbox');
        if (checkboxes.length > 0 && checkboxes.length <= 5) {
            checkboxes.forEach(cb => cb.checked = true);
            updateCount();
        }
    });
</script>
@endsection
