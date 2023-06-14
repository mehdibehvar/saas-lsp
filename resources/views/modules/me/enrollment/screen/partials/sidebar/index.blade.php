<section class="md parent sticky-top">
    <section class="section-chapters sticky-top scrollable">
        <div class="card-info sticky-top bg-white w-100">
            <a class="item shadow-action padding-x min-w-100 w-100 py-3 py-md-4"
               onclick="toggleClass(this, '#chapters', 'd-none');$(this).toggleClass('active')">
                <i class="icon si-chart-bar"></i>
                <span class="text d-inline-flex">
                                <span class="title">انتخاب سرفصل</span>
                            </span>
                <span class="subtitle me-auto d-none d-lg-flex">دیگر سرفصل‌ها</span>
                <i class="icon si-chevron-down-r"></i>
                @include('Component::progress-circle', ['percent' => rand(1,100)])
            </a>
        </div>
        @relativeInclude('partials._chapters-list')
        @relativeInclude('partials._session-list')
    </section>
</section>
