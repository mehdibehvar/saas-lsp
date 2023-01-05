{{--special classes: sl-replay verified--}}
<div class="replay timeline {{ $reply->is_verified ? 'verified' : '' }}">
    <div class="header">
        <div class="actions">
            <a href="#" class="btn-circle sm si-check-r" title="راهکار" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ route('support.topic.reply.verify', ['topic' => $topic->id, 'reply' => $reply->id]) }}","header":"تایید پاسخ","message":"آیا این پاسخ مفید بود؟","btn":"تایید"}'></a>
            <a href="#" class="btn-circle sm si-edit-3-r"></a>
            <a href="#" class="btn-circle sm si-cross-r" title="حذف" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ route('support.topic.reply.delete', ['topic' => $topic->id, 'reply' => $reply->id]) }}","header":"حذف پاسخ","message":"آیا قصد دارید این پاسخ را حذف کنید؟","btn":"حذف"}'></a>
        </div>
    </div>
    <div class="content">{!! $reply->content !!}</div>
    <div class="row justify-content-between align-items-end">
        <div class="col-xl-7 col-6 d-inline-flex align-items-center">
            <div class="vote-box  d-inline-flex align-items-center">
                @relativeInclude('_single-votes', ['entity' => $reply])
            </div>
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
