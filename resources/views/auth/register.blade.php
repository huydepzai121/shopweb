<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <x-input-label for="name" :value="__('messages.name')" />
            <x-text-input id="name" class="form-control form-control-lg mt-2" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="{{ __('messages.name_placeholder') ?? 'Nguyễn Văn A' }}" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mb-4">
            <x-input-label for="email" :value="__('messages.email')" />
            <x-text-input id="email" class="form-control form-control-lg mt-2" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="{{ __('messages.email_placeholder') ?? 'name@example.com' }}" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <x-input-label for="password" :value="__('messages.password')" />
            <x-text-input id="password" class="form-control form-control-lg mt-2"
                            type="password"
                            name="password"
                            required autocomplete="new-password"
                            placeholder="{{ __('messages.password_placeholder') ?? '••••••••' }}" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <x-input-label for="password_confirmation" :value="__('messages.confirm_password')" />
            <x-text-input id="password_confirmation" class="form-control form-control-lg mt-2"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password"
                            placeholder="{{ __('messages.password_placeholder') ?? '••••••••' }}" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Register Button -->
        <div class="d-grid mb-4">
            <x-primary-button class="btn btn-primary btn-lg" style="padding: 0.75rem 1.5rem; font-size: 0.9375rem; font-weight: 600; border-radius: 0.5rem;">
                {{ __('messages.register') }}
            </x-primary-button>
        </div>

        <!-- Login Link -->
        <div class="text-center">
            <p class="mb-0" style="font-size: 0.875rem; color: #6B7280;">
                {{ __('messages.already_registered') }}
                <a href="{{ route('login') }}" class="text-decoration-none fw-semibold" style="color: #2E7AE6; margin-left: 0.25rem;">
                    {{ __('messages.login_now') ?? 'Đăng nhập ngay' }}
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
