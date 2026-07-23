@extends('layouts.app')

@section('title', 'إضافة كلمة مرور جديدة - VaultPass')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <div class="flex items-center mb-6">
            <a href="{{ route('vaultpass.index') }}" class="text-indigo-600 hover:text-indigo-900">
                <i class="fas fa-arrow-right text-xl ml-2"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mr-3">➕ إضافة كلمة مرور جديدة</h1>
        </div>

        <form method="POST" action="{{ route('vaultpass.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-gray-700 font-semibold mb-2">🌐 اسم الموقع <span class="text-red-500">*</span></label>
                <input type="text" name="website_name" required
                       value="{{ old('website_name') }}"
                       placeholder="مثال: Facebook"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">🔗 رابط الموقع</label>
                <input type="url" name="website_url"
                       value="{{ old('website_url') }}"
                       placeholder="https://facebook.com"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">👤 اسم المستخدم <span class="text-red-500">*</span></label>
                <input type="text" name="username" required
                       value="{{ old('username') }}"
                       placeholder="example@email.com"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">🔑 كلمة المرور <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input type="password" name="password" id="password" required
                           value="{{ old('password') }}"
                           placeholder="أدخل كلمة المرور"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition pr-12">
                    <button type="button" onclick="togglePassword()" 
                            class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                        <i id="eyeIcon" class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="mt-2 flex gap-2">
                    <button type="button" onclick="generatePassword()" 
                            class="text-sm bg-indigo-100 text-indigo-700 px-4 py-2 rounded-lg hover:bg-indigo-200 transition">
                        <i class="fas fa-sync-alt ml-1"></i>
                        توليد كلمة مرور قوية
                    </button>
                    <button type="button" onclick="copyPassword()" 
                            class="text-sm bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition">
                        <i class="fas fa-copy ml-1"></i>
                        نسخ
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">📝 ملاحظات</label>
                <textarea name="notes" rows="3"
                          placeholder="أي ملاحظات إضافية..."
                          class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">{{ old('notes') }}</textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">📂 التصنيف</label>
                <select name="category" 
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                    <option value="سوشيال ميديا">سوشيال ميديا</option>
                    <option value="بنوك وبطاقات">بنوك وبطاقات</option>
                    <option value="إيميلات">إيميلات</option>
                    <option value="حسابات عمل">حسابات عمل</option>
                    <option value="اشتراكات">اشتراكات</option>
                    <option value="ألعاب">ألعاب</option>
                    <option value="أخرى">أخرى</option>
                </select>
            </div>

            <button type="submit" 
                    class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl hover:shadow-lg transition transform hover:scale-[1.02] font-semibold text-lg">
                <i class="fas fa-save ml-2"></i>
                حفظ كلمة المرور
            </button>
        </form>
    </div>
</div>

<script>
function togglePassword() {
    var input = document.getElementById('password');
    var icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
    }
}

function generatePassword() {
    // استخدام XMLHttpRequest بدلاً من fetch (أكثر توافقاً)
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '{{ route("vaultpass.generate") }}', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            var data = JSON.parse(xhr.responseText);
            if (data.password) {
                document.getElementById('password').value = data.password;
                document.getElementById('password').type = 'text';
                document.getElementById('eyeIcon').className = 'fas fa-eye-slash';
            }
        } else {
            alert('حدث خطأ أثناء توليد كلمة المرور');
        }
    };
    
    xhr.onerror = function() {
        alert('حدث خطأ في الاتصال');
    };
    
    xhr.send(JSON.stringify({ length: 16 }));
}

function copyPassword() {
    var password = document.getElementById('password').value;
    if (password) {
        navigator.clipboard.writeText(password).then(function() {
            var btn = document.querySelector('[onclick="copyPassword()"]');
            if (btn) {
                var originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check ml-1"></i> تم';
                setTimeout(function() {
                    btn.innerHTML = originalText;
                }, 1500);
            }
        }).catch(function() {
            // طريقة بديلة للنسخ
            var input = document.getElementById('password');
            input.select();
            document.execCommand('copy');
        });
    }
}
</script>
@endsection