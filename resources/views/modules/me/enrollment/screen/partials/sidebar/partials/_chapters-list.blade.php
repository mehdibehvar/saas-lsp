<div class="list inline hoverable-list borderable d-none bg-primary-10" id="chapters">
    @foreach($chapters as $chapterItem)
        <a class="padding-x {{ $chapterItem->id == $chapter->id ? 'active' : '' }}" href="{{ route('me.enrollment.screen',[$product->id,$chapterItem->id,$chapterItems[0]->id]) }}">
            <i class="icon si-chart-bar"></i>
            <span class="truncate">{{ $chapterItem->title }}</span>
            <span class="info">
                                    <span>{{ PERSIAN_NUMBER(rand(1,100)).'٪' }}</span>
                                </span>
        </a>
    @endforeach
</div>
