{{-- Stats Card Component --}}
@props([
    'title',
    'value',
    'icon' => null,
    'trend' => null,      // up, down, neutral
    'trendValue' => null, // e.g., "+12%"
    'trendLabel' => null, // e.g., "so với tháng trước"
    'color' => 'primary', // primary, success, warning, danger, info
    'href' => null,
])

@php
    $colorClasses = [
        'primary' => ['bg' => 'bg-primary-light', 'text' => 'text-primary', 'icon' => 'text-primary'],
        'success' => ['bg' => 'bg-success-light', 'text' => 'text-success', 'icon' => 'text-success'],
        'warning' => ['bg' => 'bg-warning-light', 'text' => 'text-warning', 'icon' => 'text-warning'],
        'danger' => ['bg' => 'bg-danger-light', 'text' => 'text-danger', 'icon' => 'text-danger'],
        'info' => ['bg' => 'bg-info-light', 'text' => 'text-info', 'icon' => 'text-info'],
    ];
    $colors = $colorClasses[$color] ?? $colorClasses['primary'];

    $trendClasses = [
        'up' => 'text-success',
        'down' => 'text-danger',
        'neutral' => 'text-muted',
    ];
    $trendClass = $trendClasses[$trend] ?? 'text-muted';

    $trendIcons = [
        'up' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>',
        'down' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"></polyline><polyline points="17 18 23 18 23 12"></polyline></svg>',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'card h-100']) }}>
    <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
            <div class="flex-grow-1">
                <p class="text-muted small mb-1">{{ $title }}</p>
                <h3 class="mb-0 fw-semibold">{{ $value }}</h3>

                @if($trend && $trendValue)
                    <div class="mt-2 small {{ $trendClass }}">
                        @if(isset($trendIcons[$trend]))
                            {!! $trendIcons[$trend] !!}
                        @endif
                        <span class="fw-medium">{{ $trendValue }}</span>
                        @if($trendLabel)
                            <span class="text-muted">{{ $trendLabel }}</span>
                        @endif
                    </div>
                @endif
            </div>

            @if($icon)
                <div class="flex-shrink-0 ms-3">
                    <div class="{{ $colors['bg'] }} rounded d-flex align-items-center justify-content-center"
                         style="width: 48px; height: 48px;">
                        <span class="{{ $colors['icon'] }}">
                            {!! $icon !!}
                        </span>
                    </div>
                </div>
            @endif
        </div>

        @if($href)
            <div class="mt-3 pt-3 border-top">
                <a href="{{ $href }}" class="text-decoration-none small {{ $colors['text'] }}">
                    Xem chi tiết
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="ms-1">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            </div>
        @endif
    </div>
</div>

