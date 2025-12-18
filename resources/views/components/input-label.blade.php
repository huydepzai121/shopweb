@props(['value'])

<label {{ $attributes->merge(['class' => 'form-label fw-semibold']) }} style="font-size: 0.875rem; color: #374151; margin-bottom: 0.375rem;">
    {{ $value ?? $slot }}
</label>
