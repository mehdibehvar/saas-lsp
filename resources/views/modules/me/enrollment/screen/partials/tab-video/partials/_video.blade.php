
@foreach($item->attachments as $attachment)
    @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
        <video class="video-js app-product-video w-100 d-flex" controls preload="auto">
            <source
                src="{{ $attachment->url }}"
                type="video/mp4"/>
            <p class="vjs-no-js">
                جاوا‌اسکریپت غیرفعال می‌باشد
            </p>
        </video>
    @endif
@endforeach
