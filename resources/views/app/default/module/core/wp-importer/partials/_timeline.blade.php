@php
    $total = $timeline['total'] ?? null;
    $imported = $timeline['imported'] ?? null;
    $class = '';
    if (! is_null($total) && $total <= $imported) {
        $class = 'success';
    }elseif(isset($site) && $site->in_process == $name) {
        $class = 'warning';
    }
@endphp
<div class="list-row timeline {{ $class }}">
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
        @if(! is_null($total) && $total <= $imported)
            <div href="#" class="btn-outline-success sm success">
                <span>ایمپورت شد</span>
            </div>
        @elseif(isset($site) && $site->in_process == $name && ! is_null($total) && ! is_null($imported))
            <div class="progress mx-3" style="width: 120px">
                <span style="width: {{ $imported / ($total / 100) }}%">
                    {{ floor($imported / ($total / 100)) }}٪
                </span>
            </div>
            <div href="#" class="btn-outline-warning sm spinner-left warning">
                <span>در حال ایمپورت</span>
            </div>
        @elseif(isset($site))
            <div href="#" class="btn-outline-secondary sm secondary" data-jsc="ajax-request"
                 data-ajax='{"route":"{{ route('core.wp.importer.start', $site->id) }}","_token":"{{ csrf_token() }}","action":"refresh","type":"{{ $name }}"}'>
                <span>شروع ایمپورت</span>
            </div>
        @endif
    </div>
</div>
