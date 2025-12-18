@extends('layouts.admin')

@section('title', 'Chỉnh sửa Người dùng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Chỉnh sửa: {{ $user->name }}</h1>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Họ tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label">Mật khẩu mới</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Để trống nếu không đổi mật khẩu</div>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Xác nhận mật khẩu</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="role" class="form-label">Vai trò <span class="text-danger">*</span></label>
                            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required @disabled($user->id === auth()->id())>
                                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                                <option value="manager" @selected(old('role', $user->role) === 'manager')>Quản lý</option>
                                <option value="staff" @selected(old('role', $user->role) === 'staff')>Nhân viên</option>
                            </select>
                            @if($user->id === auth()->id())
                                <input type="hidden" name="role" value="{{ $user->role }}">
                                <div class="form-text text-warning">Không thể thay đổi vai trò của chính mình</div>
                            @endif
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Số điện thoại</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $user->is_active)) @disabled($user->id === auth()->id())>
                            <label class="form-check-label" for="is_active">Kích hoạt tài khoản</label>
                            @if($user->id === auth()->id())
                                <input type="hidden" name="is_active" value="1">
                            @endif
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Cập nhật
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Avatar Upload Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Ảnh đại diện</h6>
            </div>
            <div class="card-body text-center">
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                     class="rounded-circle mb-3 border"
                     style="width: 120px; height: 120px; object-fit: cover;">

                <x-file-upload
                    name="avatar"
                    label=""
                    :currentImage="null"
                    :uploadUrl="route('admin.files.upload.avatar', ['model' => 'user', 'id' => $user->id])"
                    maxSize="2MB"
                />
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Thông tin</h6>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">ID:</dt>
                    <dd class="col-sm-7">{{ $user->id }}</dd>
                    <dt class="col-sm-5">Ngày tạo:</dt>
                    <dd class="col-sm-7">{{ $user->created_at->format('d/m/Y H:i') }}</dd>
                    <dt class="col-sm-5">Đăng nhập cuối:</dt>
                    <dd class="col-sm-7">{{ $user->last_login_at?->format('d/m/Y H:i') ?? '-' }}</dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Hướng dẫn</h6>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-2"><strong>Vai trò:</strong></p>
                <ul class="small text-muted mb-0">
                    <li><strong>Admin:</strong> Toàn quyền quản lý hệ thống</li>
                    <li><strong>Quản lý:</strong> Quản lý đơn hàng, khách hàng, sản phẩm</li>
                    <li><strong>Nhân viên:</strong> Xem và xử lý đơn hàng</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

