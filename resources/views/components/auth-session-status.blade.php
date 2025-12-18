@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert-success d-flex align-items-center']) }} role="alert" style="border-radius: 0.5rem; font-size: 0.875rem; padding: 0.75rem 1rem; background-color: #ECFDF5; border: 1px solid #10B981; color: #0C8A60;">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor" style="margin-right: 0.75rem; flex-shrink: 0;">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
        </svg>
        <span>{{ $status }}</span>
    </div>
@endif
