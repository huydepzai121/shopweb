@extends('layouts.admin')

@section('title', 'Quản lý Shipper')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Quản lý Shipper</h1>
    <a href="{{ route('admin.shippers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Thêm Shipper
    </a>
</div>

{{-- Search & Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.shippers.index') }}" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Tìm theo tên, SĐT, email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Trạng thái --</option>
                    <option value="active" @selected(request('status') === 'active')>Hoạt động</option>
                    <option value="delivering" @selected(request('status') === 'delivering')>Đang giao</option>
                    <option value="on_leave" @selected(request('status') === 'on_leave')>Nghỉ phép</option>
                    <option value="blocked" @selected(request('status') === 'blocked')>Đã khóa</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="bi bi-search me-1"></i> Tìm kiếm
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.shippers.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-x-lg me-1"></i> Xóa lọc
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
                        <th>Mã</th>
                        <th>Tên Shipper</th>
                        <th>Số điện thoại</th>
                        <th>Email</th>
                        <th>Biển số xe</th>
                        <th>Trạng thái</th>
                        <th>Đánh giá</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shippers as $shipper)
                    <tr>
                        <td><code>{{ $shipper->code }}</code></td>
                        <td>
                            <a href="{{ route('admin.shippers.show', $shipper) }}" class="text-decoration-none fw-medium">
                                {{ $shipper->name }}
                            </a>
                        </td>
                        <td>{{ $shipper->phone }}</td>
                        <td>{{ $shipper->email ?? '-' }}</td>
                        <td>{{ $shipper->license_plate ?? '-' }}</td>
                        <td><x-badge :status="$shipper->status" /></td>
                        <td>
                            <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                            {{ number_format($shipper->rating, 1) }}
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.shippers.show', $shipper) }}" class="btn btn-outline-info" title="Xem">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.shippers.edit', $shipper) }}" class="btn btn-outline-primary" title="Sửa">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.shippers.destroy', $shipper) }}" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa shipper này?')">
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
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Không có dữ liệu shipper
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($shippers->hasPages())
    <div class="card-footer">
        {{ $shippers->links() }}
    </div>
    @endif
</div>
@endsection

