<div class="replay">
    <div class="header">
        <span class="title t-title md">{{ $topic->title }}</span>
        <div class="actions">
            <a href="#" class="btn-circle sm si-edit-3-r"></a>
            <a href="#" class="btn-circle sm si-cross-r" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ route('support.topic.delete', $topic->id) }}","backurl":"{{ route('support.topic.list') }}","header":"حذف تاپیک","message":"آیا قصد دارید این تاپیک را حذف کنید؟","btn":"حذف"}'></a>
        </div>
    </div>
    <div class="content">
        {!! $topic->content !!}
    </div>
    <div class="row justify-content-between align-items-end">
        <div class="col-xl-7 col-6 d-flex align-items-center">
            <div class="vote-box d-inline-flex align-items-center">
                @include('AppComponent::like', ['entity' => $topic, 'route' => route('support.topic.like', $topic->id)])
            </div>
            @if(($attachment = $topic->attachments->first()))
                <a class="btn btn-outline-primary fs-14 mx-3" target="_blank"
                   href="{{ Storage::url($attachment->url) }}">
                    <i class="si-paperclip-r"></i>
                    <span>دانلود {{ $attachment->title }}</span>
                </a>
            @endif
        </div>
        <div class="col-lg-4 col-5 me-auto">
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
