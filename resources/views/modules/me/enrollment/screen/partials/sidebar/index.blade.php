<section class="md parent sticky-top">
    <section class="section-chapters sticky-top scrollable">
        <div class="card-info sticky-top bg-white w-100">
            <a class="item shadow-action padding-x min-w-100 w-100 py-3 py-md-4"
               onclick="toggleClass(this, '#chapters', 'd-none');$(this).toggleClass('active')">
                <span class="text d-inline-flex">
                                <span class="title">{{ isset($chapter) ? $chapter->title : 'سرفصل‌ها' }}</span>
                            </span>
            </a>
        </div>
        @relativeInclude('partials._chapters-list')
        @isset($chapter)
            @relativeInclude('partials._chapter-items')
        @endisset
    </section>
</section>
