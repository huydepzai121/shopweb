@extends('layouts.admin')

@section('title', 'Chi tiết Shipper')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Chi tiết Shipper: {{ $shipper->name }}</h1>
    <div class="btn-group">
        <a href="{{ route('admin.shippers.edit', $shipper) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> Chỉnh sửa
        </a>
        <a href="{{ route('admin.shippers.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body text-center">
                <div class="avatar-lg bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                    {{ strtoupper(substr($shipper->name, 0, 1)) }}
                </div>
                <h5 class="mb-1">{{ $shipper->name }}</h5>
                <p class="text-muted mb-2"><code>{{ $shipper->code }}</code></p>
                <x-badge :status="$shipper->status" />
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Thống kê</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Đánh giá</span>
                    <span><i class="bi bi-star-fill text-warning"></i> {{ number_format($shipper->rating, 1) }}/5</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Tổng đơn hàng</span>
                    <span class="fw-bold">{{ $shipper->total_orders }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Ngày tham gia</span>
                    <span>{{ $shipper->created_at->format('d/m/Y') }}</span>
                </div>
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
                        <label class="form-label text-muted small">Số điện thoại</label>
                        <p class="mb-0 fw-medium">{{ $shipper->phone }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small">Email</label>
                        <p class="mb-0">{{ $shipper->email ?? '-' }}</p>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label text-muted small">Địa chỉ</label>
                        <p class="mb-0">{{ $shipper->address ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Thông tin phương tiện</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small">Biển số xe</label>
                        <p class="mb-0 fw-medium">{{ $shipper->license_plate ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small">Loại xe</label>
                        <p class="mb-0">
                            @switch($shipper->vehicle_type)
                                @case('motorcycle') Xe máy @break
                                @case('car') Ô tô @break
                                @case('truck') Xe tải @break
                                @default -
                            @endswitch
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Đơn hàng gần đây</h6>
                <a href="{{ route('admin.orders.index', ['shipper_id' => $shipper->id]) }}" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mã đơn</th>
                                <th>Khách hàng</th>
                                <th>Trạng thái</th>
                                <th>Ngày tạo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($shipper->orders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                <td>{{ $order->customer->name ?? '-' }}</td>
                                <td><x-badge :status="$order->status" /></td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">Chưa có đơn hàng</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

