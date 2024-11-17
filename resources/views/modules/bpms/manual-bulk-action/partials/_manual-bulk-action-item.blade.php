<div class="nestable">
    <div class="list-row sm grid">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <small class="title">{{ $manualBulkAction->user_name }}</small>
            </div>
            <div class="separator"></div>
            <div class="list-col sm">
                <span class="badge sm badge-danger">{{ $manualBulkAction->badge }}</span>
            </div>
            <div class="separator"></div>
            <div class="list-col lg">
                <small class="title">{{ $manualBulkAction->created_at }}</small>
            </div>
            <div class="separator"></div>
            <div class="list-col lg">
                <small class="title">{{ $manualBulkAction->record_count }}</small>
            </div>
        </div>

        @if($manualBulkAction->show_download)
            <a {{ $manualBulkAction->disable_download ? '' : "href=".$manualBulkAction->download_url }}
               {{$manualBulkAction->disable_download ? 'disabled="true"' : ''}}
            download="download" class="row-icon btn-circle sm si-file-download" data-tooltip="{{ $manualBulkAction->tooltip }}"></a>
        @endif
    </div>
</div>
</div>
