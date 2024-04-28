<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img src="{{ storage_url($portfolio->thumbnail_uri) }}" alt="{{ $portfolio->name }}" data-tooltip="آیدی: {{ to_persian($portfolio->id) }}" class="avatar lg border-radius-0">

            <div class="list-col lg">
                <span class="title">{{ $portfolio->name }}</span>
                <span class="subtitle">{{ $portfolio->brand?->name_fa }}، {{ $portfolio->main_category_title }}</span>
            </div>

            <div class="list-col lg">
                <span class="subtitle">شروع: {{ $portfolio->start_date_fa }}</span>
                <span class="subtitle">پایان: {{ $portfolio->end_date_fa }}</span>
            </div>

            <div class="list-col full">
                <span class="subtitle">{{ $portfolio->status->toPersian() }}</span>
                <div class="progress sm mt-2" data-tooltip="{{$portfolio->progress_percent}}%" data-tooltip-uid="omipz72">
                    <div class="progress-bar" role="progressbar" style="width: {{$portfolio->progress_percent}}%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
        <a href="{{ safe_route('portfolio.edit', $portfolio->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
        <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-modal='{"action":"{{ safe_route('portfolio.api.admin.v3.portfolio.delete', $portfolio->id) }}","method":"delete", "header":"حذف پروژه","message":"آیا قصد دارید این پروژه را حذف کنید؟","btn":"حذف"}'></a>
    </div>
</div>
