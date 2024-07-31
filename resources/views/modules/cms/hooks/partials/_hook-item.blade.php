<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <span class="title">{{ $hook->title_fa }}</span>
                <span class="subtitle">{{ $hook->subtitle }}</span>
            </div>

            <div class="list-col xl">
                <div class="d-flex align-items-start">
                    <div>
                        <span class="subtitle"><span style="font-weight:bold;">کل</span>: {{ $hook->stats['views'] }} <i
                                data-tooltip="بازدید" class="si-eye-r"></i> <span class="op-30">|</span> {{ $hook->stats['file_downloads_sum'] }} <i
                                data-tooltip="دانلود" class="si-file-download-r"></i> <span class="op-30">|</span>  {{ $hook->stats['lead_count'] }}<i
                                data-tooltip="لید" class="si-smartphone-r"></i> <span class="op-30">|</span> {{ $hook->stats['new_users_count'] }} <i
                                data-tooltip="عضویت کاربر" class="si-user-plus-r"></i> </span>
                        <span class="subtitle"><span style="font-weight:bold;">امروز</span> :  {{ $hook->stats['today_downloads_count'] }} <i
                                data-tooltip="دانلود" class="si-file-download-r"></i> <span class="op-30">|</span>{{ $hook->stats['today_lead_count'] }} <i
                                data-tooltip="لید" class="si-smartphone-r"></i><span class="op-30">|</span>{{ $hook->stats['today_new_users_count'] }} <i
                                data-tooltip="عضویت کاربر" class="si-user-plus-r"></i>
                        </span>
                    </div>
                    <div class="mx-4">
                        <span class="badge-{{$hook->stats['conversion_rate_color']}} sm">%{{ $hook->stats['conversion_rate'] }}</span>
                    </div>
                </div>

            </div>
        </div>
        <div class="list-col sm align-items-end m-0">
            <a href="{{ !is_null($hook->short_links['landing']['id']) ? safe_route('core.shortlink.stats', $hook->short_links['landing']['id']) : "#" }}"
               target="_blank">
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
        <span class="sm copy-toast row-icon btn-circle si-external-link-2-r"
              data-tooltip="{{ $hook->short_links['landing']['short-url'] ? 'لینک کوتاه' : 'هنوز شورت لینک ساخته نشده است'}}"
              data-jsc="copy"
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
