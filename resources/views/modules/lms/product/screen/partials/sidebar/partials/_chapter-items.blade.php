<div class="list inline hoverable-list padding-bottom p-sm sm mb-3">
    @foreach($startItemTransformer['chapterItems'] as $chapterItem)
        <a class="padding-x {{ $chapterItem->id == $startItemTransformer['item']->id ? 'active fw-700' : '' }}" href="{{ safe_route('course.item',[$startItemTransformer['product']->slug,$startItemTransformer['chapter']->id,$chapterItem->id]) }}">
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
            <i class="icon sm {{ $itemIcon }} {{ request()->url() == safe_route('course.item',[$startItemTransformer['product']->slug,$startItemTransformer['chapter']->id,$chapterItem->id]) ? 'text-primary-70' : (!is_null($chapterItem->log) && (!is_null($chapterItem->log->completed_at)) ? 'text-success-70' : 'text-secondary-30') }}"></i>
            <span class="truncate text-secondary">{{ $chapterItem->title }}</span>
            @foreach($chapterItem->getMedia('*') as $media)
                @if($media->collection_name == \App\Core\Media\Enums\MediaCollectionEnum::VIDEO->value)
                    <span class="info d-none d-lg-flex">
                            <span>{{ isset($media->custom_properties['duration']) ? convert_seconds_to_persian_time($media->custom_properties['duration']) : 'نامشخص' }}</span>
                        </span>
                @endif
            @endforeach
        </a>
    @endforeach
</div>
