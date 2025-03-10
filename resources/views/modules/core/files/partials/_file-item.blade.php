<div class="list-row type-text hover-action">
    <div class="content">
        <input type="checkbox" name="" class="ms-3 ms-sm-4">
        @if(in_array($media->extension, ['pdf', 'zip', 'rar', 'mp4', 'mp3']))
            <img class="lg"
                 src="{{ Vite::asset(config('attachment.defaults.'.$media->extension, config('attachment.defaults.default'))) }}"
                 alt="">
        @else
            <img class="lg" src="{{ $media->small_thumbnail }}" alt="">
        @endif
        <div class="list-col flex-grow-1">
            {{ $media->title }}
            <span class="subtitle">{{ $media->name_with_extension }}</span>
            <div class="options ha-show">
                <a href="#" class="copy-text" data-jsc="copy" data-value="{{ $media->getFullUrl() }}">
                    <i class="si-copy-r"></i>
                    کپی
                </a>
                <a href="{{ safe_route('core.files.edit', $media->uuid) }}">ویرایش</a>
                <a class="text-danger-dark" data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ safe_route('core.files.delete', $media->uuid) }}","backurl":"{{ safe_route('core.files.list') }}","header":"حذف فایل","message":"آیا قصد دارید این فایل را حذف کنید؟","btn":"حذف"}'
                   href="#">پاک کردن</a>
                <a href="{{ $media->getFullUrl() }}" target="_blank">نمایش</a>
            </div>
        </div>
        @php($entity = $media->model)

        <div class="list-col md">
            @if($entity)
                <span>{{ $entity->getMorphClass() }}:{{ $entity->id }}</span>
                <span class="subtitle text-primary-dark">{{ $entity->name_fa ?? ($entity->name ?? ($entity->title ?? 'نامشخص')) }}</span>
            @else
                نامشخص
            @endif
        </div>
        <div class="list-col sm align-items-center">
            <span class="subtitle" dir="ltr">
                {{ $media->humanReadableSize }}
            </span>
            @if(isset($media->custom_properties['duration']) && $media->custom_properties['duration'] > 0)
                <span class="subtitle">{{ round($media->custom_properties['duration'], 2) }} ثانیه </span>
            @endif
        </div>
        <div class="list-col align-items-end">
            <span class="subtitle">{{ nice_date($media->created_at) }}</span>
            @if($media->user)
                <a href="#" class="subtitle text-primary-dark">{{ $media->user->display_name }}</a>
            @endif
        </div>
    </div>
</div>
