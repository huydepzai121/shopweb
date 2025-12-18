@extends('layouts.admin')

@section('title', 'Chi tiết Người dùng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Chi tiết: {{ $user->name }}</h1>
    <div class="btn-group">
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> Chỉnh sửa
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body text-center">
                <div class="avatar-lg bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h5 class="mb-1">{{ $user->name }}</h5>
                <p class="text-muted mb-2">{{ $user->email }}</p>
                @switch($user->role)
                    @case('admin')
                        <span class="badge bg-danger">Admin</span>
                        @break
                    @case('manager')
                        <span class="badge bg-warning">Quản lý</span>
                        @break
                    @default
                        <span class="badge bg-secondary">Nhân viên</span>
                @endswitch
                @if($user->is_active)
                    <span class="badge bg-success">Hoạt động</span>
                @else
                    <span class="badge bg-danger">Khóa</span>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Thông tin hệ thống</h6>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">ID:</dt>
                    <dd class="col-sm-7">{{ $user->id }}</dd>
                    <dt class="col-sm-5">Ngày tạo:</dt>
                    <dd class="col-sm-7">{{ $user->created_at->format('d/m/Y H:i') }}</dd>
                    <dt class="col-sm-5">Cập nhật:</dt>
                    <dd class="col-sm-7">{{ $user->updated_at->format('d/m/Y H:i') }}</dd>
                    <dt class="col-sm-5">Đăng nhập cuối:</dt>
                    <dd class="col-sm-7">{{ $user->last_login_at?->format('d/m/Y H:i') ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Thông tin liên hệ</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small">Họ tên</label>
                        <p class="mb-0 fw-medium">{{ $user->name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small">Email</label>
                        <p class="mb-0">{{ $user->email }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small">Số điện thoại</label>
                        <p class="mb-0">{{ $user->phone ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small">Vai trò</label>
                        <p class="mb-0">
                            @switch($user->role)
                                @case('admin')
                                    Admin
                                    @break
                                @case('manager')
                                    Quản lý
                                    @break
                                @default
                                    Nhân viên
                            @endswitch
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Quyền hạn</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @php
                        $permissions = [
                            'admin' => ['Quản lý người dùng', 'Quản lý shipper', 'Quản lý khách hàng', 'Quản lý sản phẩm', 'Quản lý đơn hàng', 'Cấu hình hệ thống'],
                            'manager' => ['Quản lý khách hàng', 'Quản lý sản phẩm', 'Quản lý đơn hàng', 'Xem báo cáo'],
                            'staff' => ['Xem đơn hàng', 'Cập nhật trạng thái đơn hàng'],
                        ];
                        $userPermissions = $permissions[$user->role] ?? [];
                    @endphp
                    @foreach($userPermissions as $permission)
                    <div class="col-md-6 mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        {{ $permission }}
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

