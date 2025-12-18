{{-- Data Table Component --}}
@props([
    'id' => 'dataTable',
    'title' => null,
    'description' => null,
    'striped' => true,
    'hover' => true,
    'bordered' => false,
    'responsive' => true,
    'searchable' => false,
    'searchPlaceholder' => 'Tìm kiếm...',
])

<div {{ $attributes->merge(['class' => 'card']) }}>
    {{-- Card Header --}}
    @if($title || isset($actions))
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-3 py-3">
        <div>
            @if($title)
                <h5 class="card-title mb-0">{{ $title }}</h5>
            @endif
            @if($description)
                <p class="card-text text-muted small mb-0">{{ $description }}</p>
            @endif
        </div>
        @isset($actions)
            <div class="d-flex flex-wrap gap-2">
                {{ $actions }}
            </div>
        @endisset
    </div>
    @endif

    {{-- Search Bar --}}
    @if($searchable)
    <div class="card-body border-bottom py-3">
        <div class="row g-3 align-items-center">
            <div class="col-auto">
                <label class="form-label mb-0 small text-muted">Tìm kiếm:</label>
            </div>
            <div class="col-auto">
                <div class="input-group input-group-sm" style="width: 280px;">
                    <span class="input-group-text bg-light border-end-0">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </span>
                    <input type="text" class="form-control bg-light border-start-0 table-search"
                           data-table="{{ $id }}" placeholder="{{ $searchPlaceholder }}">
                </div>
            </div>
            @isset($filters)
                {{ $filters }}
            @endisset
        </div>
    </div>
    @endif

    {{-- Table --}}
    @if($responsive)
    <div class="table-responsive">
    @endif
        <table class="table @if($striped) table-striped @endif @if($hover) table-hover @endif @if($bordered) table-bordered @endif mb-0" id="{{ $id }}">
            @isset($header)
                <thead class="table-light">
                    {{ $header }}
                </thead>
            @endisset

            <tbody>
                {{ $slot }}
            </tbody>

            @isset($footer)
                <tfoot>
                    {{ $footer }}
                </tfoot>
            @endisset
        </table>
    @if($responsive)
    </div>
    @endif

    {{-- Pagination --}}
    @isset($pagination)
    <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-3 py-3">
        @isset($info)
            <div class="text-muted small">
                {{ $info }}
            </div>
        @else
            <div class="text-muted small">
                Hiển thị kết quả
            </div>
        @endisset
        <nav>
            {{ $pagination }}
        </nav>
    </div>
    @endisset
</div>

@if($searchable)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInputs = document.querySelectorAll('.table-search');
    searchInputs.forEach(function(input) {
        input.addEventListener('keyup', function() {
            const tableId = this.dataset.table;
            const table = document.getElementById(tableId);
            if (!table) return;

            const filter = this.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');

            rows.forEach(function(row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    });
});
</script>
@endpush
@endif

