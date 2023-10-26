<section id="widget__teacher-monthly-sale">
    <div class="header p-0 card-info sticky-header overflow-inherit">
        <div class="item active ms-auto">
            <span class="title">آمار فروش ماهانه</span>
        </div>
        <span class="title text-secondary-50 fw-400 d-none d-sm-flex">۲۲۵ فروش تا امروز</span>
        <div class="item py-0 ps-0">
            <a href="{{ site_url('teacher-sale-details') }}" class="btn-primary  sm px-4">
                جزئیات فروش
            </a>
        </div>
        @include('components.filter', ['inputName'=>'widget__teacher-monthly-sale'])
    </div>
    <div class="content">
        <div id="chart_widget__teacher_monthly_sale" class="padding-top"></div>
    </div>
</section>
