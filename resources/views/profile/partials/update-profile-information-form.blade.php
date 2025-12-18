<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="row">
            <!-- Name -->
            <div class="col-md-6 mb-4">
                <label for="name" class="form-label" style="font-weight: 500; color: #374151; font-size: 0.875rem;">
                    Họ và tên <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $user->name) }}"
                       required
                       autofocus
                       autocomplete="name"
                       placeholder="Nhập họ và tên"
                       style="padding: 0.75rem 1rem; border-radius: 0.5rem; border-color: #D1D5DB;">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="col-md-6 mb-4">
                <label for="email" class="form-label" style="font-weight: 500; color: #374151; font-size: 0.875rem;">
                    Email <span class="text-danger">*</span>
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $user->email) }}"
                       required
                       autocomplete="username"
                       placeholder="name@example.com"
                       style="padding: 0.75rem 1rem; border-radius: 0.5rem; border-color: #D1D5DB;">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2 p-3 rounded" style="background-color: #FEF3C7; border: 1px solid #F59E0B;">
                        <p class="mb-0" style="font-size: 0.8125rem; color: #92400E;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1" style="display: inline-block; vertical-align: middle;">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            Email chưa được xác thực.
                            <button form="send-verification" class="btn btn-link p-0 ms-1" style="font-size: 0.8125rem; color: #2E7AE6; text-decoration: underline;">
                                Gửi lại email xác thực
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 mb-0" style="font-size: 0.8125rem; color: #10B981; font-weight: 500;">
                                ✓ Đã gửi link xác thực mới đến email của bạn.
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary" style="padding: 0.625rem 1.5rem; border-radius: 0.5rem; font-weight: 500;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2" style="display: inline-block; vertical-align: middle;">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                    <polyline points="7 3 7 8 15 8"></polyline>
                </svg>
                Lưu thay đổi
            </button>

            @if (session('status') === 'profile-updated')
                <span class="text-success" style="font-size: 0.875rem; font-weight: 500;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1" style="display: inline-block; vertical-align: middle;">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    Đã lưu thành công
                </span>
            @endif
        </div>
    </form>
</section>
