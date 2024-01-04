<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <span class="title">{{ $hook->title_fa }}</span>
                <small class="subtitle">{{ $hook->title_en }}</small>
            </div>
        </div>
{{--        <div class="copy-toast" data-jsc="copy" data-value="{{ rand(1,100) }}">#topic</div>--}}
        <div class="list-col align-items-end">
            <small class="subtitle" style="color:{{ $hook->status->color() }}">{{ $hook->status->toPersian() }}</small>
        </div>
        <a href="{{ route('cms.hook.excel', $hook->id)}}" class="row-icon btn-circle sm si-chart-bar"
           target="_blank"></a>
        <a href="{{ $hook->fileDownloadLink }}" class="row-icon btn-circle sm si-file-download" target="_blank"></a>
        <a href="{{ $hook->bannerDownloadLink }}" target="_blank" class="row-icon btn-circle sm si-image-download"></a>
        <span class="sm copy-toast" data-jsc="copy" data-value="{{ $hook->landing_short_url }}">landing url</span>
        <span class="sm copy-toast" data-jsc="copy" data-value="[hook type=form]{{ route('hook.landing', $hook->id) }}[/hook]">hook</span>
        <a href="{{ route('cms.hook.edit', $hook->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
        <span class="row-icon btn-circle">{{ to_persian($hook->file_download_count) }}</span>
        <span class="row-icon btn-circle">{{ to_persian($hook->downloads_count) }}</span>
        <a class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-modal='{"action":"{{ route('cms.hook.delete', $hook->id) }}","header":"حذف قلاب","message":"آیا قصد دارید این قلاب را حذف کنید؟","btn":"بستن"}'>
        </a>
    </div>
</div>
