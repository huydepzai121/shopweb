@extends('layouts.admin')

@section('title', __('messages.manage_shippers'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">{{ __('messages.manage_shippers') }}</h1>
    <a href="{{ route('admin.shippers.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-1"></i> {{ __('messages.add_shipper') }}
    </a>
</div>

{{-- Search & Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.shippers.index') }}" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="{{ __('messages.search_by_name_phone_email') }}" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">{{ __('messages.all_status') }}</option>
                    <option value="active" @selected(request('status') === 'active')>{{ __('messages.active') }}</option>
                    <option value="delivering" @selected(request('status') === 'delivering')>{{ __('messages.delivering') }}</option>
                    <option value="on_leave" @selected(request('status') === 'on_leave')>{{ __('messages.on_leave') }}</option>
                    <option value="blocked" @selected(request('status') === 'blocked')>{{ __('messages.blocked') }}</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> {{ __('messages.search') }}
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.shippers.index') }}" class="btn btn-outline-secondary w-100">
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
                        <th>{{ __('messages.code') }}</th>
                        <th>{{ __('messages.shipper_name') }}</th>
                        <th>{{ __('messages.phone') }}</th>
                        <th>{{ __('messages.email') }}</th>
                        <th>{{ __('messages.license_plate') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.rating') }}</th>
                        <th class="text-end">{{ __('messages.actions') }}</th>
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
                            <span class="text-warning"><i class="fa-solid fa-star"></i></span>
                            {{ number_format($shipper->rating, 1) }}
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.shippers.show', $shipper) }}" class="btn btn-outline-info" title="{{ __('messages.view') }}">
                                    <i class="fa-solid fa-eye"></i> Xem
                                </a>
                                <a href="{{ route('admin.shippers.edit', $shipper) }}" class="btn btn-outline-primary" title="{{ __('messages.edit') }}">
                                    <i class="fa-solid fa-pen-to-square"></i> Sửa
                                </a>
                                <form method="POST" action="{{ route('admin.shippers.destroy', $shipper) }}" class="d-inline" onsubmit="return confirm('{{ __('messages.confirm_delete_shipper') }}')">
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
                            {{ __('messages.no_shipper_data') }}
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

