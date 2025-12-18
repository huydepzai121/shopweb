<section>
    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="row">
            <!-- Current Password -->
            <div class="col-12 mb-4">
                <label for="update_password_current_password" class="form-label" style="font-weight: 500; color: #374151; font-size: 0.875rem;">
                    Mật khẩu hiện tại <span class="text-danger">*</span>
                </label>
                <input type="password"
                       id="update_password_current_password"
                       name="current_password"
                       class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                       autocomplete="current-password"
                       placeholder="Nhập mật khẩu hiện tại"
                       style="padding: 0.75rem 1rem; border-radius: 0.5rem; border-color: #D1D5DB;">
                @error('current_password', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- New Password -->
            <div class="col-md-6 mb-4">
                <label for="update_password_password" class="form-label" style="font-weight: 500; color: #374151; font-size: 0.875rem;">
                    Mật khẩu mới <span class="text-danger">*</span>
                </label>
                <input type="password"
                       id="update_password_password"
                       name="password"
                       class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                       autocomplete="new-password"
                       placeholder="Nhập mật khẩu mới"
                       style="padding: 0.75rem 1rem; border-radius: 0.5rem; border-color: #D1D5DB;">
                @error('password', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text" style="font-size: 0.75rem; color: #6B7280;">
                    Tối thiểu 8 ký tự, bao gồm chữ hoa, chữ thường và số
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="col-md-6 mb-4">
                <label for="update_password_password_confirmation" class="form-label" style="font-weight: 500; color: #374151; font-size: 0.875rem;">
                    Xác nhận mật khẩu mới <span class="text-danger">*</span>
                </label>
                <input type="password"
                       id="update_password_password_confirmation"
                       name="password_confirmation"
                       class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror"
                       autocomplete="new-password"
                       placeholder="Nhập lại mật khẩu mới"
                       style="padding: 0.75rem 1rem; border-radius: 0.5rem; border-color: #D1D5DB;">
                @error('password_confirmation', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn" style="padding: 0.625rem 1.5rem; border-radius: 0.5rem; font-weight: 500; background-color: #F59E0B; color: white; border: none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2" style="display: inline-block; vertical-align: middle;">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                Cập nhật mật khẩu
            </button>

            @if (session('status') === 'password-updated')
                <span class="text-success" style="font-size: 0.875rem; font-weight: 500;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1" style="display: inline-block; vertical-align: middle;">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    Đã cập nhật mật khẩu
                </span>
            @endif
        </div>
    </form>
</section>
