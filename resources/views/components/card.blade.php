{{-- Card Component --}}
@props([
    'title' => null,
    'subtitle' => null,
    'footer' => null,
    'headerClass' => '',
    'bodyClass' => '',
    'footerClass' => '',
    'noPadding' => false,
])

<div {{ $attributes->merge(['class' => 'card']) }}>
    @if($title || isset($header))
        <div class="card-header {{ $headerClass }}">
            @isset($header)
                {{ $header }}
            @else
                <h5 class="card-title mb-0">{{ $title }}</h5>
                @if($subtitle)
                    <p class="card-subtitle text-muted small mb-0">{{ $subtitle }}</p>
                @endif
            @endisset
        </div>
    @endif

    <div class="@if(!$noPadding) card-body @endif {{ $bodyClass }}">
        {{ $slot }}
    </div>

    @if($footer || isset($cardFooter))
        <div class="card-footer {{ $footerClass }}">
            {{ $cardFooter ?? $footer }}
        </div>
    @endif
</div>

