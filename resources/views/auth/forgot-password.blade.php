<x-guest-layout>
    <div class="mb-4" style="font-size: 0.875rem; color: #6B7280; line-height: 1.5;">
        {{ __('messages.forgot_password_message') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <x-input-label for="email" :value="__('messages.email')" />
            <x-text-input id="email" class="form-control form-control-lg mt-2" type="email" name="email" :value="old('email')" required autofocus placeholder="{{ __('messages.email_placeholder') ?? 'name@example.com' }}" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="d-grid mb-3">
            <x-primary-button class="btn btn-primary btn-lg" style="padding: 0.75rem 1.5rem; font-size: 0.9375rem; font-weight: 600; border-radius: 0.5rem;">
                {{ __('messages.send_reset_link') }}
            </x-primary-button>
        </div>

        <!-- Back to Login -->
        <div class="text-center">
            <a href="{{ route('login') }}" class="text-decoration-none" style="font-size: 0.875rem; color: #6B7280;">
                <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" style="display: inline-block; vertical-align: middle; margin-right: 0.25rem;">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                {{ __('messages.back_to_login') ?? 'Quay lại đăng nhập' }}
            </a>
        </div>
    </form>
</x-guest-layout>
