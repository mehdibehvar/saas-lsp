<div class="list inline hoverable-list borderable bg-primary-10 d-none" id="chapters">
    @foreach($chapters as $chapterItem)
        <a class="padding-x {{ isset($chapter) ? ($chapterItem->id == $chapter->id ? 'active' : '') : '' }}" {!! isset($chapter) ? 'href="'.route('me.enrollment.screen',[$product->id,$chapterItem->id,$chapterItem->firstItemOfChapter()->id]).'"' :'' !!}>
            <i class="icon si-chart-bar"></i>
            <span class="truncate">{{ $chapterItem->title }}</span>
            <span class="info">
                <span>{{ $chapterItem->progress_percent.'٪' }}</span>
            </span>
        </a>
    @endforeach
</div>
