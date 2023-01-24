@php
    $total = $timeline['total'] ?? null;
    $imported = $timeline['imported'] ?? null;
@endphp
<div class="list-row timeline {{ $site->in_process == $name ? 'warning' : '' }}">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title fw-700">{{ $timeline['name_fa'] }}</span>
            </div>
            <i class="separator {{ $timeline['icon'] }}"></i>
            <div class="list-col sm">
                <span class="title fw-700">{{ $total ?? '%' }}</span>
            </div>
        </div>
        @if(! is_null($total) && $total == $imported)
            <div href="#" class="btn-outline-success sm success">
                <span>ایمپورت شد</span>
            </div>
        @elseif($site->in_process == $name && ! is_null($total) && ! is_null($imported))
            <div class="progress mx-3" style="width: 120px">
                <span style="width: {{ ($total / 100) * $imported }}%">
                    {{ ($total / 100) * $imported }}٪
                </span>
            </div>
            <div href="#" class="btn-outline-warning sm spinner-left text-warning">
                <span>در حال ایمپورت</span>
            </div>
        @endif
    </div>
</div>
