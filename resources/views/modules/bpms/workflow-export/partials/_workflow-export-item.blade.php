<div class="nestable">
    <div class="list-row sm grid">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <small class="title">{{ $workflowExport->user_name }}</small>
            </div>
            <div class="separator"></div>
            <div class="list-col lg">
                <small class="title">{{ $workflowExport->created_at }}</small>
            </div>
            <div class="separator"></div>
            <div class="list-col lg">
                <small class="title">{{ $workflowExport->record_count }}</small>
            </div>
            <div class="separator"></div>
        </div>

        <a href="{{ $workflowExport->download_url }}" {{$workflowExport->disableDownload ? 'disabled="true"' : ''}}
        download="download" class="row-icon btn-circle sm si-file-download" data-tooltip="{{ $workflowExport->tooltip }}"></a>
    </div>
</div>
</div>
