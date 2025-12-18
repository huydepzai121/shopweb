@extends('layouts.admin')

@section('title', __('messages.manage_customers'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">{{ __('messages.manage_customers') }}</h1>
    <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-1"></i> {{ __('messages.add_customer') }}
    </a>
</div>

{{-- Search & Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="{{ __('messages.search_by_name_phone_email') }}" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select">
                    <option value="">{{ __('messages.all_types') }}</option>
                    <option value="individual" @selected(request('type') === 'individual')>{{ __('messages.individual') }}</option>
                    <option value="company" @selected(request('type') === 'company')>{{ __('messages.company') }}</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" name="city" class="form-control" placeholder="{{ __('messages.city') }}" value="{{ request('city') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> {{ __('messages.search') }}
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary w-100">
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
                        <th>{{ __('messages.customer_code') }}</th>
                        <th>{{ __('messages.customer_name') }}</th>
                        <th>{{ __('messages.phone') }}</th>
                        <th>{{ __('messages.email') }}</th>
                        <th>{{ __('messages.type') }}</th>
                        <th>{{ __('messages.city') }}</th>
                        <th>{{ __('messages.total_spent') }}</th>
                        <th class="text-end">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td><code>{{ $customer->code }}</code></td>
                        <td>
                            <a href="{{ route('admin.customers.show', $customer) }}" class="text-decoration-none fw-medium">
                                {{ $customer->name }}
                            </a>
                        </td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->email ?? '-' }}</td>
                        <td>
                            @if($customer->type === 'company')
                                <span class="badge bg-info">{{ __('messages.company') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('messages.individual') }}</span>
                            @endif
                        </td>
                        <td>{{ $customer->city ?? '-' }}</td>
                        <td class="fw-medium">{{ number_format($customer->total_spent, 0, ',', '.') }}đ</td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-outline-info" title="{{ __('messages.view') }}">
                                    <i class="fa-solid fa-eye"></i> Xem
                                </a>
                                <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-outline-primary" title="{{ __('messages.edit') }}">
                                    <i class="fa-solid fa-pen-to-square"></i> Sửa
                                </a>
                                <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" class="d-inline" onsubmit="return confirm('{{ __('messages.confirm_delete_customer') }}')">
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
                            {{ __('messages.no_customer_data') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($customers->hasPages())
    <div class="card-footer">
        {{ $customers->links() }}
    </div>
    @endif
</div>
@endsection

