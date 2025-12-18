{{-- Form Select Component --}}
@props([
    'name',
    'label' => null,
    'options' => [],
    'value' => null,
    'placeholder' => 'Chọn...',
    'required' => false,
    'disabled' => false,
    'multiple' => false,
    'help' => null,
    'size' => null, // sm, lg
    'optionValue' => 'id',
    'optionLabel' => 'name',
])

@php
    $selectId = $name . '_' . uniqid();
    $selectClass = 'form-select';
    if ($size) $selectClass .= ' form-select-' . $size;
    if ($errors->has($name)) $selectClass .= ' is-invalid';
    $selectedValue = old($name, $value);
@endphp

<div {{ $attributes->merge(['class' => 'mb-3']) }}>
    @if($label)
        <label for="{{ $selectId }}" class="form-label @if($required) fw-medium @endif">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <select
        class="{{ $selectClass }}"
        id="{{ $selectId }}"
        name="{{ $name }}@if($multiple)[]@endif"
        @if($required) required @endif
        @if($disabled) disabled @endif
        @if($multiple) multiple @endif
    >
        @if($placeholder && !$multiple)
            <option value="">{{ $placeholder }}</option>
        @endif

        @if($slot->isNotEmpty())
            {{ $slot }}
        @else
            @foreach($options as $option)
                @php
                    $optVal = is_array($option) || is_object($option) ? data_get($option, $optionValue) : $option;
                    $optLbl = is_array($option) || is_object($option) ? data_get($option, $optionLabel) : $option;
                    $isSelected = $multiple
                        ? in_array($optVal, (array) $selectedValue)
                        : $optVal == $selectedValue;
                @endphp
                <option value="{{ $optVal }}" @if($isSelected) selected @endif>
                    {{ $optLbl }}
                </option>
            @endforeach
        @endif
    </select>

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    @if($help)
        <div class="form-text text-muted">{{ $help }}</div>
    @endif
</div>

