{{-- Form Input Component --}}
@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'help' => null,
    'prepend' => null,
    'append' => null,
    'size' => null, // sm, lg
])

@php
    $inputId = $name . '_' . uniqid();
    $inputClass = 'form-control';
    if ($size) $inputClass .= ' form-control-' . $size;
    if ($errors->has($name)) $inputClass .= ' is-invalid';
@endphp

<div {{ $attributes->merge(['class' => 'mb-3']) }}>
    @if($label)
        <label for="{{ $inputId }}" class="form-label @if($required) fw-medium @endif">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    @if($prepend || $append)
        <div class="input-group @if($size) input-group-{{ $size }} @endif">
            @if($prepend)
                <span class="input-group-text">{{ $prepend }}</span>
            @endif
            <input
                type="{{ $type }}"
                class="{{ $inputClass }}"
                id="{{ $inputId }}"
                name="{{ $name }}"
                value="{{ old($name, $value) }}"
                placeholder="{{ $placeholder }}"
                @if($required) required @endif
                @if($disabled) disabled @endif
                @if($readonly) readonly @endif
            >
            @if($append)
                <span class="input-group-text">{{ $append }}</span>
            @endif
        </div>
    @else
        <input
            type="{{ $type }}"
            class="{{ $inputClass }}"
            id="{{ $inputId }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            @if($required) required @endif
            @if($disabled) disabled @endif
            @if($readonly) readonly @endif
        >
    @endif

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    @if($help)
        <div class="form-text text-muted">{{ $help }}</div>
    @endif
</div>

