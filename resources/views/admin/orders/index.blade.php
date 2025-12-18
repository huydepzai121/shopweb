@extends('layouts.admin')

@section('title', 'Quản lý Đơn hàng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Quản lý Đơn hàng</h1>
    <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tạo Đơn hàng
    </a>
</div>

{{-- Search & Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Mã đơn, tên KH..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">-- Trạng thái --</option>
                    <option value="pending" @selected(request('status') === 'pending')>Chờ xử lý</option>
                    <option value="confirmed" @selected(request('status') === 'confirmed')>Đã xác nhận</option>
                    <option value="processing" @selected(request('status') === 'processing')>Đang xử lý</option>
                    <option value="shipping" @selected(request('status') === 'shipping')>Đang giao</option>
                    <option value="delivered" @selected(request('status') === 'delivered')>Đã giao</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Đã hủy</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="shipper_id" class="form-select">
                    <option value="">-- Shipper --</option>
                    @foreach($shippers as $shipper)
                        <option value="{{ $shipper->id }}" @selected(request('shipper_id') == $shipper->id)>{{ $shipper->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}" placeholder="Từ ngày">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="bi bi-search"></i>
                </button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Data Table --}}
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Shipper</th>
                        <th class="text-end">Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-decoration-none fw-medium">
                                {{ $order->order_number }}
                            </a>
                        </td>
                        <td>
                            @if($order->customer)
                                <a href="{{ route('admin.customers.show', $order->customer) }}">{{ $order->customer->name }}</a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($order->shipper)
                                <a href="{{ route('admin.shippers.show', $order->shipper) }}">{{ $order->shipper->name }}</a>
                            @else
                                <span class="text-muted">Chưa gán</span>
                            @endif
                        </td>
                        <td class="text-end fw-medium">{{ number_format($order->total, 0, ',', '.') }}đ</td>
                        <td><x-badge :status="$order->status" /></td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-info" title="Xem">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-outline-primary" title="Sửa">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa đơn hàng này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Không có dữ liệu đơn hàng
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($orders->hasPages())
    <div class="card-footer">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection

