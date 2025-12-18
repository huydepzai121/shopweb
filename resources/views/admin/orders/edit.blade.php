@extends('layouts.admin')

@section('title', 'Chỉnh sửa Đơn hàng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Chỉnh sửa: {{ $order->order_number }}</h1>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Quay lại
    </a>
</div>

<form method="POST" action="{{ route('admin.orders.update', $order) }}" id="order-form">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Thông tin đơn hàng</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="customer_id" class="form-label">Khách hàng <span class="text-danger">*</span></label>
                            <select class="form-select @error('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" required>
                                <option value="">-- Chọn khách hàng --</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" @selected(old('customer_id', $order->customer_id) == $customer->id)>
                                        {{ $customer->name }} - {{ $customer->phone }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="shipper_id" class="form-label">Shipper</label>
                            <select class="form-select @error('shipper_id') is-invalid @enderror" id="shipper_id" name="shipper_id">
                                <option value="">-- Chọn shipper --</option>
                                @foreach($shippers as $shipper)
                                    <option value="{{ $shipper->id }}" @selected(old('shipper_id', $order->shipper_id) == $shipper->id)>
                                        {{ $shipper->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('shipper_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="shipping_address" class="form-label">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('shipping_address') is-invalid @enderror" id="shipping_address" name="shipping_address" rows="2" required>{{ old('shipping_address', $order->shipping_address) }}</textarea>
                        @error('shipping_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Ghi chú</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes', $order->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Sản phẩm</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-item">
                        <i class="bi bi-plus-lg me-1"></i> Thêm sản phẩm
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" id="items-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th style="width: 100px;">Số lượng</th>
                                    <th style="width: 150px;">Đơn giá</th>
                                    <th style="width: 150px;">Thành tiền</th>
                                    <th style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody id="items-body"></tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Tổng cộng:</td>
                                    <td class="fw-bold text-primary" id="total-amount">0đ</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Trạng thái</h6>
                </div>
                <div class="card-body">
                    <select class="form-select @error('status') is-invalid @enderror" name="status">
                        <option value="pending" @selected(old('status', $order->status) === 'pending')>Chờ xử lý</option>
                        <option value="confirmed" @selected(old('status', $order->status) === 'confirmed')>Đã xác nhận</option>
                        <option value="processing" @selected(old('status', $order->status) === 'processing')>Đang xử lý</option>
                        <option value="shipping" @selected(old('status', $order->status) === 'shipping')>Đang giao</option>
                        <option value="delivered" @selected(old('status', $order->status) === 'delivered')>Đã giao</option>
                        <option value="cancelled" @selected(old('status', $order->status) === 'cancelled')>Đã hủy</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Phí & Giảm giá</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="shipping_fee" class="form-label">Phí vận chuyển</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="shipping_fee" name="shipping_fee" value="{{ old('shipping_fee', $order->shipping_fee) }}" min="0">
                            <span class="input-group-text">đ</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="discount" class="form-label">Giảm giá</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="discount" name="discount" value="{{ old('discount', $order->discount) }}" min="0">
                            <span class="input-group-text">đ</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> Cập nhật
                </button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
const products = @json($products);
const existingItems = @json($order->items);
let itemIndex = 0;

function addItem(productId = '', quantity = 1, price = 0) {
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>
            <select class="form-select form-select-sm product-select" name="items[${itemIndex}][product_id]" required>
                <option value="">-- Chọn --</option>
                ${products.map(p => `<option value="${p.id}" data-price="${p.price}" ${p.id == productId ? 'selected' : ''}>${p.sku} - ${p.name}</option>`).join('')}
            </select>
        </td>
        <td><input type="number" class="form-control form-control-sm quantity-input" name="items[${itemIndex}][quantity]" value="${quantity}" min="1" required></td>
        <td><input type="number" class="form-control form-control-sm price-input" name="items[${itemIndex}][price]" value="${price}" min="0" required></td>
        <td class="item-subtotal fw-medium">0đ</td>
        <td><button type="button" class="btn btn-sm btn-outline-danger remove-item"><i class="bi bi-trash"></i></button></td>
    `;
    document.getElementById('items-body').appendChild(row);
    itemIndex++;
    calculateTotal();
}

document.getElementById('add-item').addEventListener('click', () => addItem());
document.getElementById('items-body').addEventListener('change', function(e) {
    if (e.target.classList.contains('product-select')) {
        const price = e.target.options[e.target.selectedIndex].dataset.price || 0;
        e.target.closest('tr').querySelector('.price-input').value = price;
        calculateTotal();
    }
});
document.getElementById('items-body').addEventListener('input', calculateTotal);
document.getElementById('items-body').addEventListener('click', function(e) {
    if (e.target.closest('.remove-item')) {
        e.target.closest('tr').remove();
        calculateTotal();
    }
});

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('#items-body tr').forEach(row => {
        const qty = parseFloat(row.querySelector('.quantity-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const subtotal = qty * price;
        row.querySelector('.item-subtotal').textContent = subtotal.toLocaleString('vi-VN') + 'đ';
        total += subtotal;
    });
    document.getElementById('total-amount').textContent = total.toLocaleString('vi-VN') + 'đ';
}

existingItems.forEach(item => addItem(item.product_id, item.quantity, item.price));
if (existingItems.length === 0) addItem();
</script>
@endpush
@endsection

