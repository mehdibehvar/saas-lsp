@php
    $teacherMonthlySaleData=[
     'monthSale'=>[44, 50, 41, 67, 22, 41, 20, 35, 75, 32, 25, 16],
     'studentsNum'=>[123, 142, 15, 127, 143, 202, 117, 131, 122, 70, 112, 106]
    ]
@endphp
<section id="widget__teacher-monthly-sale">
    <div class="header p-0 card-info sticky-header overflow-inherit">
        <div class="item active ms-auto">
            <span class="title">آمار فروش ماهانه</span>
        </div>
        <span class="title text-secondary-50 fw-400 d-none d-sm-flex">۲۲۵ فروش تا امروز</span>
        <div class="item py-0 ps-0">
            <a href="{{ route('teacher-sale-details') }}" class="btn-primary  sm px-4">
                جزئیات فروش
            </a>
        </div>
        @include('components.filter', ['inputName'=>'widget__teacher-monthly-sale'])
    </div>
    <div class="content">
        <div id="chart_widget__teacher_monthly_sale" class="padding-top" data-json="{{ @json_encode($teacherMonthlySaleData) }}"></div>
    </div>
</section>
