<ol class="breadcrumb responsive-lg">
    <li><a href="{{ route('dashboard.subscriber') }}">داشبورد</a></li>
    @foreach($items as $link => $title)
        @if(is_string($link))
            <li><a href="{{ $link }}">{{ $title }}</a></li>
        @else
            <li class="active" aria-current="page">{{ $title }}</li>
        @endif
    @endforeach
</ol>
