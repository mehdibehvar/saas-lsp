<div class="list inline hoverable-list borderable padding-bottom">
    @foreach($chapterItems as $chapterItem)
        <a class="padding-x {{ $chapterItem->id == $item->id ? 'active' : '' }}" href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) }}">
            <?php
                $itemIcon = '';
                $itemType = $chapterItem->type->value;
                if($itemType == 2){
                    $itemIcon = 'si-play-circle';
                }
                if($itemType == 3){
                    $itemIcon = 'si-mic';
                }
                if($itemType == 4){
                    $itemIcon = 'si-note-text';
                }
                if($itemType == 5){
                    $itemIcon = 'si-question';
                }
                if($itemType == 7){
                    $itemIcon = 'si-elements-2';
                }
                ?>
            <i class="icon md responsive {{ $itemIcon }} {{ request()->url() == route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) ? 'text-primary-70' : (!is_null($chapterItem->log) && (!is_null($chapterItem->log->completed_at)) ? 'text-success-70' : 'text-secondary-15') }}"></i>
            <span class="truncate">{{ $chapterItem->title }}</span>
            @foreach($chapterItem->attachments as $attachment)
                @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
                    <span class="info d-none d-lg-flex">
                            <span>{{ convert_seconds_to_persian_time($attachment->duration) }}<i class="si-time-r position-relative top-neg-2"></i></span>
                        </span>
                    @endif
            @endforeach
        </a>
    @endforeach
</div>
