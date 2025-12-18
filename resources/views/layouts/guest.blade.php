<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    </head>
    <body style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
        <div class="min-h-screen d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); position: relative; overflow: hidden;">
            <!-- Decorative Background Elements -->
            <div style="position: absolute; top: -100px; right: -100px; width: 400px; height: 400px; background: rgba(255, 255, 255, 0.1); border-radius: 50%; filter: blur(60px);"></div>
            <div style="position: absolute; bottom: -150px; left: -150px; width: 500px; height: 500px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; filter: blur(80px);"></div>

            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-10 col-lg-8 col-xl-6">
                        <div class="card shadow-xl border-0" style="border-radius: 1rem; backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.98);">
                            <div class="card-body p-5">
                                <!-- Logo Section -->
                                <div class="text-center mb-5">
                                    <div class="d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px; background: linear-gradient(135deg, #2E7AE6 0%, #1B4C99 100%); border-radius: 1rem; box-shadow: 0 10px 30px rgba(46, 122, 230, 0.3);">
                                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="white" opacity="0.9"/>
                                            <path d="M2 17L12 22L22 17V12L12 17L2 12V17Z" fill="white"/>
                                            <path d="M2 12L12 17L22 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity="0.7"/>
                                        </svg>
                                    </div>
                                    <h3 class="fw-bold mb-2" style="color: #111827; font-size: 1.75rem;">{{ __('messages.welcome_back') ?? 'Chào mừng trở lại' }}</h3>
                                    <p class="text-muted mb-0" style="font-size: 0.9375rem;">{{ __('messages.login_subtitle') ?? 'Đăng nhập để tiếp tục vào hệ thống' }}</p>
                                </div>

                                <!-- Content Slot -->
                                {{ $slot }}
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="text-center mt-4">
                            <p class="text-white mb-0" style="font-size: 0.875rem; opacity: 0.9;">
                                © {{ date('Y') }} {{ config('app.name', 'Laravel') }}. {{ __('messages.all_rights_reserved') ?? 'All rights reserved' }}.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
