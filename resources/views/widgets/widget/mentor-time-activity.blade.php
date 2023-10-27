@php

$mentorTimeActivityData=[
    'xpData'=>[7, 8, 10, 20, 6, 7, 18, 10, 7, 6, 7, 6],
    'ipData'=>[12, 20, 16, 12, 15, 12, 13, 16, 12, 15, 12, 15, ],
    'likesData'=>[7, 19, 16, 16, 19, 17, 19, 16, 16, 19, 17, 19],
    'answersData'=>[20, 22, 21, 18, 21, 20, 22, 21, 23, 21, 23, 21],
    'dateTime'=>[]
]
 @endphp
<section class="transparent" id="widget__mentor-time-activity">
    <div class="header p-0 card-info sticky-header overflow-inherit">
        <div class="item active ms-auto">
        <span class="title"> فعالیت زمانی شما</span>
        </div>
        <span class="title text-secondary-50 fw-400 d-none d-sm-flex">۲۲۵ فروش تا امروز</span>
        @include('components.filter', ['inputName'=>'widget__mentor-time-activity'])
    </div>
    <div class="content">
        <div id="chart_widget__mentor_time_activity" data-json="{{ @json_encode($mentorTimeActivityData) }}"></div>
    </div>
</section>
