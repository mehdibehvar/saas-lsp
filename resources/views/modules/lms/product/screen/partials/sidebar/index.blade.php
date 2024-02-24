<section class="section-chapters scrollable top-0">

    <div class="header p-0 card-info position-sticky sticky-top">
        <div class="item w-100 ps-2">
            <span class="title">{{ isset($startItemTransformer['chapter']) ? $startItemTransformer['chapter']->title : 'سرفصل‌ها' }}</span>
            <button class="btn-circle sm si-cross-r mt-neg-10 mb-neg-10 me-auto d-flex d-xl-none" onclick="toggleClass(this, '.section-chapters', 'show')"></button>
        </div>
    </div>

    <div class="content pb-0">
        @relativeInclude('partials._chapter-progress')
        @isset($startItemTransformer['chapter'])
            @relativeInclude('partials._chapter-items')
        @endisset
        <div class="footer padding-x py-1 py-sm-2 py-md-3">
            @if($startItemTransformer['prevChapterLink'])
                <a href="{{ $startItemTransformer['prevChapterLink'] }}" class="btn sm transparent pe-0"
                   data-tooltip="{{ $startItemTransformer['prevChapter']->title }}">
                    <i class="si-chevron-right-r"></i>
                    سرفصل قبل
                </a>
            @endif

            @if($startItemTransformer['nextChapterLink'])
                <a href="{{ $startItemTransformer['nextChapterLink'] }}" class="btn sm transparent me-auto ps-0"
                   data-tooltip="{{ $startItemTransformer['nextChapter']->title }}">
                    سرفصل بعد
                    <i class="si-chevron-left-r"></i>
                </a>
            @endif
        </div>
    </div>
</section>
