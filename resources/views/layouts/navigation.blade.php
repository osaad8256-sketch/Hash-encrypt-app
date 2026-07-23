<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 dark:bg-gray-900 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">
                        🛡️ CyberHub
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('الرئيسية') }}
                    </x-nav-link>
                    <x-nav-link :href="route('vaultpass.index')" :active="request()->routeIs('vaultpass*')">
                        {{ __('VaultPass') }}
                    </x-nav-link>
                    <x-nav-link :href="route('secureshare.index')" :active="request()->routeIs('secureshare*')">
                        {{ __('SecureShare') }}
                    </x-nav-link>
                    <x-nav-link :href="route('vaultcheck.index')" :active="request()->routeIs('vaultcheck*')">
                        {{ __('VaultCheck') }}
                    </x-nav-link>
                    <x-nav-link :href="route('phishguard.index')" :active="request()->routeIs('phishguard*')">
                        {{ __('PhishGuard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('anonmail.index')" :active="request()->routeIs('anonmail*')">
                        {{ __('AnonMail') }}
                    </x-nav-link>
                    <x-nav-link :href="route('passguard.index')" :active="request()->routeIs('passguard*')">
                        {{ __('PassGuard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('privacy.index')" :active="request()->routeIs('privacy*')">
                        {{ __('Privacy') }}
                    </x-nav-link>
                    <x-nav-link :href="route('shortener.index')" :active="request()->routeIs('shortener*')">
                        {{ __('Shortener') }}
                    </x-nav-link>
                    <x-nav-link :href="route('scanner.index')" :active="request()->routeIs('scanner*')">
                        {{ __('Scanner') }}
                    </x-nav-link>
                    @auth
                        @if(Auth::user()->is_admin)
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin*')" class="text-red-500">
                                {{ __('Admin') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <div class="flex items-center gap-3">
                        <a href="{{ route('profile.edit') }}"
                           class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition text-sm flex items-center gap-1">
                            <i class="fas fa-user-circle text-lg"></i>
                            <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 transition text-sm flex items-center gap-1">
                                <i class="fas fa-sign-out-alt"></i>
                                <span class="hidden sm:inline">{{ __('خروج') }}</span>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}" class="text-sm text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center gap-1">
                            <i class="fas fa-sign-in-alt"></i>
                            {{ __('دخول') }}
                        </a>
                        <a href="{{ route('register') }}" class="btn-primary text-sm py-2 px-5">
                            <i class="fas fa-user-plus ml-1"></i>
                            {{ __('تسجيل') }}
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-800 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('الرئيسية') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('vaultpass.index')" :active="request()->routeIs('vaultpass*')">
                {{ __('VaultPass') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('secureshare.index')" :active="request()->routeIs('secureshare*')">
                {{ __('SecureShare') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('vaultcheck.index')" :active="request()->routeIs('vaultcheck*')">
                {{ __('VaultCheck') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('phishguard.index')" :active="request()->routeIs('phishguard*')">
                {{ __('PhishGuard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('anonmail.index')" :active="request()->routeIs('anonmail*')">
                {{ __('AnonMail') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('passguard.index')" :active="request()->routeIs('passguard*')">
                {{ __('PassGuard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('privacy.index')" :active="request()->routeIs('privacy*')">
                {{ __('Privacy') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('shortener.index')" :active="request()->routeIs('shortener*')">
                {{ __('Shortener') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('scanner.index')" :active="request()->routeIs('scanner*')">
                {{ __('Scanner') }}
            </x-responsive-nav-link>
            @auth
                @if(Auth::user()->is_admin)
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin*')" class="text-red-500">
                        {{ __('Admin') }}
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-700">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile*')">
                        <i class="fas fa-user-circle ml-2"></i>
                        {{ __('الملف الشخصي') }}
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            <i class="fas fa-sign-out-alt ml-2"></i>
                            {{ __('خروج') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="px-4 space-y-2">
                    <a href="{{ route('login') }}" class="block w-full text-center bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                        {{ __('دخول') }}
                    </a>
                    <a href="{{ route('register') }}" class="block w-full text-center bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                        {{ __('تسجيل') }}
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>
