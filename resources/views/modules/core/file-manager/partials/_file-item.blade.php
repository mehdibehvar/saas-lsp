<div class="list-row type-text hover-action">
    <div class="content">
        <input type="checkbox" name="" class="ms-3 ms-sm-4">
        @if($attachment->fileIs(['pdf', 'zip', 'rar', 'mp4', 'mp3']))
            <img class="lg"
                 src="{{ config('attachment.defaults.'.$attachment->ext, config('attachment.defaults.default')) }}"
                 alt="">
        @else
            <img class="lg" src="{{ Storage::url($attachment->url) }}" alt="">
        @endif
        <div class="list-col flex-grow-1">
            {{ $attachment->title }}
            <span class="subtitle">{{ $attachment->base_name }}</span>
            <div class="options ha-show">
                <a href="#" class="copy-text" data-value="{{ Storage::url($attachment->url) }}">
                    <i class="si-copy-r"></i>
                    کپی
                </a>
                <a href="{{ route('core.file.manager.edit', $attachment->id) }}">ویرایش</a>
                <a class="text-danger-dark" data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ route('core.file.manager.delete', $attachment->id) }}","backurl":"{{ route('core.file.manager.list') }}","header":"حذف فایل","message":"آیا قصد دارید این فایل را حذف کنید؟","btn":"حذف"}'
                   href="#">پاک کردن</a>
                <a href="{{ Storage::url($attachment->url) }}" target="_blank">نمایش</a>
            </div>
        </div>
        @php($entity = $attachment->entities->first()?->entity)

        <div class="list-col md">
            @if($entity)
                <span>{{ $entity->getMorphClass() }}:{{ $entity->id }}</span>
                <span class="subtitle text-primary-dark">{{ $entity->name_fa ?? ($entity->name ?? ($entity->title ?? 'نامشخص')) }}</span>
            @else
                نامشخص
            @endif
        </div>
        <div class="list-col sm align-items-center">
            <span class="subtitle">
                {{ ceil($attachment->size / 1000) }}KB
                @if($attachment->duration)
                    , {{ $attachment->duration }}s
                @endif
            </span>
        </div>
        <div class="list-col align-items-end">
            <span class="subtitle"><?= verta($attachment->created_at)->format('h:i:s Y-m-d') ?></span>
            @if($attachment->creator)
                <a href="#" class="subtitle text-primary-dark">{{ $attachment->creator->display_name }}</a>
            @endif
        </div>
    </div>
</div>
