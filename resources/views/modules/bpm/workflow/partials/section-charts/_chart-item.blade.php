<div class="list-row type-text hover-action">
    <div class="content">
        <i class="separator si-chart-pie"></i>
        <div class="list-col">
            <span class="title sm fw-600">
                {{ $report['type'] }}
            </span>
            <div class="options ha-show">
                <a href="#">ویرایش</a>
                <a class="text-danger-dark" href="#">زباله‌دان</a>
            </div>
        </div>
        <div class="list-col">
            <span class="subtitle">{{ $report['field'] }}</span>
        </div>
        <div class="list-col">
            <span class="subtitle">{{ $report['label'] }}</span>
        </div>
        <div class="list-col">
            <span class="subtitle">{{ $report['entity'] }}</span>
        </div>
        <div class="list-col">
            <span class="subtitle">{{ $report['function'] }}</span>
        </div>
        <div class="list-col">
            <span class="subtitle">{{ $report['group_by'] }}</span>
        </div>
        <div class="list-col">
            <span class="subtitle">{{ $report['value_grouping'] }}</span>
        </div>
    </div>
</div>
