<button class="sm transparent light me-auto padding-x mb-2 mt-auto" onclick="toggleClass(this, '#chapters', 'd-none');$(this).toggleClass('active')">
    لیست سرفصل‌ها
    <i class="si-chevron-down-r"></i>
</button>

<div class="list inline hoverable-list sm bg-primary-3 p-sm padding-y d-none mt-0" id="chapters">
    @foreach($startItemTransformer['chapters'] as $chapterItem)
        <a class="padding-x {{ isset($chapter) ? ($chapterItem->id == $chapter->id ? 'active' : '') : '' }}" {!! (isset($chapter) or (isset($chapterItem->items) and !is_null($chapterItem->firstItemOfChapter()))) ? 'href="'.route('me.enrollment.screen',[$startItemTransformer['product']->id,$startItemTransformer['chapterItem']->id,$chapterItem->firstItemOfChapter()?->id]).'"' :'' !!}>
            <i class="icon sm si-chart-bar"></i>
            <span class="truncate">{{ $chapterItem->title }}</span>
            @if($chapterItem->progress_percent > 0)
                <span class="progress sm bg-primary-25 me-auto" style="min-width: 60px;max-width: 60px">
                    <span style="width: {{ $chapterItem->progress_percent.'%' }}"></span>
                </span>
                @endif
        </a>
    @endforeach
</div>
@if(isset($startItemTransformer['chapter']))
    <div class="d-flex bg-primary-15 padding-x py-1 py-sm-2 py-md-3 flex-row justify-content-between w-100">
        @if(!is_null($startItemTransformer['prevChapter']))
            <a href="{{ safe_route('me.enrollment.screen',[$startItemTransformer['product']->id,$startItemTransformer['prevChapter']->id,$startItemTransformer['item']->id]) }}" class="btn sm transparent ms-auto pe-0" data-tooltip="{{ $startItemTransformer['prevChapter']->title }}">
                <i class="si-chevron-right-r"></i>
                سرفصل قبل
            </a>
        @endif
        @if(!is_null($startItemTransformer['nextChapter']))
            <a href="{{ safe_route('me.enrollment.screen',[$startItemTransformer['product']->id,$startItemTransformer['nextChapter']->id,$startItemTransformer['item']->id]) }}" class="btn sm transparent me-auto ps-0" data-tooltip="{{ $startItemTransformer['nextChapter']->title }}">
                سرفصل بعد
                <i class="si-chevron-left-r"></i>
            </a>
        @endif
    </div>
@endif
