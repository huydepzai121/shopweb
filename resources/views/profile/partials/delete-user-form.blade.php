<section>
    <div class="p-3 rounded mb-4" style="background-color: #FEF2F2; border: 1px solid #FEE2E2;">
        <div class="d-flex">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2" class="me-2 flex-shrink-0" style="margin-top: 2px;">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div>
                <p class="mb-0" style="font-size: 0.875rem; color: #991B1B; font-weight: 500;">Cảnh báo</p>
                <p class="mb-0" style="font-size: 0.8125rem; color: #7F1D1D;">
                    Khi tài khoản bị xóa, tất cả dữ liệu và tài nguyên sẽ bị xóa vĩnh viễn.
                    Hãy tải xuống dữ liệu cần thiết trước khi thực hiện.
                </p>
            </div>
        </div>
    </div>

    <button type="button"
            class="btn btn-danger"
            data-bs-toggle="modal"
            data-bs-target="#deleteAccountModal"
            style="padding: 0.625rem 1.5rem; border-radius: 0.5rem; font-weight: 500;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2" style="display: inline-block; vertical-align: middle;">
            <polyline points="3 6 5 6 21 6"></polyline>
            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
        </svg>
        Xóa tài khoản
    </button>

    <!-- Delete Account Modal -->
    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 0.75rem; border: none;">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="modal-header border-bottom" style="padding: 1.25rem 1.5rem;">
                        <div class="d-flex align-items-center">
                            <div class="d-flex align-items-center justify-content-center rounded"
                                 style="width: 40px; height: 40px; background-color: #FEE2E2; margin-right: 1rem;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                            </div>
                            <h5 class="modal-title mb-0" id="deleteAccountModalLabel" style="color: #222222; font-weight: 600;">
                                Xác nhận xóa tài khoản
                            </h5>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body" style="padding: 1.5rem;">
                        <p style="color: #666666; font-size: 0.875rem; margin-bottom: 1.5rem;">
                            Bạn có chắc chắn muốn xóa tài khoản? Hành động này không thể hoàn tác.
                            Vui lòng nhập mật khẩu để xác nhận.
                        </p>

                        <div class="mb-0">
                            <label for="delete_password" class="form-label" style="font-weight: 500; color: #374151; font-size: 0.875rem;">
                                Mật khẩu <span class="text-danger">*</span>
                            </label>
                            <input type="password"
                                   id="delete_password"
                                   name="password"
                                   class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                                   placeholder="Nhập mật khẩu để xác nhận"
                                   style="padding: 0.75rem 1rem; border-radius: 0.5rem; border-color: #D1D5DB;">
                            @error('password', 'userDeletion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="modal-footer border-top" style="padding: 1rem 1.5rem;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="padding: 0.5rem 1rem; border-radius: 0.5rem;">
                            Hủy bỏ
                        </button>
                        <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 500;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1" style="display: inline-block; vertical-align: middle;">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                            Xóa tài khoản
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@if($errors->userDeletion->isNotEmpty())
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modal = new bootstrap.Modal(document.getElementById('deleteAccountModal'));
        modal.show();
    });
</script>
@endpush
@endif
