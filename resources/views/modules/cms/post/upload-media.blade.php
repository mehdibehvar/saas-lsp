@if(sizeof($attachments) > 0)
    <div class="mt-4 overflow-x-scroll">
        <div class="list-row head">
            <div class="content align-items-center">
                <div class="list-col flex-grow-1">
                    <span class="title">مدیا</span>
                </div>
                <div class="list-col align-items-center sm">
                    <span class="title">حجم</span>
                </div>
                <div class="list-col align-items-end">
                    <span class="title">اطلاعات</span>
                </div>
            </div>
        </div>
        @foreach($attachments as $attachment)
            <div class="list-row type-text hover-action">
                <div class="content">
                    @if($attachment->fileIs(['pdf', 'zip', 'rar', 'mp4', 'mp3']))
                        <img class="lg"
                             src="{{ config('attachment.defaults.'.$attachment->ext, config('attachment.defaults.default')) }}"
                             alt="">
                    @else
                        <img class="lg" src="{{ Storage::url($attachment->url) }}" alt="">
                    @endif
                    <div class="list-col flex-grow-1">
                        <span
                            title="{{ $attachment->creator->display_name }} ({{ verta($attachment->created_at)->format('h:i:s Y-m-d') }})">{{ $attachment->title ?? $attachment->base_name }}</span>
                        <div class="options ha-show">
                            <a href="#" class="copy-text" data-value="{{ Storage::url($attachment->url) }}">
                                <i class="si-copy-r"></i>
                                کپی
                            </a>
                            <a href="{{ route('core.file.manager.edit', $attachment->id) }}">ویرایش</a>
                            <a class="text-danger-dark" data-jsc="modal#action-modal"
                               data-modal='{"action":"{{ route('core.file.manager.delete', $attachment->id) }}","backurl":"{{ route('cms.post.edit', $post->id) }}","header":"حذف فایل","message":"آیا قصد دارید این فایل را حذف کنید؟","btn":"حذف"}'
                               href="#">پاک کردن</a>
                            <a href="{{ Storage::url($attachment->url) }}" target="_blank">نمایش</a>
                        </div>
                    </div>
                    <div class="list-col sm align-items-center">
            <span class="subtitle">
                @if($attachment->size <= 1000000)
                    {{ ceil($attachment->size / 1000) }}KB
                @else
                    {{ ceil($attachment->size / 1000000) }}MB
                @endif
                @if($attachment->duration)
                    , {{ $attachment->duration }}s
                @endif
            </span>
                    </div>
                    <div class="list-col align-items-end">
                        <form action="{{ route('cms.post.update.media.status', $attachment->id) }}" method="post"
                              data-jsc="ajax-form-onChange">
                            @csrf
                            <label class="title cursor-pointer">
                                @if(in_array($attachment->type, [\App\Core\Attachment\Enums\AttachmentType::VIDEO, \App\Core\Attachment\Enums\AttachmentType::AUDIO]))
                                    نمایش در مقاله
                                    <input type="hidden" class="switch me-2" name="is_displayed" value="false">
                                    <input type="checkbox" class="switch me-2" name="is_displayed" value="true"
                                           @if(json_decode($attachment->payload,true)['is_displayed'] ?? false) checked="checked" @endif>
                                @elseif(in_array($attachment->type, [\App\Core\Attachment\Enums\AttachmentType::IMAGE]))
                                    نمایش در گالری
                                    <input type="hidden" class="switch me-2" name="is_gallery_item" value="false">
                                    <input type="checkbox" class="switch me-2" name="is_gallery_item" value="true"
                                           @if(json_decode($attachment->payload,true)['is_gallery_item'] ?? false) checked="checked" @endif>
                                @else
                                    ----
                                @endif
                            </label>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
