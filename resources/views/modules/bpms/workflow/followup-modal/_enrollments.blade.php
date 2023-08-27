<div class="tab-content enrollments {{ isset($currentTab) && $currentTab == 'enrollments' ? 'active' : '' }}">
    <div class="card h-100">

        <div class="header py-3">
            <i class="icon si-credit-card-r"></i>
            <span class="title">خریدها و اقدامات کاربر</span>
        </div>

        <div class="p-0 gap-0">
            @if($task->user?->enrollments->count() > 0)
                @foreach($task->user->enrollments as $enrollment)
                    <div class="list-row">
                        <div class="content">
                            <div class="scrollable">
                                <img src="{{ $enrollment->entity->icon }}" alt="{{ $enrollment->entity->title ?? $enrollment->entity->name_fa }}">
                                {{--                            <i class="icon {{ FAKER('course_icon') }}" style="color: <?=COLOR_MAKER() ?>"></i>--}}
                                <div class="list-col md">
                                    <small class="subtitle">(مجازی - دوره آموزشی)</small>
                                    <span class="title">{{ $enrollment->entity->title ?? $enrollment->entity->name_fa }}</span>
                                </div>
                                <div class="separator"></div>
                                <div class="list-col">
                                    <small class="title fa-number">{{ verta($enrollment->created_at)->format('%d %B Y') }}</small>
                                    <span class="subtitle fa-number">{{ number_format($enrollment->pay_amount) }} تومان</span>
                                </div>
                                <div class="list-col">
                                    {{--<small class="subtitle">seo:google</small>--}}
{{--                                    <small class="title">پیشرفت</small>--}}
{{--                                    <span class="subtitle fa-number">{{ $enrollment->entity->userProgress($task->user->id) }}% (3 از ۷ جلسه)</span>--}}
                                </div>
                                <div class="list-col">
                                    {{--<small class="subtitle">seo:google</small>--}}
                                    <small class="title">آخرین مشاهده</small>
                                    <span class="subtitle fa-number">12 مرداد 1375 (سه ماه پیش)</span>
                                </div>

                            </div>
                            <a href="#" class="row-icon btn-circle sm si-chart-line" data-tooltip="مشاهده آمار"></a>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="px-4">خریدی یافت نشد.</p>
            @endif
        </div>

    </div>
</div>
