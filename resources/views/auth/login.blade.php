<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <x-input-label for="email" :value="__('messages.email')" />
            <x-text-input id="email" class="form-control form-control-lg mt-2" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="{{ __('messages.email_placeholder') ?? 'name@example.com' }}" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <x-input-label for="password" :value="__('messages.password')" />
            <x-text-input id="password" class="form-control form-control-lg mt-2"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="{{ __('messages.password_placeholder') ?? '••••••••' }}" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check">
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember" style="cursor: pointer;">
                <label for="remember_me" class="form-check-label" style="cursor: pointer; font-size: 0.875rem; color: #4B5563;">
                    {{ __('messages.remember_me') }}
                </label>
            </div>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-decoration-none" style="font-size: 0.875rem; color: #2E7AE6; font-weight: 500;">
                    {{ __('messages.forgot_password') }}
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <div class="d-grid mb-4">
            <x-primary-button class="btn btn-primary btn-lg" style="padding: 0.75rem 1.5rem; font-size: 0.9375rem; font-weight: 600; border-radius: 0.5rem;">
                {{ __('messages.login') }}
            </x-primary-button>
        </div>

        <!-- Register Link -->
        @if (Route::has('register'))
            <div class="text-center">
                <p class="mb-0" style="font-size: 0.875rem; color: #6B7280;">
                    {{ __('messages.dont_have_account') ?? 'Chưa có tài khoản?' }}
                    <a href="{{ route('register') }}" class="text-decoration-none fw-semibold" style="color: #2E7AE6; margin-left: 0.25rem;">
                        {{ __('messages.register_now') ?? 'Đăng ký ngay' }}
                    </a>
                </p>
            </div>
        @endif
    </form>
</x-guest-layout>
