{{-- Form Textarea Component --}}
@props([
    'name',
    'label' => null,
    'value' => null,
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'rows' => 3,
    'help' => null,
    'maxlength' => null,
])

@php
    $textareaId = $name . '_' . uniqid();
    $textareaClass = 'form-control';
    if ($errors->has($name)) $textareaClass .= ' is-invalid';
@endphp

<div {{ $attributes->merge(['class' => 'mb-3']) }}>
    @if($label)
        <label for="{{ $textareaId }}" class="form-label @if($required) fw-medium @endif">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <textarea
        class="{{ $textareaClass }}"
        id="{{ $textareaId }}"
        name="{{ $name }}"
        placeholder="{{ $placeholder }}"
        rows="{{ $rows }}"
        @if($required) required @endif
        @if($disabled) disabled @endif
        @if($readonly) readonly @endif
        @if($maxlength) maxlength="{{ $maxlength }}" @endif
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    @if($help)
        <div class="form-text text-muted">{{ $help }}</div>
    @endif

    @if($maxlength)
        <div class="form-text text-end">
            <span class="char-count">0</span>/{{ $maxlength }}
        </div>
    @endif
</div>

@if($maxlength)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('{{ $textareaId }}');
    const counter = textarea.parentElement.querySelector('.char-count');
    if (textarea && counter) {
        counter.textContent = textarea.value.length;
        textarea.addEventListener('input', function() {
            counter.textContent = this.value.length;
        });
    }
});
</script>
@endpush
@endif

