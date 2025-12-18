@extends('layouts.admin')

@section('title', 'Chi tiết Sản phẩm')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">{{ $product->name }}</h1>
    <div class="btn-group">
        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> Chỉnh sửa
        </a>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body text-center">
                @if($product->image)
                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded mb-3" style="max-height: 200px;">
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3 mx-auto" style="width: 200px; height: 200px;">
                        <i class="bi bi-image text-muted" style="font-size: 4rem;"></i>
                    </div>
                @endif
                <h5 class="mb-1">{{ $product->name }}</h5>
                <p class="text-muted mb-2"><code>{{ $product->sku }}</code></p>
                @if($product->is_active)
                    <span class="badge bg-success">Đang bán</span>
                @else
                    <span class="badge bg-secondary">Ngừng bán</span>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Giá & Tồn kho</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Giá bán</span>
                    <span class="fw-bold text-primary fs-5">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Giá vốn</span>
                    <span>{{ number_format($product->cost ?? 0, 0, ',', '.') }}đ</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Tồn kho</span>
                    @if($product->quantity <= 0)
                        <span class="badge bg-danger">Hết hàng</span>
                    @elseif($product->quantity <= 10)
                        <span class="badge bg-warning">{{ $product->quantity }} {{ $product->unit }}</span>
                    @else
                        <span class="badge bg-success">{{ $product->quantity }} {{ $product->unit }}</span>
                    @endif
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Đơn vị</span>
                    <span>{{ $product->unit ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Thông tin chi tiết</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small">Mã SKU</label>
                        <p class="mb-0 fw-medium"><code>{{ $product->sku }}</code></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small">Danh mục</label>
                        <p class="mb-0">{{ $product->category ?? '-' }}</p>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label text-muted small">Mô tả</label>
                        <p class="mb-0">{{ $product->description ?? 'Chưa có mô tả' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Thông tin hệ thống</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small">Ngày tạo</label>
                        <p class="mb-0">{{ $product->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted small">Cập nhật lần cuối</label>
                        <p class="mb-0">{{ $product->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Lịch sử bán hàng</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mã đơn</th>
                                <th>Khách hàng</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-end">Đơn giá</th>
                                <th>Ngày</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($product->orderItems()->with('order.customer')->latest()->take(10)->get() as $item)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $item->order) }}">{{ $item->order->order_number }}</a></td>
                                <td>{{ $item->order->customer->name ?? '-' }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">{{ number_format($item->price, 0, ',', '.') }}đ</td>
                                <td>{{ $item->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-3 text-muted">Chưa có lịch sử bán hàng</td>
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

