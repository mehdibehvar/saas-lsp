<div class="list inline hoverable-list borderable">
    @foreach($chapter->items as $item)
        <a class="padding-x" href="#">
            <i class="icon bigger responsive si-play-circle {{ rand(0,1) == 0 ? 'text-success-70' : 'text-secondary-15' }}"></i>
            <span class="truncate">{{ $item->title }}</span>
            @foreach($item->attachments as $attachment)
                @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
                    <span class="info d-none d-lg-flex">
                            <span>{{ $attachment->duration }}<i class="si-time-r position-relative top-neg-2"></i></span>
                        </span>
                    @endif
            @endforeach
        </a>
    @endforeach
</div>
