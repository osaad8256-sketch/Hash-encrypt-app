<section>
    <header>
        <h2 class="text-lg font-medium text-[#e8e8f0]">
            {{ __('تغيير كلمة المرور') }}
        </h2>

        <p class="mt-1 text-sm text-[#8892a0]">
            {{ __('تأكد من استخدام كلمة مرور قوية وفريدة') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <!-- ===== كلمة المرور الحالية ===== -->
        <div>
            <x-input-label for="update_password_current_password" :value="__('كلمة المرور الحالية')" class="text-[#e8e8f0]" />
            <x-text-input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="mt-1 block w-full input-dark"
                autocomplete="current-password"
                placeholder="••••••••"
            />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <!-- ===== كلمة المرور الجديدة ===== -->
        <div>
            <x-input-label for="update_password_password" :value="__('كلمة المرور الجديدة')" class="text-[#e8e8f0]" />
            <x-text-input
                id="update_password_password"
                name="password"
                type="password"
                class="mt-1 block w-full input-dark"
                autocomplete="new-password"
                placeholder="•••••••• (8 أحرف على الأقل)"
            />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <!-- ===== تأكيد كلمة المرور ===== -->
        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('تأكيد كلمة المرور')" class="text-[#e8e8f0]" />
            <x-text-input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-1 block w-full input-dark"
                autocomplete="new-password"
                placeholder="••••••••"
            />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- ===== أزرار ===== -->
        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary">
                <i class="fas fa-save ml-2"></i>
                {{ __('حفظ') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-[#00ff88]"
                >{{ __('تم الحفظ.') }}</p>
            @endif
        </div>
    </form>
</section>
