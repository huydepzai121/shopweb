@extends('layouts.admin')

@section('title', 'Chi tiết Đơn hàng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Đơn hàng: {{ $order->order_number }}</h1>
    <div class="btn-group">
        <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> Chỉnh sửa
        </a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Chi tiết sản phẩm</h6>
                <x-badge :status="$order->status" />
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-end">Đơn giá</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    @if($item->product)
                                        <a href="{{ route('admin.products.show', $item->product) }}">
                                            {{ $item->product->sku }} - {{ $item->product->name }}
                                        </a>
                                    @else
                                        <span class="text-muted">Sản phẩm đã xóa</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">{{ number_format($item->price, 0, ',', '.') }}đ</td>
                                <td class="text-end fw-medium">{{ number_format($item->subtotal, 0, ',', '.') }}đ</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end">Tạm tính:</td>
                                <td class="text-end">{{ number_format($order->subtotal, 0, ',', '.') }}đ</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Phí vận chuyển:</td>
                                <td class="text-end">{{ number_format($order->shipping_fee, 0, ',', '.') }}đ</td>
                            </tr>
                            @if($order->discount > 0)
                            <tr>
                                <td colspan="3" class="text-end">Giảm giá:</td>
                                <td class="text-end text-danger">-{{ number_format($order->discount, 0, ',', '.') }}đ</td>
                            </tr>
                            @endif
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Tổng cộng:</td>
                                <td class="text-end fw-bold text-primary fs-5">{{ number_format($order->total, 0, ',', '.') }}đ</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Địa chỉ giao hàng</h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $order->shipping_address }}</p>
            </div>
        </div>

        @if($order->notes)
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Ghi chú</h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $order->notes }}</p>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Thông tin khách hàng</h6>
            </div>
            <div class="card-body">
                @if($order->customer)
                    <h6 class="mb-1">{{ $order->customer->name }}</h6>
                    <p class="text-muted mb-2"><code>{{ $order->customer->code }}</code></p>
                    <p class="mb-1"><i class="bi bi-telephone me-2"></i>{{ $order->customer->phone }}</p>
                    @if($order->customer->email)
                        <p class="mb-1"><i class="bi bi-envelope me-2"></i>{{ $order->customer->email }}</p>
                    @endif
                    <a href="{{ route('admin.customers.show', $order->customer) }}" class="btn btn-sm btn-outline-primary mt-2">Xem chi tiết</a>
                @else
                    <p class="text-muted mb-0">Không có thông tin</p>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Shipper</h6>
            </div>
            <div class="card-body">
                @if($order->shipper)
                    <h6 class="mb-1">{{ $order->shipper->name }}</h6>
                    <p class="mb-1"><i class="bi bi-telephone me-2"></i>{{ $order->shipper->phone }}</p>
                    <a href="{{ route('admin.shippers.show', $order->shipper) }}" class="btn btn-sm btn-outline-primary mt-2">Xem chi tiết</a>
                @else
                    <p class="text-muted mb-0">Chưa gán shipper</p>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Thông tin hệ thống</h6>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Mã đơn:</dt>
                    <dd class="col-sm-7"><code>{{ $order->order_number }}</code></dd>
                    <dt class="col-sm-5">Ngày tạo:</dt>
                    <dd class="col-sm-7">{{ $order->created_at->format('d/m/Y H:i') }}</dd>
                    <dt class="col-sm-5">Cập nhật:</dt>
                    <dd class="col-sm-7">{{ $order->updated_at->format('d/m/Y H:i') }}</dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Cập nhật trạng thái</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="customer_id" value="{{ $order->customer_id }}">
                    <input type="hidden" name="shipping_address" value="{{ $order->shipping_address }}">
                    <div class="mb-3">
                        <select class="form-select" name="status">
                            <option value="pending" @selected($order->status === 'pending')>Chờ xử lý</option>
                            <option value="confirmed" @selected($order->status === 'confirmed')>Đã xác nhận</option>
                            <option value="processing" @selected($order->status === 'processing')>Đang xử lý</option>
                            <option value="shipping" @selected($order->status === 'shipping')>Đang giao</option>
                            <option value="delivered" @selected($order->status === 'delivered')>Đã giao</option>
                            <option value="cancelled" @selected($order->status === 'cancelled')>Đã hủy</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Cập nhật</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

