@if($paginator->hasPages())
    <div class="pagination">

        <span class="fa-number">{{ number_format($paginator->total()) }} مورد</span>

        @if(! $paginator->onFirstPage())
            <a href="{{ $paginator->url(1) }}" class="si-chevrons-right-r fa-number"></a>
        @endif

        {{-- Pagination Elements --}}
        @foreach($elements as $element)
            {{-- Array Of Links --}}
            @if(is_array($element))
                @foreach($element as $page => $url)
                    @php($currentPage = $paginator->currentPage())
                    @if($page == $currentPage)
                        <input type="text" value="{{ $page }}">
                    @else
                        @if($page > $currentPage - 3 && $page < $currentPage + 3)
                            <a class="{{ $currentPage }} fa-number" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endif
                @endforeach
            @endif
        @endforeach

        @if(! $paginator->onLastPage())
            <a href="{{ $paginator->url($paginator->lastPage()) }}" class="si-chevrons-left-r"></a>
        @endif
    </div>
@endif
