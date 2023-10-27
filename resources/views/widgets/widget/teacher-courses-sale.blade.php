@php
    $teacherCoursesSaleData=[]
 @endphp
<section data-jsc="tabs" id="widget__teacher-courses-sale">
    <div class="header p-0 card-info sticky-header overflow-inherit">
        <div class="tab item active">
            <span class="title">فروش دوره ها </span>
        </div>
        <div class="tab item ms-auto">
            <span class="title">لیست</span>
        </div>
        <span class="title text-secondary-50 fw-400 d-none d-sm-flex">۲۲۵ فروش تا امروز</span>
        @include('components.filter', ['inputName'=>'widget__teacher-courses-sal'])
    </div>
    <div class="padding tab-content active">
        <div id="chart_widget__teacher_courses_sale" data-json="{{ @json_encode($teacherCoursesSaleData) }}"></div>
    </div>
    <div class="tab-content padding-bottom">
        <div class="table-responsive">
            <table class="text-center hover-focus header-sm">
                <thead>
                    <tr>
                        <td class="text-end" style="width: 130px">دوره</td>
                        <td style="width: 130px">دانشجو</td>
                        <td style="width: 130px">ماه اخیر</td>
                        <td style="width: 130px">کل</td>
                    </tr>
                </thead>
                <tbody>
                    @for($i=0;$i<4;$i++) <tr>
                        <td class="text-end" style="width: 130px">{{Faker('course') }}</td>
                        <td style="width: 130px">{{ to_persian(rand(50,400)) }}</td>
                        <td style="width: 130px"> {{ to_persian(rand(10,100)) }} میلیون </td>
                        <td style="width: 130px"> {{ to_persian(rand(50,200)) }} میلیون</td>
                        </tr>
                        @endfor
                </tbody>
            </table>
        </div>
    </div>
</section>
