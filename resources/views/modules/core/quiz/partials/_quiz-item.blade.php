<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <span class="title">{{ $quiz->entity ? $quiz->entity->product->title.' ('.$quiz->entity->title.')' : 'سیستم آموزشی' }}</span>
{{--                <span class="subtitle">{{ $quiz->entity ? $quiz->entity->subtitle : 'سیستم آموزشی' }}</span>--}}
            </div>

{{--            <div class="list-col lg">--}}
{{--                <span class="subtitle">{{ $quiz->stats['views'] }} بازدید <span class="op-30">|</span> {{ $quiz->stats['lead_count'] }} لید <span class="op-30">|</span> نرخ تبدیل: {{ $quiz->stats['conversion_rate'] }}٪</span>--}}
{{--                <span class="subtitle"> {{ $quiz->stats['today_downloads_count'] }} دانلود امروز<span class="op-30">|</span> {{ $quiz->stats['file_downloads_sum'] }} دانلود کل <span class="op-30">|</span>{{ $quiz->stats['new_users_count'] }} عضویت کاربر </span>--}}
{{--            </div>--}}
        </div>
{{--        <div class="list-col sm align-items-end">--}}
{{--            <a href="{{ !is_null($quiz->short_links['landing']['id']) ? route('core.shortlink.stats', $quiz->short_links['landing']['id']) : "#" }}" target="_blank">--}}
{{--                {!! $quiz->stats['leads_chart'] !!}--}}
{{--            </a>--}}
{{--        </div>--}}
        <div class="list-col sm align-items-end">
            <small class="title">{{ $quiz->type->toPersian() }}</small>
        </div>
{{--        <span class="dropdown left rtl border-radius-50 d-block">--}}
{{--            <button class="row-icon btn-circle sm si-file-download-r"></button>--}}
{{--            <div class="menu lg p-2 gap-2">--}}
{{--                @relativeInclude('._hooks-excel-btns',['hook' => $quiz])--}}
{{--            </div>--}}
{{--        </span>--}}
{{--        <span class="sm copy-toast row-icon btn-circle si-external-link-2-r" data-tooltip="{{ $quiz->short_links['landing']['short-url'] ? 'لینک کوتاه' : 'هنوز شورت لینک ساخته نشده است'}}" data-jsc="copy"--}}
{{--              data-value="{{ $quiz->short_links['landing']['short-url'] }}"></span>--}}

{{--        <span class="dropdown left rtl border-radius-50 d-block">--}}
{{--            <button class="row-icon btn-circle sm si-copy-r"></button>--}}
{{--            <div class="menu xl p-2 gap-2">--}}
{{--                @relativeInclude('._hooks-copy-btns',['hook' => $quiz])--}}
{{--            </div>--}}
{{--        </span>--}}
        <a href="{{ route('core.quiz.answer.list', [
            'entity_type' => $quiz->entity_type,
            'entity_id' => $quiz->entity_id,
            'type' => $quiz->type,
            'is_wrapper' => $quiz->is_wrapper
        ]) }}" class="row-icon btn-circle sm si-question"></a>

        <a href="{{ route('core.quiz.manager', [
            'entity_type' => $quiz->entity_type,
            'entity_id' => $quiz->entity_id,
            'type' => $quiz->type,
            'is_wrapper' => $quiz->is_wrapper
        ]) }}" class="row-icon btn-circle sm si-edit-3"></a>

    </div>
</div>
