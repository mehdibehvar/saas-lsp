<div class="list-row grid sm mb-0">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg border-radius-0" src="{{ $enrollment->entity->icon_single_color['url'] ?? '' }}"
                 alt="{{ $enrollment->entity->title ?? $enrollment->entity->name_fa }}">
            <div class="list-col md">
                <span class="title">{{ $enrollment->entity->title ?? $enrollment->entity->name_fa }}</span>
            </div>
            {{--                                <div class="list-col">--}}
            {{--<small class="subtitle">seo:google</small>--}}
            {{--                                    <small class="title">پیشرفت</small>--}}
            {{--                                    <span class="subtitle fa-number">{{ $enrollment->entity->userProgress($task->user->id) }}% (3 از ۷ جلسه)</span>--}}
            {{--                                </div>--}}
            {{--                                <div class="list-col">--}}
            {{--<small class="subtitle">seo:google</small>--}}
            {{--                                    <small class="title">آخرین مشاهده</small>--}}
            {{--                                    <span class="subtitle fa-number">12 مرداد 1375 (سه ماه پیش)</span>--}}
            {{--                                </div>--}}
        </div>
        <div class="separator si-calendar-dates-r"></div>
        <div class="list-col">
            <small data-tooltip="{{ nice_remaining_time($enrollment->created_at) }}"
                class="subtitle">{{ nice_date($enrollment->created_at, '%d %B Y h:i') }}</small>
        </div>
        <span class="subtitle fa-number">{{ number_format($enrollment->pay_amount) }} تومان</span>
        <a href="#" class="row-icon btn-circle sm si-chart-line" data-tooltip="مشاهده آمار"></a>
    </div>
</div>
