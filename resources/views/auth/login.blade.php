<x-guest-layout>
    <div x-data="{ tab: 'login' }">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800">Chat Aplication</h1>
            <p class="text-sm text-gray-500">Silakan masuk atau daftar akun baru</p>
        </div>

        <div class="flex mb-6 border-b">
            <button
                type="button"
                @click="tab = 'login'"
                :class="tab === 'login' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500'"
                class="w-1/2 py-2 border-b-2 font-semibold"
            >
                Masuk
            </button>

            <button
                type="button"
                @click="tab = 'register'"
                :class="tab === 'register' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500'"
                class="w-1/2 py-2 border-b-2 font-semibold"
            >
                Daftar
            </button>
        </div>

        <div x-show="tab === 'login'">
            <h2 class="text-xl font-bold mb-4 text-center">Masuk</h2>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <x-input-label for="login_email" value="Email" />
                    <x-text-input
                        id="login_email"
                        class="block mt-1 w-full"
                        type="email"
                        name="email"
                        required
                        autofocus
                        autocomplete="username"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="login_password" value="Kata Sandi" />
                    <x-text-input
                        id="login_password"
                        class="block mt-1 w-full"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="block mt-4">
                    <label class="inline-flex items-center">
                        <input
                            type="checkbox"
                            name="remember"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        >
                        <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
                    </label>
                </div>

                <div class="mt-4">
                    <x-primary-button class="w-full justify-center">
                        Masuk
                    </x-primary-button>
                </div>
            </form>
        </div>

        <div x-show="tab === 'register'" x-cloak>
            <h2 class="text-xl font-bold mb-4 text-center">Daftar Akun</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div>
                    <x-input-label for="name" value="Nama" />
                    <x-text-input
                        id="name"
                        class="block mt-1 w-full"
                        type="text"
                        name="name"
                        :value="old('name')"
                        required
                        autocomplete="name"
                    />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="register_email" value="Email" />
                    <x-text-input
                        id="register_email"
                        class="block mt-1 w-full"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autocomplete="username"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="register_password" value="Kata Sandi" />
                    <x-text-input
                        id="register_password"
                        class="block mt-1 w-full"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi" />
                    <x-text-input
                        id="password_confirmation"
                        class="block mt-1 w-full"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                    />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-primary-button class="w-full justify-center">
                        Daftar
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>