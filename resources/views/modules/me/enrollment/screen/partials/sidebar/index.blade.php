<section class="section-chapters scrollable top-0">

    <div class="header p-0 card-info position-sticky sticky-top">
        <div class="item w-100 ps-2">
            <span class="title">{{ isset($chapter) ? $chapter->title : 'سرفصل‌ها' }}</span>
            <button class="btn-circle sm si-menu-r mt-neg-10 mb-neg-10 me-auto d-flex d-xl-none" onclick="toggleClass(this, '.section-chapters', 'show')"></button>
        </div>
    </div>



    <div class="content pb-0">
        @relativeInclude('partials._chapter-progress')
        @isset($chapter)
            @relativeInclude('partials._chapter-items')
        @endisset
{{--        @relativeInclude('partials._chapters-list')--}}
    </div>
</section>
