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
        <section class="mt-4">
            <div class="header">
                <span class="title text-secondary-50">لیست تاپیک‌های مرتبط</span>
            </div>
            <div class="content">
                <div class="list hoverable-list p-sm">
                    @for($i=1;$i < 6; $i++)
                        <a href="#">
                            <i class="icon si-chart-bar-r"></i>
                            <span>{{ FAKER('article') }}</span>
                        </a>
                    @endfor
                </div>
            </div>
        </section>


    </section>
</section>
