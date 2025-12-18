@extends('layouts.admin')

@section('title', 'Chỉnh sửa Shipper')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Chỉnh sửa Shipper: {{ $shipper->name }}</h1>
    <a href="{{ route('admin.shippers.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.shippers.update', $shipper) }}">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $shipper->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $shipper->phone) }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $shipper->email) }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">Trạng thái <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="active" @selected(old('status', $shipper->status) === 'active')>Hoạt động</option>
                                <option value="delivering" @selected(old('status', $shipper->status) === 'delivering')>Đang giao</option>
                                <option value="on_leave" @selected(old('status', $shipper->status) === 'on_leave')>Nghỉ phép</option>
                                <option value="blocked" @selected(old('status', $shipper->status) === 'blocked')>Đã khóa</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Địa chỉ</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $shipper->address) }}">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="license_plate" class="form-label">Biển số xe</label>
                            <input type="text" class="form-control @error('license_plate') is-invalid @enderror" id="license_plate" name="license_plate" value="{{ old('license_plate', $shipper->license_plate) }}">
                            @error('license_plate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="vehicle_type" class="form-label">Loại xe</label>
                            <select class="form-select @error('vehicle_type') is-invalid @enderror" id="vehicle_type" name="vehicle_type">
                                <option value="">-- Chọn loại xe --</option>
                                <option value="motorcycle" @selected(old('vehicle_type', $shipper->vehicle_type) === 'motorcycle')>Xe máy</option>
                                <option value="car" @selected(old('vehicle_type', $shipper->vehicle_type) === 'car')>Ô tô</option>
                                <option value="truck" @selected(old('vehicle_type', $shipper->vehicle_type) === 'truck')>Xe tải</option>
                            </select>
                            @error('vehicle_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Cập nhật
                        </button>
                        <a href="{{ route('admin.shippers.index') }}" class="btn btn-outline-secondary">Hủy</a>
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
                <img src="{{ $shipper->avatar_url }}" alt="{{ $shipper->name }}"
                     class="rounded-circle mb-3 border"
                     style="width: 120px; height: 120px; object-fit: cover;">

                <x-file-upload
                    name="avatar"
                    label=""
                    :currentImage="null"
                    :uploadUrl="route('admin.files.upload.avatar', ['model' => 'shipper', 'id' => $shipper->id])"
                    maxSize="2MB"
                />
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Thông tin</h6>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Mã:</dt>
                    <dd class="col-sm-7"><code>{{ $shipper->code }}</code></dd>
                    <dt class="col-sm-5">Đánh giá:</dt>
                    <dd class="col-sm-7"><span class="text-warning"><i class="bi bi-star-fill"></i></span> {{ number_format($shipper->rating, 1) }}</dd>
                    <dt class="col-sm-5">Tổng đơn:</dt>
                    <dd class="col-sm-7">{{ $shipper->total_orders }}</dd>
                    <dt class="col-sm-5">Ngày tạo:</dt>
                    <dd class="col-sm-7">{{ $shipper->created_at->format('d/m/Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection

