<div class="replay">
    <div class="header">
        <span class="title t-title md">{{ $topic->title }}</span>
        <div class="actions">
            <a href="#" class="btn-circle sm si-edit-3-r"></a>
            <a href="#" class="btn-circle sm si-cross-r"></a>
        </div>
    </div>
    <div class="content">
        {!! $topic->content !!}
    </div>
    <div class="row justify-content-between align-items-end">
        <div class="col-xl-7 col-lg-6 col-sm-6 d-inline-flex align-items-center vote-box">
            @relativeInclude('_single-votes', ['entity' => $topic])
        </div>
        <div class="col-lg-4 col-sm-5 col-7 me-auto">
            <div class="badge-info">
                <div class="avatar">
                    <img class="avatar" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
                    <i class="si-quotes bg-danger"></i>
                </div>
                <div class="text">
                    <span class="title">{{ $topic->creator->display_name }}</span>
                    <span class="subtitle">{{ $topic->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
