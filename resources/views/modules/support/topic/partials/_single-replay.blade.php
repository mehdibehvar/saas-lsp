<section>
    <div class="content-box replay">
        <div class="header">
            <span class="title t-title md">{{ $topic->title }}</span>
            @if($userCanEditTopics)
                <div class="actions">
                    <a href="#" data-jsc="edit" class="btn-circle sm si-edit-3-r" data-tooltip="ویرایش تاپیک"></a>
                    <a href="#" class="btn-circle sm si-trash-2-r" data-jsc="modal#action-modal" data-tooltip="حذف تاپیک"
                       data-modal='{"action":"{{ safe_route('support.topic.delete', $topic->id) }}","backurl":"{{ safe_route('support.topic.list') }}","header":"حذف تاپیک","message":"آیا قصد دارید این تاپیک را حذف کنید؟","btn":"حذف"}'></a>
                </div>
            @endif
        </div>
        <div class="content t-tags">
            {!! $topic->content !!}
        </div>
        <div class="row justify-content-between align-items-end">
            <div class="col-xl-7 col-6 d-flex align-items-center">
                <div class="vote-box d-inline-flex align-items-center">
                    @include('Component::like', ['entity' => $topic, 'route' => safe_route('support.topic.like', $topic->id)])
                </div>
{{--                @if($mediaUrl = $topic->getFirstMediaUrl(\App\Core\Media\Enums\MediaCollectionEnum::SUPPORT->value))--}}
                @if(isset($topic->attachment['url']))
                    <a class="btn btn-outline-primary fs-14 mx-3" target="_blank"
                       href="{{ $topic->attachment['url'] ?? '' }}">
                        <i class="si-paperclip-r"></i>
                        <span>دانلود پیوست</span>
                    </a>
                @endif
            </div>
            <div class="col-lg-4 col-5 me-auto">
                <div class="badge-info">
                    <div class="avatar">
                        <img class="avatar" src="{{ $topic->creator?->avatar_image['url'] ?? '' }}">
                        <i class="si-quotes bg-danger"></i>
                    </div>
                    <div class="text">
                        <span class="title">{{ $topic->creator?->display_name }}</span>
                        <span class="subtitle">{{ $topic->updated_at ? nice_remaining_time($topic->updated_at) : '' }}</span>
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
        <form method="post" class="w-100" action="{{ safe_route('support.topic.update', $topic->id) }}"
              data-jsc="ajax-form" data-after-success="refresh" enctype="multipart/form-data">
            @csrf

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
                    <v-uploader
                        :simple-uploader="true"
                        entity-id="{{$topic->id}}"
                        entity-type="{{$topic->getMorphClass()}}"
                        uploader-text="پیوست"
                        collection-name="support"
                    >
                    </v-uploader>
                </div>
                <div class="col-12">
                    <button class="btn btn-sm btn-primary">ذخیره</button>
                </div>
            </div>
        </form>
    </div>
</section>
