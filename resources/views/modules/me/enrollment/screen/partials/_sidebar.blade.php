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
            </a>
        </div>
        <div class="list inline hoverable-list borderable d-none bg-primary-10" id="chapters">
            @for($i=0;$i<=5;$i++)
                <a class="padding-x" href="#">
                    <i class="icon si-chart-bar"></i>
                    <span class="truncate">{{ FAKER('lesson') }}</span>
                    <span class="info">
                                    <span>{{ PERSIAN_NUMBER(rand(1,100)).'٪' }}</span>
                                    <span>{{ PERSIAN_NUMBER(rand(1,50)).' جلسه' }}</span>
                                </span>
                </a>
            @endfor
        </div>
        <div class="list inline hoverable-list borderable">
            <a class="padding-x" href="#">
                <i class="icon bigger responsive si-play-circle text-success-70"></i>
                <span class="truncate">کلیدهای میانبر</span>
                <span class="info d-none d-lg-flex">
                        <span>۴۹:۵۸<i
                                class="si-time-r position-relative" style="top: -2px"></i></span>
                    </span>
            </a>
            @for($i=0;$i<=30;$i++)
                <a class="padding-x" href="#">
                    <i class="icon bigger responsive si-play-circle {{ rand(0,1) == 0 ? 'text-success-70' : 'text-secondary-15' }}"></i>
                    <span class="truncate">{{ FAKER('lesson') }}</span>
                    <span class="info d-none d-lg-flex">
                            <span>{{ PERSIAN_NUMBER(rand(0,59)).':'.PERSIAN_NUMBER(rand(0,59)) }}<i
                                    class="si-time-r position-relative" style="top: -2px"></i></span>
                        </span>
                </a>
            @endfor
        </div>
    </section>
</section>
