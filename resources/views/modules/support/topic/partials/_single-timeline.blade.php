{{-- special classes: sl-replay verified --}}
<div>
    <div class="content-box replay timeline {{ $reply->is_verified ? 'verified' : '' }}">
        @if ($reply->replier_id == $user->id || $userCanEditTopics)
            <div class="header">
                <div class="actions">
                    <a href="#" data-jsc="edit" class="btn-circle sm si-edit-3-r"></a>
                    @if ($userCanEditTopics)
                        <a href="#" class="btn-circle sm si-cross-r" title="حذف" data-jsc="modal#action-modal"
                            data-modal='{"action":"{{ safe_route('support.topic.reply.delete', ['topic' => $topic->id, 'reply' => $reply->id]) }}","header":"حذف پاسخ","message":"آیا قصد دارید این پاسخ را حذف کنید؟","btn":"حذف"}'></a>
                    @endif
                </div>
            </div>
        @endif
        <div class="content t-tags">
            {!! $reply->content !!}
{{--            @if($reply->attachment_url)--}}
            @if(isset($reply->attachment['url']))
                <div class="mt-3">
                    <a class="btn btn-outline-primary fs-14" target="_blank"
                       href="{{ $reply->attachment['url'] ?? '' }}">
                        <i class="si-paperclip-r"></i>
                        <span>دانلود پیوست</span>
                    </a>
                </div>
            @endif
        </div>
        <div class="row justify-content-between align-items-center">
            @if (!$topic->status->isResolved())
                <div class="col-12">
                    <div class="col-xl-6 col-lg-9 col-md-6 col-sm-8 col-12">
                        <div class="alert bg-success flex-wrap flex-sm-nowrap">
                            <i class="icon si-question d-none d-sm-inline"></i>
                            <span class="fs-14">این پاسخ مشکلت رو حل کرد ؟</span>
                            <button class="sm action-start w-100 w-sm-fit" data-jsc="modal#action-modal"
                                data-modal='{"action":"{{ safe_route('support.topic.reply.verify', ['topic' => $topic->id, 'reply' => $reply->id]) }}","header":"تایید پاسخ","message":"این پاسخ مشکلت رو حل کرد ؟","btn":"تایید"}'>
                                بله
                            </button>
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-xl-8 col-6 d-inline-flex align-items-center vote-box">
                @include('Component::like', [
                    'entity' => $reply,
                    'route' => safe_route('support.topic.reply.like', [
                        'topic' => $topic->id,
                        'reply' => $reply->id,
                    ]),
                ])
            </div>
            <div class="col-xl-4 col-6 me-auto">
                <div class="badge-info">
                    <div class="avatar">
                        <img class="avatar" src="{{ $reply->replier?->avatar_image['url'] ?? '' }}">
                        <i class="si-user bg-secondary-70" title="مدرس دوره"></i>
                    </div>
                    <div class="text">
                        <span class="title">{{ $reply->replier?->display_name }}</span>
                        <span
                            class="subtitle">{{ $reply->updated_at ? nice_remaining_time($reply->updated_at) : '' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="edit-box replay timeline d-none">
        <div class="header">
            <div class="actions">
                <a href="#" data-jsc="close-edit" class="btn-circle sm si-cross-r"></a>
            </div>
        </div>
        <form method="post" class="w-100"
            action="{{ safe_route('support.topic.reply.update', ['topic' => $topic->id, 'reply' => $reply->id]) }}"
            data-jsc="ajax-form" data-after-success="refresh" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-12">
                    <textarea name="content" id="content" rows="4">{!! $reply->content !!}</textarea>
                </div>
                <div class="col-lg-6 col-sm-6 col-12">
                    <v-uploader :simple-uploader="true" entity-id="{{ $reply->id }}"
                        entity-type="{{ $reply->getMorphClass() }}" uploader-text="پیوست" collection-name="support">
                    </v-uploader>
                </div>
                <div class="col-lg-2 col-sm-3 col-12 me-auto">
                    <button class="btn btn-sm w-100 btn-primary">ذخیره</button>
                </div>
            </div>
        </form>
    </div>
</div>
