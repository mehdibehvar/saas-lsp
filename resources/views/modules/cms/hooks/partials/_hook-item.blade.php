<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <span class="title">{{ $hook->title_fa }}</span>
                <span class="subtitle">{{ $hook->subtitle }}</span>
            </div>

            <div class="list-col lg">
                <span class="subtitle">{{ $hook->stats['views'] }} بازدید <span class="op-30">|</span> {{ $hook->stats['lead_count'] }} لید <span class="op-30">|</span> نرخ تبدیل: {{ $hook->stats['conversion_rate'] }}٪</span>
                <span class="subtitle"> {{ $hook->stats['today_downloads_count'] }} دانلود امروز<span class="op-30">|</span> {{ $hook->stats['file_downloads_sum'] }} دانلود کل <span class="op-30">|</span>{{ $hook->stats['new_users_count'] }} عضویت کاربر </span>
            </div>
        </div>
        <div class="list-col sm align-items-end">
            <a href="{{ !is_null($hook->short_links['landing']['id']) ? safe_route('core.shortlink.stats', $hook->short_links['landing']['id']) : "#" }}" target="_blank">
                {!! $hook->stats['leads_chart'] !!}
            </a>
        </div>
        <div class="list-col sm align-items-end">
            <small class="title {{ $hook->status['color'] }}">{{ $hook->status['fa'] }}</small>
        </div>
        <span class="dropdown left rtl border-radius-50 d-block">
            <button class="row-icon btn-circle sm si-file-download-r"></button>
            <div class="menu lg p-2 gap-2">
                @relativeInclude('._hooks-excel-btns',['hook' => $hook])
            </div>
        </span>
        <span class="sm copy-toast row-icon btn-circle si-external-link-2-r" data-tooltip="{{ $hook->short_links['landing']['short-url'] ? 'لینک کوتاه' : 'هنوز شورت لینک ساخته نشده است'}}" data-jsc="copy"
              data-value="{{ $hook->short_links['landing']['short-url'] }}"></span>

        <span class="dropdown left rtl border-radius-50 d-block">
            <button class="row-icon btn-circle sm si-copy-r"></button>
            <div class="menu xl p-2 gap-2">
                @relativeInclude('._hooks-copy-btns',['hook' => $hook])
            </div>
        </span>
        <a href="{{ safe_route('cms.hook.edit', $hook->id) }}" class="row-icon btn-circle sm si-edit-3"></a>

    </div>
</div>
