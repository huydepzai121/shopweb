{{-- Badge Component --}}
@props([
    'type' => 'primary', // primary, secondary, success, danger, warning, info, light, dark
    'status' => null,    // active, inactive, pending, delivering, completed, cancelled, blocked
    'pill' => false,
    'dot' => false,
    'outline' => false,
])

@php
    // Map status to type and Vietnamese label
    $statusMap = [
        'active' => ['type' => 'success', 'label' => 'Hoạt động'],
        'inactive' => ['type' => 'secondary', 'label' => 'Không hoạt động'],
        'pending' => ['type' => 'warning', 'label' => 'Chờ xử lý'],
        'processing' => ['type' => 'info', 'label' => 'Đang xử lý'],
        'delivering' => ['type' => 'info', 'label' => 'Đang giao'],
        'completed' => ['type' => 'success', 'label' => 'Hoàn thành'],
        'cancelled' => ['type' => 'danger', 'label' => 'Đã hủy'],
        'blocked' => ['type' => 'danger', 'label' => 'Bị khóa'],
        'on-leave' => ['type' => 'secondary', 'label' => 'Nghỉ phép'],
        'available' => ['type' => 'success', 'label' => 'Sẵn sàng'],
        'busy' => ['type' => 'warning', 'label' => 'Đang bận'],
        'offline' => ['type' => 'secondary', 'label' => 'Ngoại tuyến'],
        'paid' => ['type' => 'success', 'label' => 'Đã thanh toán'],
        'unpaid' => ['type' => 'warning', 'label' => 'Chưa thanh toán'],
        'refunded' => ['type' => 'info', 'label' => 'Đã hoàn tiền'],
    ];

    $badgeType = $status ? ($statusMap[$status]['type'] ?? $type) : $type;
    $badgeLabel = $status ? ($statusMap[$status]['label'] ?? $status) : null;

    $classes = collect([
        'badge',
        $outline ? 'badge-outline-' . $badgeType : 'bg-' . $badgeType,
        $pill ? 'rounded-pill' : '',
        $dot ? 'badge-dot' : '',
    ])->filter()->implode(' ');
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if($dot)
        <span class="badge-dot-indicator"></span>
    @endif
    {{ $badgeLabel ?? $slot }}
</span>

