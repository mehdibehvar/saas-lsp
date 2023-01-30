<section>
    <div class="content-box replay">
        <div class="header">
            <span class="title t-title md">{{ $topic->title }}</span>
            <div class="actions">
                <a href="#" data-jsc="edit" class="btn-circle sm si-edit-3-r"></a>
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
    <div class="edit-box px-4 pt-2 pb-4 d-none">
        <div class="d-flex mb-3">
            <div class="me-auto">
                <a href="#" data-jsc="close-edit" class="btn-circle sm si-cross-r"></a>
            </div>
        </div>
        <form method="post" class="w-100" action="{{ route('support.topic.update', $topic->id) }}"
              data-jsc="ajax-form" data-after-success="refresh" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

            <div class="row">
                <div class="col-12">
                    <div class="input">
                        <input type="text" name="title" value="{{ $topic->title }}">
                        <label>عنوان</label>
                    </div>
                </div>
                <div class="col-12">
                    <textarea name="content" id="content" rows="4">{!! $topic->content !!}</textarea>
                </div>
                <div class="col-lg-6 col-12">
                    <label class="btn w-100 full position-relative">
                        <i class="si-paperclip-r"></i> پیوست
                        <input type="file" name="attachment" class="d-none">
                    </label>
                </div>
                <div class="col-12">
                    <button class="btn btn-sm btn-primary">ذخیره</button>
                </div>
                <div class="col-12">
                    <div class="ajax-response"></div>
                </div>
            </div>
        </form>
    </div>
</section>
