{{--special classes: sl-replay verified--}}
<div class="replay timeline">
    <div class="header">
        <div class="actions">
            <a href="#" class="btn-circle sm si-edit-3-r"></a>
            <a href="#" class="btn-circle sm si-cross-r"></a>
        </div>
    </div>
    <div class="content">{!! $reply->content !!}</div>
    <div class="row justify-content-between align-items-end">
        <div class="col-xl-7 col-6 d-inline-flex align-items-center vote-box">
            @relativeInclude('_single-votes', ['entity' => $reply])
            @if(($attachment = $reply->attachments->first()))
                <a class="btn btn-outline-primary fs-14 mx-3" target="_blank"
                   href="{{ Storage::url($attachment->url) }}">
                    <i class="si-paperclip-r"></i>
                    <span>دانلود فایل ضمیمه</span>
                </a>
            @endif
        </div>

        <div class="col-lg-4 col-5 me-auto">
            <div class="badge-info">
                <div class="avatar">
                    <img class="avatar" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
                    <i class="si-user bg-secondary-70" title="مدرس دوره"></i>
                </div>
                <div class="text">
                    <span class="title">{{ $reply->replier->display_name }}</span>
                    <span class="subtitle">{{ $reply->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
