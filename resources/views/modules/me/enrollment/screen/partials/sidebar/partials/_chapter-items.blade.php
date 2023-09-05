<div class="list inline hoverable-list padding-bottom p-sm sm mb-3 sidebar-chapter-items">
    @foreach($chapterItems as $chapterItem)
        <a class="padding-x {{ $chapterItem->id == $item->id ? 'active fw-700' : '' }}" href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) }}">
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
            <i class="icon sm {{ $itemIcon }} {{ request()->url() == route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) ? 'text-primary-70' : (!is_null($chapterItem->log) && (!is_null($chapterItem->log->completed_at)) ? 'text-success-70' : 'text-secondary-30') }}"></i>
            <span class="truncate text-secondary">{{ $chapterItem->title }}</span>
            @foreach($chapterItem->attachments as $attachment)
                @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
                    <span class="info d-none d-lg-flex">
                            <span>{{ convert_seconds_to_persian_time($attachment->duration) }}</span>
                        </span>
                @endif
            @endforeach
        </a>
        <a class="padding-x {{ $chapterItem->id == $item->id ? 'active fw-700' : '' }}" href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) }}">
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
            <i class="icon sm {{ $itemIcon }} {{ request()->url() == route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) ? 'text-primary-70' : (!is_null($chapterItem->log) && (!is_null($chapterItem->log->completed_at)) ? 'text-success-70' : 'text-secondary-30') }}"></i>
            <span class="truncate text-secondary">{{ $chapterItem->title }}</span>
            @foreach($chapterItem->attachments as $attachment)
                @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
                    <span class="info d-none d-lg-flex">
                            <span>{{ convert_seconds_to_persian_time($attachment->duration) }}</span>
                        </span>
                @endif
            @endforeach
        </a>

        <a class="padding-x {{ $chapterItem->id == $item->id ? 'active fw-700' : '' }}" href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) }}">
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
            <i class="icon sm {{ $itemIcon }} {{ request()->url() == route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) ? 'text-primary-70' : (!is_null($chapterItem->log) && (!is_null($chapterItem->log->completed_at)) ? 'text-success-70' : 'text-secondary-30') }}"></i>
            <span class="truncate text-secondary">{{ $chapterItem->title }}</span>
            @foreach($chapterItem->attachments as $attachment)
                @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
                    <span class="info d-none d-lg-flex">
                            <span>{{ convert_seconds_to_persian_time($attachment->duration) }}</span>
                        </span>
                @endif
            @endforeach
        </a>
        <a class="padding-x {{ $chapterItem->id == $item->id ? 'active fw-700' : '' }}" href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) }}">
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
            <i class="icon sm {{ $itemIcon }} {{ request()->url() == route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) ? 'text-primary-70' : (!is_null($chapterItem->log) && (!is_null($chapterItem->log->completed_at)) ? 'text-success-70' : 'text-secondary-30') }}"></i>
            <span class="truncate text-secondary">{{ $chapterItem->title }}</span>
            @foreach($chapterItem->attachments as $attachment)
                @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
                    <span class="info d-none d-lg-flex">
                            <span>{{ convert_seconds_to_persian_time($attachment->duration) }}</span>
                        </span>
                @endif
            @endforeach
        </a>
        <a class="padding-x {{ $chapterItem->id == $item->id ? 'active fw-700' : '' }}" href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) }}">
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
            <i class="icon sm {{ $itemIcon }} {{ request()->url() == route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) ? 'text-primary-70' : (!is_null($chapterItem->log) && (!is_null($chapterItem->log->completed_at)) ? 'text-success-70' : 'text-secondary-30') }}"></i>
            <span class="truncate text-secondary">{{ $chapterItem->title }}</span>
            @foreach($chapterItem->attachments as $attachment)
                @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
                    <span class="info d-none d-lg-flex">
                            <span>{{ convert_seconds_to_persian_time($attachment->duration) }}</span>
                        </span>
                @endif
            @endforeach
        </a>
        <a class="padding-x {{ $chapterItem->id == $item->id ? 'active fw-700' : '' }}" href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) }}">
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
            <i class="icon sm {{ $itemIcon }} {{ request()->url() == route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) ? 'text-primary-70' : (!is_null($chapterItem->log) && (!is_null($chapterItem->log->completed_at)) ? 'text-success-70' : 'text-secondary-30') }}"></i>
            <span class="truncate text-secondary">{{ $chapterItem->title }}</span>
            @foreach($chapterItem->attachments as $attachment)
                @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
                    <span class="info d-none d-lg-flex">
                            <span>{{ convert_seconds_to_persian_time($attachment->duration) }}</span>
                        </span>
                @endif
            @endforeach
        </a>
        <a class="padding-x {{ $chapterItem->id == $item->id ? 'active fw-700' : '' }}" href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) }}">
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
            <i class="icon sm {{ $itemIcon }} {{ request()->url() == route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) ? 'text-primary-70' : (!is_null($chapterItem->log) && (!is_null($chapterItem->log->completed_at)) ? 'text-success-70' : 'text-secondary-30') }}"></i>
            <span class="truncate text-secondary">{{ $chapterItem->title }}</span>
            @foreach($chapterItem->attachments as $attachment)
                @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
                    <span class="info d-none d-lg-flex">
                            <span>{{ convert_seconds_to_persian_time($attachment->duration) }}</span>
                        </span>
                @endif
            @endforeach
        </a>
        <a class="padding-x {{ $chapterItem->id == $item->id ? 'active fw-700' : '' }}" href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) }}">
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
            <i class="icon sm {{ $itemIcon }} {{ request()->url() == route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) ? 'text-primary-70' : (!is_null($chapterItem->log) && (!is_null($chapterItem->log->completed_at)) ? 'text-success-70' : 'text-secondary-30') }}"></i>
            <span class="truncate text-secondary">{{ $chapterItem->title }}</span>
            @foreach($chapterItem->attachments as $attachment)
                @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
                    <span class="info d-none d-lg-flex">
                            <span>{{ convert_seconds_to_persian_time($attachment->duration) }}</span>
                        </span>
                @endif
            @endforeach
        </a>
        <a class="padding-x {{ $chapterItem->id == $item->id ? 'active fw-700' : '' }}" href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) }}">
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
            <i class="icon sm {{ $itemIcon }} {{ request()->url() == route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) ? 'text-primary-70' : (!is_null($chapterItem->log) && (!is_null($chapterItem->log->completed_at)) ? 'text-success-70' : 'text-secondary-30') }}"></i>
            <span class="truncate text-secondary">{{ $chapterItem->title }}</span>
            @foreach($chapterItem->attachments as $attachment)
                @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
                    <span class="info d-none d-lg-flex">
                            <span>{{ convert_seconds_to_persian_time($attachment->duration) }}</span>
                        </span>
                @endif
            @endforeach
        </a>
        <a class="padding-x {{ $chapterItem->id == $item->id ? 'active fw-700' : '' }}" href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) }}">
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
            <i class="icon sm {{ $itemIcon }} {{ request()->url() == route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) ? 'text-primary-70' : (!is_null($chapterItem->log) && (!is_null($chapterItem->log->completed_at)) ? 'text-success-70' : 'text-secondary-30') }}"></i>
            <span class="truncate text-secondary">{{ $chapterItem->title }}</span>
            @foreach($chapterItem->attachments as $attachment)
                @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
                    <span class="info d-none d-lg-flex">
                            <span>{{ convert_seconds_to_persian_time($attachment->duration) }}</span>
                        </span>
                @endif
            @endforeach
        </a>
        <a class="padding-x {{ $chapterItem->id == $item->id ? 'active fw-700' : '' }}" href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) }}">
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
            <i class="icon sm {{ $itemIcon }} {{ request()->url() == route('me.enrollment.screen',[$product->id,$chapter->id,$chapterItem->id]) ? 'text-primary-70' : (!is_null($chapterItem->log) && (!is_null($chapterItem->log->completed_at)) ? 'text-success-70' : 'text-secondary-30') }}"></i>
            <span class="truncate text-secondary">{{ $chapterItem->title }}</span>
            @foreach($chapterItem->attachments as $attachment)
                @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
                    <span class="info d-none d-lg-flex">
                            <span>{{ convert_seconds_to_persian_time($attachment->duration) }}</span>
                        </span>
                @endif
            @endforeach
        </a>

    @endforeach
</div>
