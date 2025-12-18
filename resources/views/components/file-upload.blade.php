@props([
    'name' => 'file',
    'label' => 'Tải lên ảnh',
    'accept' => '.jpg,.jpeg,.png,.webp,.gif',
    'uploadUrl' => null,
    'currentImage' => null,
    'maxSize' => '2MB',
    'previewSize' => '120px',
])

<div class="file-upload-component mb-3" id="{{ $name }}_container">
    <label class="form-label">{{ $label }}</label>

    {{-- Current Image Preview --}}
    @if($currentImage)
    <div class="current-image mb-3 text-center" id="{{ $name }}_current">
        <img src="{{ $currentImage }}" alt="Ảnh hiện tại"
             class="rounded border"
             style="width: {{ $previewSize }}; height: {{ $previewSize }}; object-fit: cover;">
        <p class="text-muted small mt-1 mb-0">Ảnh hiện tại</p>
    </div>
    @endif

    {{-- Upload Area --}}
    <div class="upload-area border border-2 border-dashed p-4 text-center rounded position-relative"
         id="{{ $name }}_dropzone"
         style="cursor: pointer; border-color: #dee2e6 !important; background: #f8f9fa; transition: all 0.3s;">

        <input type="file"
               id="{{ $name }}_input"
               name="{{ $name }}"
               accept="{{ $accept }}"
               class="position-absolute top-0 start-0 w-100 h-100 opacity-0"
               style="cursor: pointer; z-index: 10;">

        {{-- Upload Placeholder --}}
        <div class="upload-placeholder" id="{{ $name }}_placeholder">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.5" class="text-muted mb-2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
            </svg>
            <p class="mb-1 text-muted">Kéo thả ảnh hoặc <strong class="text-primary">click để chọn</strong></p>
            <small class="text-muted">Định dạng: JPG, PNG, WebP, GIF (Tối đa {{ $maxSize }})</small>
        </div>

        {{-- Upload Progress --}}
        <div class="upload-progress d-none" id="{{ $name }}_progress">
            <div class="spinner-border spinner-border-sm text-primary mb-2" role="status">
                <span class="visually-hidden">Đang tải...</span>
            </div>
            <p class="text-muted mb-0">Đang tải lên...</p>
            <div class="progress mt-2" style="height: 4px;">
                <div class="progress-bar" id="{{ $name }}_progressbar" role="progressbar" style="width: 0%"></div>
            </div>
        </div>

        {{-- Upload Success --}}
        <div class="upload-success d-none" id="{{ $name }}_success">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" class="text-success mb-2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <p class="text-success mb-0">Tải lên thành công!</p>
        </div>
    </div>

    {{-- New Image Preview --}}
    <div class="new-image-preview mt-3 text-center d-none" id="{{ $name }}_preview">
        <img src="" alt="Ảnh mới" class="rounded border"
             id="{{ $name }}_preview_img"
             style="width: {{ $previewSize }}; height: {{ $previewSize }}; object-fit: cover;">
        <p class="text-success small mt-1 mb-0">Ảnh mới</p>
    </div>

    {{-- Error Message --}}
    <div class="invalid-feedback d-none" id="{{ $name }}_error"></div>

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all file upload components
    document.querySelectorAll('.file-upload-component').forEach(function(container) {
        initFileUpload(container);
    });
});

function initFileUpload(container) {
    const name = container.id.replace('_container', '');
    const input = document.getElementById(name + '_input');
    const dropzone = document.getElementById(name + '_dropzone');
    const placeholder = document.getElementById(name + '_placeholder');
    const progress = document.getElementById(name + '_progress');
    const success = document.getElementById(name + '_success');
    const preview = document.getElementById(name + '_preview');
    const previewImg = document.getElementById(name + '_preview_img');
    const errorDiv = document.getElementById(name + '_error');
    const progressBar = document.getElementById(name + '_progressbar');

    if (!input || !dropzone) return;

    // Get upload URL from data attribute or form action
    const uploadUrl = dropzone.closest('form')?.dataset.uploadUrl || input.dataset.uploadUrl;

    // Drag and drop styling
    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            dropzone.style.borderColor = '#0d6efd';
            dropzone.style.background = '#e7f1ff';
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            dropzone.style.borderColor = '#dee2e6';
            dropzone.style.background = '#f8f9fa';
        });
    });

    // Handle file selection
    input.addEventListener('change', async function(e) {
        const file = e.target.files[0];
        if (!file) return;

        // Show local preview immediately
        const reader = new FileReader();
        reader.onload = function(e) {
            if (previewImg && preview) {
                previewImg.src = e.target.result;
                preview.classList.remove('d-none');
            }
        };
        reader.readAsDataURL(file);

        // If upload URL is provided, upload automatically
        if (uploadUrl) {
            await uploadFile(file, uploadUrl, {
                placeholder, progress, success, errorDiv, progressBar, preview, previewImg
            });
        }
    });
}

async function uploadFile(file, url, elements) {
    const { placeholder, progress, success, errorDiv, progressBar } = elements;

    // Show progress
    placeholder.classList.add('d-none');
    progress.classList.remove('d-none');
    success.classList.add('d-none');
    errorDiv.classList.add('d-none');

    const formData = new FormData();
    formData.append('file', file);

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                'Accept': 'application/json',
            },
            body: formData,
        });

        const data = await response.json();

        if (data.success) {
            progress.classList.add('d-none');
            success.classList.remove('d-none');

            // Auto reload after 1.5 seconds
            setTimeout(() => location.reload(), 1500);
        } else {
            throw new Error(data.message || 'Có lỗi xảy ra');
        }
    } catch (error) {
        progress.classList.add('d-none');
        placeholder.classList.remove('d-none');
        errorDiv.textContent = error.message;
        errorDiv.classList.remove('d-none');
        errorDiv.classList.add('d-block');
    }
}
</script>
@endpush
@endonce

