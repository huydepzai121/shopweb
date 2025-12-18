@extends('layouts.admin')

@section('title', __('messages.manage_orders'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">{{ __('messages.manage_orders') }}</h1>
    <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-1"></i> {{ __('messages.create_order') }}
    </a>
</div>

{{-- Search & Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="{{ __('messages.search_order_customer') }}" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">{{ __('messages.all_status') }}</option>
                    <option value="pending" @selected(request('status') === 'pending')>{{ __('messages.pending') }}</option>
                    <option value="confirmed" @selected(request('status') === 'confirmed')>{{ __('messages.confirmed') }}</option>
                    <option value="processing" @selected(request('status') === 'processing')>{{ __('messages.processing') }}</option>
                    <option value="shipping" @selected(request('status') === 'shipping')>{{ __('messages.shipping') }}</option>
                    <option value="delivered" @selected(request('status') === 'delivered')>{{ __('messages.delivered') }}</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>{{ __('messages.cancelled') }}</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="shipper_id" class="form-select">
                    <option value="">{{ __('messages.all_shippers') }}</option>
                    @foreach($shippers as $shipper)
                        <option value="{{ $shipper->id }}" @selected(request('shipper_id') == $shipper->id)>{{ $shipper->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}" placeholder="{{ __('messages.from_date') }}">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="fa-solid fa-xmark"></i>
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
                        <th>{{ __('messages.order_number') }}</th>
                        <th>{{ __('messages.customer') }}</th>
                        <th>{{ __('messages.shipper') }}</th>
                        <th class="text-end">{{ __('messages.total') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.created_at') }}</th>
                        <th class="text-end">{{ __('messages.actions') }}</th>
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
                                <span class="text-muted">{{ __('messages.not_assigned') }}</span>
                            @endif
                        </td>
                        <td class="text-end fw-medium">@currency($order->total)</td>
                        <td><x-badge :status="$order->status" /></td>
                        <td>@datetime($order->created_at)</td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-info" title="{{ __('messages.view') }}">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-outline-primary" title="{{ __('messages.edit') }}">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" class="d-inline" onsubmit="return confirm('{{ __('messages.confirm_delete_order') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="{{ __('messages.delete') }}">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fa-solid fa-inbox fs-1 d-block mb-2"></i>
                            {{ __('messages.no_order_data') }}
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

