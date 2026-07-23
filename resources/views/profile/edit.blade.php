@extends('layouts.app')

@section('title', 'الملف الشخصي - CyberHub')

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
    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }

    .profile-avatar {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00ff88, #00cc66);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.5rem;
        font-weight: 700;
        color: #0a0a0f;
        margin: 0 auto 16px;
        box-shadow: 0 0 40px rgba(0, 255, 136, 0.15);
        transition: all 0.3s;
        object-fit: cover;
        overflow: hidden;
        position: relative;
        border: 3px solid rgba(0, 255, 136, 0.2);
    }
    [data-theme="light"] .profile-avatar {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: #fff;
        box-shadow: 0 0 40px rgba(66, 153, 225, 0.15);
        border-color: rgba(66, 153, 225, 0.2);
    }
    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .profile-avatar:hover {
        transform: scale(1.05) rotate(-2deg);
        box-shadow: 0 0 60px rgba(0, 255, 136, 0.25);
    }
    [data-theme="light"] .profile-avatar:hover {
        box-shadow: 0 0 60px rgba(66, 153, 225, 0.25);
    }

    .section-divider {
        border: none;
        border-top: 1px solid rgba(0, 255, 136, 0.06);
        margin: 24px 0;
    }
    [data-theme="light"] .section-divider {
        border-top-color: rgba(0, 0, 0, 0.06);
    }

    .info-badge {
        display: inline-block;
        padding: 4px 14px;
        border-radius: 40px;
        font-size: 0.75rem;
        font-weight: 600;
        background: rgba(0, 255, 136, 0.1);
        color: #00ff88;
        border: 1px solid rgba(0, 255, 136, 0.1);
    }
    [data-theme="light"] .info-badge {
        background: rgba(66, 153, 225, 0.1);
        color: #4299e1;
        border-color: rgba(66, 153, 225, 0.1);
    }

    .avatar-upload-label {
        cursor: pointer;
        transition: all 0.3s;
        display: inline-block;
        padding: 8px 20px;
        border-radius: 40px;
        background: rgba(0, 255, 136, 0.1);
        color: #00ff88;
        border: 1px solid rgba(0, 255, 136, 0.15);
        font-size: 0.85rem;
        font-weight: 600;
    }
    .avatar-upload-label:hover {
        background: rgba(0, 255, 136, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 255, 136, 0.15);
    }
    [data-theme="light"] .avatar-upload-label {
        background: rgba(66, 153, 225, 0.1);
        color: #4299e1;
        border-color: rgba(66, 153, 225, 0.15);
    }
    [data-theme="light"] .avatar-upload-label:hover {
        background: rgba(66, 153, 225, 0.2);
        box-shadow: 0 4px 15px rgba(66, 153, 225, 0.15);
    }

    .avatar-preview-container {
        margin-top: 12px;
        padding: 12px;
        background: rgba(0, 0, 0, 0.2);
        border-radius: 16px;
        border: 1px dashed rgba(0, 255, 136, 0.2);
        display: none;
        align-items: center;
        gap: 16px;
    }
    .avatar-preview-container.show {
        display: flex;
    }
    [data-theme="light"] .avatar-preview-container {
        background: rgba(0, 0, 0, 0.04);
        border-color: rgba(66, 153, 225, 0.2);
    }
    .avatar-preview-container img {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #00ff88;
    }
    [data-theme="light"] .avatar-preview-container img {
        border-color: #4299e1;
    }
    .avatar-preview-container .file-name {
        color: #8892a0;
        font-size: 0.85rem;
    }
    .avatar-preview-container .remove-btn {
        color: #ef4444;
        cursor: pointer;
        font-size: 0.85rem;
        transition: all 0.3s;
        margin-right: auto;
    }
    .avatar-preview-container .remove-btn:hover {
        color: #dc2626;
        transform: scale(1.1);
    }
</style>

<div class="max-w-3xl mx-auto">
    <div class="soft-card fade-up" data-aos="fade-up">
        <!-- ===== صورة الملف الشخصي ===== -->
        <div class="text-center mb-6">
            <div class="profile-avatar" data-aos="zoom-in" data-aos-delay="100">
                @if(Auth::user()->avatar)
                    <img src="{{ asset('storage/avatars/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}">
                @else
                    {{ Auth::user()->getAvatarLetterAttribute() }}
                @endif
            </div>

            <h2 class="text-2xl font-bold text-[#e8e8f0]" data-aos="fade-up" data-aos-delay="150">
                {{ Auth::user()->name }}
            </h2>
            <p class="text-[#8892a0] text-sm" data-aos="fade-up" data-aos-delay="200">
                {{ Auth::user()->email }}
            </p>
            @if(Auth::user()->phone)
                <p class="text-[#8892a0] text-sm mt-1" data-aos="fade-up" data-aos-delay="250">
                    <i class="fas fa-phone ml-1"></i> {{ Auth::user()->phone }}
                </p>
            @endif

            <div class="mt-3 flex justify-center gap-2 flex-wrap" data-aos="fade-up" data-aos-delay="300">
                <span class="info-badge">
                    <i class="fas fa-calendar-alt ml-1"></i>
                    عضو منذ {{ Auth::user()->created_at->format('Y-m-d') }}
                </span>
                @if(Auth::user()->is_admin)
                    <span class="info-badge" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border-color: rgba(239, 68, 68, 0.1);">
                        <i class="fas fa-crown ml-1"></i> مدير
                    </span>
                @endif
                @if(Auth::user()->last_login_at)
                    <span class="info-badge" style="background: rgba(96, 165, 250, 0.1); color: #60a5fa; border-color: rgba(96, 165, 250, 0.1);">
                        <i class="fas fa-clock ml-1"></i>
                        آخر دخول:
                        @if(Auth::user()->last_login_at instanceof \Carbon\Carbon)
                            {{ Auth::user()->last_login_at->diffForHumans() }}
                        @else
                            {{ Auth::user()->last_login_at }}
                        @endif
                    </span>
                @endif
            </div>
        </div>

        <hr class="section-divider" data-aos="fade-up">

        <!-- ===== تحديث الملف الشخصي ===== -->
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PATCH')

            <h3 class="font-bold text-[#e8e8f0] text-lg mb-4" data-aos="fade-up">
                <i class="fas fa-user-edit ml-2 text-[#00ff88]"></i>
                تعديل البيانات الشخصية
            </h3>

            <!-- ===== الصورة الشخصية ===== -->
            <div data-aos="fade-up" data-aos-delay="50">
                <label class="block text-[#8892a0] font-semibold mb-2">
                    <i class="fas fa-image ml-1"></i> الصورة الشخصية
                </label>
                <div class="flex items-center gap-4 flex-wrap">
                    <label class="avatar-upload-label">
                        <i class="fas fa-upload ml-1"></i>
                        اختيار صورة
                        <input type="file" name="avatar" accept="image/*" class="hidden" onchange="previewAvatar(this)">
                    </label>
                    <span class="text-sm text-[#8892a0]" id="avatarFileName">لم يتم اختيار صورة</span>
                </div>
                <div class="avatar-preview-container" id="avatarPreviewContainer">
                    <img id="avatarPreviewImg" src="#" alt="معاينة الصورة">
                    <span class="file-name" id="avatarPreviewName">image.jpg</span>
                    <span class="remove-btn" onclick="removeAvatar()">
                        <i class="fas fa-times"></i> إزالة
                    </span>
                </div>
                @error('avatar')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- ===== الاسم ===== -->
            <div data-aos="fade-up" data-aos-delay="100">
                <label class="block text-[#8892a0] font-semibold mb-2">
                    <i class="fas fa-user ml-1"></i> الاسم <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required
                       class="input-dark" placeholder="أدخل اسمك الكامل">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- ===== البريد الإلكتروني ===== -->
            <div data-aos="fade-up" data-aos-delay="150">
                <label class="block text-[#8892a0] font-semibold mb-2">
                    <i class="fas fa-envelope ml-1"></i> البريد الإلكتروني <span class="text-red-500">*</span>
                </label>
                <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required
                       class="input-dark" placeholder="example@email.com">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- ===== رقم الهاتف ===== -->
            <div data-aos="fade-up" data-aos-delay="200">
                <label class="block text-[#8892a0] font-semibold mb-2">
                    <i class="fas fa-phone ml-1"></i> رقم الهاتف
                </label>
                <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}"
                       placeholder="01000000000"
                       class="input-dark">
                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- ===== نبذة تعريفية ===== -->
            <div data-aos="fade-up" data-aos-delay="250">
                <label class="block text-[#8892a0] font-semibold mb-2">
                    <i class="fas fa-info-circle ml-1"></i> نبذة تعريفية
                </label>
                <textarea name="bio" rows="3"
                          placeholder="اكتب نبذة عن نفسك..."
                          class="input-dark">{{ old('bio', Auth::user()->bio) }}</textarea>
                @error('bio')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-primary w-full text-center" data-aos="fade-up" data-aos-delay="300">
                <i class="fas fa-save ml-2"></i>
                تحديث البيانات
            </button>
        </form>

        <hr class="section-divider" data-aos="fade-up">

        <!-- ===== تحديث كلمة المرور ===== -->
        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <h3 class="font-bold text-[#e8e8f0] text-lg mb-4" data-aos="fade-up">
                <i class="fas fa-key ml-2 text-[#00ff88]"></i>
                تغيير كلمة المرور
            </h3>

            <div data-aos="fade-up" data-aos-delay="50">
                <label class="block text-[#8892a0] font-semibold mb-2">
                    <i class="fas fa-lock ml-1"></i> كلمة المرور الحالية <span class="text-red-500">*</span>
                </label>
                <input type="password" name="current_password" required
                       placeholder="••••••••"
                       class="input-dark">
                @error('current_password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div data-aos="fade-up" data-aos-delay="100">
                <label class="block text-[#8892a0] font-semibold mb-2">
                    <i class="fas fa-key ml-1"></i> كلمة المرور الجديدة <span class="text-red-500">*</span>
                </label>
                <input type="password" name="password" required
                       placeholder="•••••••• (8 أحرف على الأقل)"
                       class="input-dark">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div data-aos="fade-up" data-aos-delay="150">
                <label class="block text-[#8892a0] font-semibold mb-2">
                    <i class="fas fa-check-circle ml-1"></i> تأكيد كلمة المرور <span class="text-red-500">*</span>
                </label>
                <input type="password" name="password_confirmation" required
                       placeholder="••••••••"
                       class="input-dark">
            </div>

            <button type="submit" class="btn-primary w-full text-center" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-sync-alt ml-2"></i>
                تغيير كلمة المرور
            </button>
        </form>

        <hr class="section-divider" data-aos="fade-up">

        <!-- ===== حذف الحساب ===== -->
        <div class="bg-red-500/5 border border-red-500/10 rounded-xl p-4" data-aos="fade-up" data-aos-delay="50">
            <h3 class="font-bold text-red-400 text-lg mb-2">
                <i class="fas fa-exclamation-triangle ml-2"></i>
                حذف الحساب
            </h3>
            <p class="text-[#8892a0] text-sm mb-4">
                عند حذف حسابك، سيتم حذف جميع بياناتك نهائياً. هذا الإجراء لا يمكن التراجع عنه.
            </p>

            <button onclick="document.getElementById('deleteModal').classList.remove('hidden')"
                    class="bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-lg transition transform hover:scale-105">
                <i class="fas fa-trash-alt ml-2"></i>
                حذف الحساب
            </button>
        </div>
    </div>
</div>

<!-- ===== مودال تأكيد الحذف ===== -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-[#12121a] border border-red-500/20 rounded-2xl p-8 max-w-md w-full mx-4 shadow-2xl" data-aos="zoom-in">
        <div class="text-center mb-6">
            <div class="text-6xl mb-4 animate-pulse">⚠️</div>
            <h3 class="text-2xl font-bold text-[#e8e8f0]">تأكيد حذف الحساب</h3>
            <p class="text-[#8892a0] text-sm mt-2">
                هل أنت متأكد من رغبتك في حذف حسابك؟ هذا الإجراء لا يمكن التراجع عنه.
            </p>
        </div>

        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf
            @method('DELETE')

            <div class="mb-4">
                <label class="block text-[#8892a0] font-semibold mb-2">
                    <i class="fas fa-lock ml-1"></i> أدخل كلمة المرور لتأكيد الحذف <span class="text-red-500">*</span>
                </label>
                <input type="password" name="password" required
                       placeholder="••••••••"
                       class="input-dark">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('deleteModal').classList.add('hidden')"
                        class="flex-1 bg-[#1a1a2e] hover:bg-[#2a2a44] text-[#e8e8f0] font-semibold py-2.5 rounded-lg transition">
                    إلغاء
                </button>
                <button type="submit"
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 rounded-lg transition transform hover:scale-105">
                    <i class="fas fa-trash-alt ml-1"></i>
                    تأكيد الحذف
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // ===== معاينة الصورة قبل الرفع =====
    function previewAvatar(input) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const container = document.getElementById('avatarPreviewContainer');
                const img = document.getElementById('avatarPreviewImg');
                const name = document.getElementById('avatarPreviewName');

                img.src = e.target.result;
                name.textContent = file.name;
                container.classList.add('show');
                document.getElementById('avatarFileName').textContent = file.name;
            };
            reader.readAsDataURL(file);
        }
    }

    // ===== إزالة الصورة المختارة =====
    function removeAvatar() {
        document.getElementById('avatarPreviewContainer').classList.remove('show');
        document.getElementById('avatarFileName').textContent = 'لم يتم اختيار صورة';
        document.querySelector('input[name="avatar"]').value = '';
    }

    // ===== إغلاق المودال =====
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    });

    // ===== AOS Animation Init =====
    document.addEventListener('DOMContentLoaded', function() {
        // AOS initialized in layout
    });

    // ===== Toastr للرسائل =====
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('status') == 'profile-updated')
            toastr.success('تم تحديث الملف الشخصي بنجاح', '✅ نجاح');
        @endif

        @if(session('status') == 'password-updated')
            toastr.success('تم تغيير كلمة المرور بنجاح', '✅ نجاح');
        @endif

        @if($errors->any())
            @foreach($errors->all() as $error)
                toastr.error('{{ $error }}', '❌ خطأ');
            @endforeach
        @endif
    });
</script>
@endsection
