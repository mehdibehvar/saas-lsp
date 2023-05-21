<ol class="breadcrumb responsive-lg">
    @if(! isset($withoutDashboard))
        <li><a href="{{ route('dashboard.subscriber') }}">داشبورد</a></li>
    @endif
    @foreach($items as $link => $title)
        @if(is_string($link))
            <li><a href="{{ $link }}">{!! $title !!}</a></li>
        @else
            <li class="active">{!! $title !!}</li>
        @endif
    @endforeach
</ol>
