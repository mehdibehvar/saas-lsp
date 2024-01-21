<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col md">
                <span class="title">{{ $hook->title_fa }}</span>
                <span class="subtitle">{{ $hook->subtitle }}</span>
            </div>

            <div class="list-col lg">
                <span class="subtitle">{{ $hook->stats['views'] }} بازدید <span class="op-30">|</span> {{ $hook->stats['file_downloads_sum'] }} دانلود <span class="op-30">|</span> نرخ تبدیل: {{ $hook->stats['conversion_rate'] }}٪</span>
                <span class="subtitle">{{ $hook->stats['new_users_count'] }} کاربر جذب شده <span class="op-30">|</span> {{ $hook->stats['today_downloads_count'] }} دانلود امروز</span>
            </div>
        </div>
        <div class="list-col sm align-items-end">
            <a href="{{ !is_null($hook->short_links['landing']['id']) ? route('core.shortlink.stats', $hook->short_links['landing']['id']) : "#" }}" target="_blank">
                {!! $hook->stats['leads_chart'] !!}
            </a>
        </div>
        <div class="list-col sm align-items-end">
            <small class="title {{ $hook->status['color'] }}">{{ $hook->status['fa'] }}</small>
        </div>
        <a href="{{ route('cms.hook.excel', $hook->id)}}" data-tooltip="خروجی اکسل" class="row-icon btn-circle sm si-file-download"
           target="_blank"></a>
        <a href="{{ $hook->short_links['landing']['short-url'] ?? $hook->short_links['landing']['url'] }}"
           class="sm row-icon btn-circle si-laptop {{ !$hook->short_links['landing']['short-url'] ? 'text-danger' : '' }}"
           data-tooltip="{{ $hook->short_links['landing']['short-url'] ? 'لندینگ' : 'لینک مستقیم را به کاربر ندهید' }}"
           target="_blank"
        ></a>
        <span class="sm copy-toast row-icon btn-circle si-link-2-r" data-tooltip="کپی شورت لینک" data-jsc="copy"
              data-value="{{ $hook->short_links['landing']['short-url'] ?? $hook->short_links['landing']['url'] }}"></span>
        <span class="sm copy-toast row-icon btn-circle si-file-code" data-tooltip="کپی شورت کد" data-jsc="copy"
              data-value="{{ $hook->form_short_code }}"></span>
        <a href="{{ route('cms.hook.edit', $hook->id) }}" class="row-icon btn-circle sm si-edit-3"></a>

    </div>
</div>
