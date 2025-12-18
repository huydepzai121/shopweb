@extends('layouts.admin')

@section('title', 'Hồ sơ cá nhân')

@section('content')
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1" style="color: #222222; font-weight: 600;">Hồ sơ cá nhân</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0" style="font-size: 0.875rem;">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none" style="color: #2E7AE6;">Dashboard</a></li>
                    <li class="breadcrumb-item active" style="color: #666666;">Hồ sơ</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <!-- Left Column - Profile Info -->
        <div class="col-lg-4 mb-4">
            <!-- Profile Card -->
            <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
                <div class="card-body text-center p-4">
                    <!-- Avatar -->
                    <div class="mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                             style="width: 100px; height: 100px; background: linear-gradient(135deg, #2E7AE6 0%, #1B4C99 100%); font-size: 2.5rem; color: white; font-weight: 600;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    </div>

                    <!-- Name & Email -->
                    <h4 class="mb-1" style="color: #222222; font-weight: 600;">{{ $user->name }}</h4>
                    <p class="mb-3" style="color: #666666; font-size: 0.875rem;">{{ $user->email }}</p>

                    <!-- Role Badge -->
                    @if($user->roles->count() > 0)
                        <div class="mb-3">
                            @foreach($user->roles as $role)
                                <span class="badge" style="background-color: #EAF3FC; color: #2E7AE6; font-weight: 500; padding: 0.5rem 1rem; font-size: 0.75rem;">
                                    {{ ucfirst($role->name) }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    <!-- Stats -->
                    <div class="border-top pt-3 mt-3">
                        <div class="row text-center">
                            <div class="col-6 border-end">
                                <div style="font-size: 1.25rem; font-weight: 600; color: #222222;">
                                    {{ $user->created_at->diffInDays(now()) }}
                                </div>
                                <div style="font-size: 0.75rem; color: #666666;">Ngày hoạt động</div>
                            </div>
                            <div class="col-6">
                                <div style="font-size: 1.25rem; font-weight: 600; color: #222222;">
                                    {{ $user->email_verified_at ? '✓' : '✗' }}
                                </div>
                                <div style="font-size: 0.75rem; color: #666666;">Email xác thực</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Forms -->
        <div class="col-lg-8">
            <!-- Update Profile Information -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 0.75rem;">
                <div class="card-header bg-white border-bottom" style="border-radius: 0.75rem 0.75rem 0 0; padding: 1.25rem 1.5rem;">
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center rounded"
                             style="width: 40px; height: 40px; background-color: #EAF3FC; margin-right: 1rem;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2E7AE6" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #222222; font-weight: 600;">Thông tin cá nhân</h5>
                            <p class="mb-0" style="color: #666666; font-size: 0.8125rem;">Cập nhật tên và địa chỉ email của bạn</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 0.75rem;">
                <div class="card-header bg-white border-bottom" style="border-radius: 0.75rem 0.75rem 0 0; padding: 1.25rem 1.5rem;">
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center rounded"
                             style="width: 40px; height: 40px; background-color: #FEF3C7; margin-right: 1rem;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #222222; font-weight: 600;">Đổi mật khẩu</h5>
                            <p class="mb-0" style="color: #666666; font-size: 0.8125rem;">Sử dụng mật khẩu mạnh để bảo vệ tài khoản</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account -->
            <div class="card border-0 shadow-sm" style="border-radius: 0.75rem; border: 1px solid #FEE2E2 !important;">
                <div class="card-header bg-white border-bottom" style="border-radius: 0.75rem 0.75rem 0 0; padding: 1.25rem 1.5rem; border-color: #FEE2E2 !important;">
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center rounded"
                             style="width: 40px; height: 40px; background-color: #FEE2E2; margin-right: 1rem;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                <line x1="14" y1="11" x2="14" y2="17"></line>
                            </svg>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #EF4444; font-weight: 600;">Xóa tài khoản</h5>
                            <p class="mb-0" style="color: #666666; font-size: 0.8125rem;">Xóa vĩnh viễn tài khoản và tất cả dữ liệu</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
@endsection
