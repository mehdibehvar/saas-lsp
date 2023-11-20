<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img src="{{ $enrollment->entity->icon }}"
                 alt="{{ $enrollment->entity->title ?? $enrollment->entity->name_fa }}">
            <div class="list-col md">
                <span style="white-space: nowrap;overflow: hidden;"
                      class="title">{{ $enrollment->entity->title ?? $enrollment->entity->name_fa }}</span>
            </div>
            <div class="separator"></div>
            <div class="list-col">
                <small data-tooltip="{{ nice_remaining_time($enrollment->created_at) }}"
                       class="title">{{ nice_date($enrollment->created_at, '%d %B Y h:i') }}</small>
                <span class="subtitle fa-number">{{ number_format($enrollment->pay_amount) }} تومان</span>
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
        <a href="#" class="row-icon btn-circle sm si-chart-line" data-tooltip="مشاهده آمار"></a>
    </div>
</div>
