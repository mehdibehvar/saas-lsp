<section class="section-chapters scrollable top-0">

    <div class="header p-0 card-info position-sticky sticky-top">
        <div class="item w-100 ps-2">
            <span class="title">{{ isset($startItemTransformer['chapter']) ? $startItemTransformer['chapter']->title : 'سرفصل‌ها' }}</span>
            <button class="btn-circle sm si-menu-r mt-neg-10 mb-neg-10 me-auto d-flex d-xl-none" onclick="toggleClass(this, '.section-chapters', 'show')"></button>
        </div>
    </div>



    <div class="content pb-0">
        @relativeInclude('partials._chapter-progress')
        @isset($startItemTransformer['chapter'])
            @relativeInclude('partials._chapter-items')
        @endisset
        <div class="footer padding-x py-1 py-sm-2 py-md-3">
            <a href="{{ $startItemTransformer['product']->chapters_url}}" class="btn sm transparent ms-auto pe-0" data-tooltip="">
                <i class="si-menu-r"></i>
                سرفصل‌ها
            </a>

            @if(!is_null($startItemTransformer['nextChapter']))
                <a href="{{ route('course.item',[$startItemTransformer['product']->slug,$startItemTransformer['nextChapter']->id,$startItemTransformer['item']->id]) }}" class="btn sm transparent me-auto ps-0" data-tooltip="{{ $startItemTransformer['nextChapter']->title }}">
                    سرفصل بعد
                    <i class="si-chevron-left-r"></i>
                </a>
            @endif
{{--            <a href="{{  }}" class="btn sm transparent me-auto ps-0" data-tooltip="">--}}
{{--                سرفصل بعد--}}
{{--                <i class="si-chevron-left-r"></i>--}}
{{--            </a>--}}
        </div>

    </div>
</section>
