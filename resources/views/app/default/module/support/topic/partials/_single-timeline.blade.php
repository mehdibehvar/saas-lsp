{{--special classes: sl-replay verified--}}
<div class="replay timeline {{ $reply->is_verified ? 'verified' : '' }}">
    <div class="header">
        <div class="actions">
            <a href="#" class="btn-circle sm si-edit-3-r"></a>
            <a href="#" class="btn-circle sm si-cross-r" title="حذف" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ route('support.topic.reply.delete', ['topic' => $topic->id, 'reply' => $reply->id]) }}","header":"حذف پاسخ","message":"آیا قصد دارید این پاسخ را حذف کنید؟","btn":"حذف"}'></a>
        </div>
    </div>
    <div class="content">
        {!! $reply->content !!}
        @if(($attachment = $reply->attachments->first()))
            <div class="mt-3">
                <a class="btn btn-outline-primary fs-14" target="_blank"
                   href="{{ Storage::url($attachment->url) }}">
                    <i class="si-paperclip-r"></i>
                    <span>دانلود {{ $attachment->title }}</span>
                </a>
            </div>
        @endif
    </div>
    <div class="row justify-content-between align-items-center">
        @if(! $topic->isResolved())
            <div class="col-12">
                <div class="col-xl-6 col-lg-9 col-md-6 col-sm-8 col-12">
                    <div class="alert bg-success flex-wrap flex-sm-nowrap">
                        <i class="icon si-question d-none d-sm-inline"></i>
                        <span class="fs-14">این پاسخ مشکلت رو حل کرد ؟</span>
                        <button class="sm action-start w-100 w-sm-fit" data-jsc="modal#action-modal"
                                data-modal='{"action":"{{ route('support.topic.reply.verify', ['topic' => $topic->id, 'reply' => $reply->id]) }}","header":"تایید پاسخ","message":"این پاسخ مشکلت رو حل کرد ؟","btn":"تایید"}'>
                            بله
                        </button>
                    </div>
                </div>
            </div>
        @endif
        <div class="col-xl-8 col-6 d-inline-flex align-items-center vote-box">
            @include('AppComponent::like', ['entity' => $reply, 'route' => route('support.topic.reply.like', ['topic' => $topic->id, 'reply' => $reply->id])])
        </div>
        <div class="col-xl-4 col-6 me-auto">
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
