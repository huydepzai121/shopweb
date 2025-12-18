{{-- Form Checkbox Component --}}
@props([
    'name',
    'label' => null,
    'value' => '1',
    'checked' => false,
    'disabled' => false,
    'help' => null,
    'switch' => false,
])

@php
    $checkboxId = $name . '_' . uniqid();
    $isChecked = old($name, $checked) ? true : false;
@endphp

<div {{ $attributes->merge(['class' => 'mb-3']) }}>
    <div class="form-check @if($switch) form-switch @endif">
        <input
            type="checkbox"
            class="form-check-input @error($name) is-invalid @enderror"
            id="{{ $checkboxId }}"
            name="{{ $name }}"
            value="{{ $value }}"
            @if($isChecked) checked @endif
            @if($disabled) disabled @endif
        >
        @if($label)
            <label class="form-check-label" for="{{ $checkboxId }}">
                {{ $label }}
            </label>
        @endif

        @error($name)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    @if($help)
        <div class="form-text text-muted ms-4">{{ $help }}</div>
    @endif
</div>

