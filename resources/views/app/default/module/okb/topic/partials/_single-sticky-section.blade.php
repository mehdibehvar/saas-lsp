<section class="md h-fit transparent drawer-section">
    <section class="transparent sticky-top drawer-section">
        <a href="#form" class="btn-primary w-100 d-none d-lg-inline-flex">ارسال پاسخ جدید</a>
        <section class="padding">
            <div class="section-cta">
                <div class="footer">
                    <div class="text">
                        <i class="icon si-comment-2-question"></i>
                        <span class="title"> سوال متداول</span>
                    </div>
                    <div class="separator"></div>
                    <div class="text">
                        <span class="badge-warning sm">۲</span>
                        <span class="title">پاسخ</span>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="header">
                <span class="title text-secondary-50">تاپیک‌های مرتبط</span>
            </div>
            <div class="content">
                <div class="list hoverable-list inline">
                    @for($i=1;$i < 6; $i++)
                        <a href="#">
                            <i class="icon si-chart-bar-r"></i>
                            <span class="">{{ FAKER('article') }}
                            <span class="info">{{ '('.PERSIAN_NUMBER(rand(1,1000)).' ♥'.')' }}</span></span>
                        </a>
                    @endfor
                </div>
            </div>
        </section>


    </section>
</section>
