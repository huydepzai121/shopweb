@extends('layouts.admin')

@section('title', __('messages.manage_products'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">{{ __('messages.manage_products') }}</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-1"></i> {{ __('messages.add_product') }}
    </a>
</div>

{{-- Search & Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.products.index') }}" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="{{ __('messages.search_by_name_sku') }}" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="category" class="form-select">
                    <option value="">{{ __('messages.all_categories') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="is_active" class="form-select">
                    <option value="">{{ __('messages.all_status') }}</option>
                    <option value="1" @selected(request('is_active') === '1')>{{ __('messages.selling') }}</option>
                    <option value="0" @selected(request('is_active') === '0')>{{ __('messages.stopped') }}</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> {{ __('messages.search') }}
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="fa-solid fa-xmark me-1"></i> {{ __('messages.clear_filter') }}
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
                        <th style="width: 60px;">{{ __('messages.image') }}</th>
                        <th>{{ __('messages.sku') }}</th>
                        <th>{{ __('messages.product_name') }}</th>
                        <th>{{ __('messages.category') }}</th>
                        <th class="text-end">{{ __('messages.price') }}</th>
                        <th class="text-center">{{ __('messages.stock') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th class="text-end">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fa-solid fa-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td><code>{{ $product->sku }}</code></td>
                        <td>
                            <a href="{{ route('admin.products.show', $product) }}" class="text-decoration-none fw-medium">
                                {{ $product->name }}
                            </a>
                        </td>
                        <td>{{ $product->category ?? '-' }}</td>
                        <td class="text-end fw-medium">@currency($product->price)</td>
                        <td class="text-center">
                            @if($product->quantity <= 0)
                                <span class="badge bg-danger">{{ __('messages.out_of_stock') }}</span>
                            @elseif($product->quantity <= 10)
                                <span class="badge bg-warning">{{ $product->quantity }}</span>
                            @else
                                <span class="badge bg-success">{{ $product->quantity }}</span>
                            @endif
                        </td>
                        <td>
                            @if($product->is_active)
                                <span class="badge bg-success">{{ __('messages.selling') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('messages.stopped') }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.products.show', $product) }}" class="btn btn-outline-info" title="{{ __('messages.view') }}">
                                    <i class="fa-solid fa-eye"></i> Xem
                                </a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-primary" title="{{ __('messages.edit') }}">
                                    <i class="fa-solid fa-pen-to-square"></i> Sửa
                                </a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('{{ __('messages.confirm_delete_product') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="{{ __('messages.delete') }}">
                                        <i class="fa-solid fa-trash"></i> Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="fa-solid fa-inbox fs-1 d-block mb-2"></i>
                            {{ __('messages.no_product_data') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($products->hasPages())
    <div class="card-footer">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection

