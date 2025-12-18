@extends('layouts.admin')

@section('title', 'Chi tiết Khách hàng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Chi tiết: {{ $customer->name }}</h1>
    <div class="btn-group">
        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> Chỉnh sửa
        </a>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body text-center">
                <div class="avatar-lg bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>
                <h5 class="mb-1">{{ $customer->name }}</h5>
                <p class="text-muted mb-2"><code>{{ $customer->code }}</code></p>
                @if($customer->type === 'company')
                    <span class="badge bg-info">Doanh nghiệp</span>
                @else
                    <span class="badge bg-secondary">Cá nhân</span>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Thống kê</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Tổng đơn hàng</span>
                    <span class="fw-bold">{{ $customer->total_orders }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Tổng chi tiêu</span>
                    <span class="fw-bold text-success">{{ number_format($customer->total_spent, 0, ',', '.') }}đ</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Ngày đăng ký</span>
                    <span>{{ $customer->created_at->format('d/m/Y') }}</span>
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
                        <p class="mb-0 fw-medium">{{ $customer->phone }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small">Email</label>
                        <p class="mb-0">{{ $customer->email ?? '-' }}</p>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label text-muted small">Địa chỉ đầy đủ</label>
                        <p class="mb-0">{{ $customer->full_address ?: '-' }}</p>
                    </div>
                    @if($customer->type === 'company')
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Mã số thuế</label>
                        <p class="mb-0">{{ $customer->tax_code ?? '-' }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Lịch sử đơn hàng</h6>
                <a href="{{ route('admin.orders.index', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mã đơn</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th>Ngày tạo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customer->orders->take(10) as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                <td class="fw-medium">{{ number_format($order->total, 0, ',', '.') }}đ</td>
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

