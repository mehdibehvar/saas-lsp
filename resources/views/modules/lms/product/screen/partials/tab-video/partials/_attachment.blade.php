<h4 class="t-title md padding-x mt-5 mb-2">پیوست‌ها</h4>
@foreach($startItemTransformer['item']->attachments as $attachment)
    @if($attachment->type != \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
        <a href="{{ storage_url($attachment->url) }}" class="list-row" target="_blank">
            <div class="content">
                <i class="icon sm si-file-text-r"></i>
                <span class="title">{{ $attachment->title }}</span>
                <small class="subtitle me-auto">{{ convert_byte($attachment->size)['size'].' '.convert_byte($attachment->size)['unit'] }}</small>
            </div>
        </a>
    @endif
@endforeach
