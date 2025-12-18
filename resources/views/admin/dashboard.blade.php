@extends('layouts.admin')

@section('title', 'Tổng quan')

@section('content')
    {{-- Page Header --}}
    <div class="page-header mb-4">
        <h1 class="h3 mb-1">Tổng quan</h1>
        <p class="text-muted mb-0">Chào mừng trở lại, {{ auth()->user()->name ?? 'Quản trị viên' }}!</p>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <x-stats-card
                title="Tổng đơn hàng"
                value="{{ number_format($stats['total_orders'] ?? 0) }}"
                color="primary"
                trend="up"
                trendValue="+12%"
                trendLabel="so với tháng trước"
                href="{{ route('admin.orders.index') }}"
            >
                <x-slot:icon>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                </x-slot:icon>
            </x-stats-card>
        </div>

        <div class="col-sm-6 col-xl-3">
            <x-stats-card
                title="Doanh thu"
                value="{{ number_format($stats['total_revenue'] ?? 0) }}đ"
                color="success"
                trend="up"
                trendValue="+8%"
                trendLabel="so với tháng trước"
            >
                <x-slot:icon>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="1" x2="12" y2="23"></line>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                    </svg>
                </x-slot:icon>
            </x-stats-card>
        </div>

        <div class="col-sm-6 col-xl-3">
            <x-stats-card
                title="Khách hàng"
                value="{{ number_format($stats['total_customers'] ?? 0) }}"
                color="info"
                trend="up"
                trendValue="+5%"
                trendLabel="so với tháng trước"
                href="{{ route('admin.customers.index') }}"
            >
                <x-slot:icon>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </x-slot:icon>
            </x-stats-card>
        </div>

        <div class="col-sm-6 col-xl-3">
            <x-stats-card
                title="Shipper hoạt động"
                value="{{ number_format($stats['active_shippers'] ?? 0) }}"
                color="warning"
                href="{{ route('admin.shippers.index') }}"
            >
                <x-slot:icon>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="1" y="3" width="15" height="13"></rect>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                    </svg>
                </x-slot:icon>
            </x-stats-card>
        </div>
    </div>

    {{-- Recent Orders & Quick Actions --}}
    <div class="row g-4">
        {{-- Recent Orders --}}
        <div class="col-lg-8">
            <x-data-table
                title="Đơn hàng gần đây"
                description="10 đơn hàng mới nhất"
                :searchable="false"
            >
                <x-slot:actions>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">
                        Xem tất cả
                    </a>
                </x-slot:actions>

                <x-slot:header>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                    </tr>
                </x-slot:header>

                @forelse($recentOrders ?? [] as $order)
                    <tr>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="fw-medium text-decoration-none">
                                #{{ $order->id }}
                            </a>
                        </td>
                        <td>{{ $order->customer->name ?? 'N/A' }}</td>
                        <td>{{ number_format($order->total_amount ?? 0) }}đ</td>
                        <td><x-badge :status="$order->status ?? 'pending'" /></td>
                        <td class="text-muted small">{{ $order->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            Chưa có đơn hàng nào
                        </td>
                    </tr>
                @endforelse
            </x-data-table>
        </div>

        {{-- Quick Actions --}}
        <div class="col-lg-4">
            <x-card title="Thao tác nhanh">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.orders.create') }}" class="btn btn-primary d-flex align-items-center justify-content-center">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Tạo đơn hàng mới
                    </a>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-center">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        </svg>
                        Thêm sản phẩm
                    </a>
                    <a href="{{ route('admin.customers.create') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-center">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="8.5" cy="7" r="4"></circle>
                            <line x1="20" y1="8" x2="20" y2="14"></line>
                            <line x1="23" y1="11" x2="17" y2="11"></line>
                        </svg>
                        Thêm khách hàng
                    </a>
                    <a href="{{ route('admin.shippers.create') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-center">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2">
                            <rect x="1" y="3" width="15" height="13"></rect>
                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                        </svg>
                        Thêm shipper
                    </a>
                </div>
            </x-card>

            {{-- System Info --}}
            <x-card title="Thông tin hệ thống" class="mt-4">
                <ul class="list-unstyled mb-0">
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Tenant</span>
                        <span class="fw-medium">{{ current_tenant()?->name ?? 'N/A' }}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Vai trò</span>
                        <span class="fw-medium">{{ auth()->user()->roles->first()?->name ?? 'User' }}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2">
                        <span class="text-muted">Phiên bản</span>
                        <span class="fw-medium">1.0.0</span>
                    </li>
                </ul>
            </x-card>
        </div>
    </div>
@endsection

