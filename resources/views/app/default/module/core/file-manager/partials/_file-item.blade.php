<div class="list-row type-text hover-action">
    <div class="content">
        <input type="checkbox" name="" class="ms-3 ms-sm-4">
        @if($attachment->fileIs(['pdf', 'zip', 'rar']))
            <img class="lg" src="{{ config('attachment.defaults.'.$attachment->ext, config('attachment.defaults.default')) }}" alt="">
        @else
            <img class="lg" src="{{ Storage::url($attachment->url) }}" alt="">
        @endif
        <div class="list-col flex-grow-1">
            <a href="{{ Storage::url($attachment->url) }}" target="_blank" class="title text-primary-dark">{{ $attachment->title }}</a>
            <span class="subtitle">{{ ceil($attachment->size / 1000) }}KB</span>
            <div class="options ha-show">
                <a href="#" class="copy-text" data-value="{{ Storage::url($attachment->url) }}">
                    <i class="si-copy-r"></i>
                    کپی
                </a>
                <a href="{{ route('core.file.manager.edit', $attachment->id) }}">ویرایش</a>
                <a class="text-danger-dark" href="#">پاک کردن</a>
                <a href="{{ Storage::url($attachment->url) }}" target="_blank">نمایش</a>
            </div>
        </div>
        <div class="list-col md">
            @if($persona = $attachment->personas->first())
                <a href="{{ route('core.persona.edit', $persona->id) }}" class="subtitle text-primary-dark">
                    <span class="title">{{ $persona->name }}</span>
                </a>
            @else
                <span class="subtitle text-primary-dark">نامشخص</span>
            @endif
        </div>
        <div class="list-col sm align-items-center">
            {{--            <a href="#" class="subtitle text-primary-dark">--}}
            {{--                <a href="#" class="badge-message">1</a>--}}
            {{--            </a>--}}
        </div>
        <div class="list-col align-items-end">
            {{--            <span class="subtitle"><?= FAKER('date') ?></span>--}}
            <span class="subtitle"><?= verta($attachment->created_at)->format('Y-m-d') ?></span>
            @if($attachment->creator)
                <a href="#" class="subtitle text-primary-dark">توسط: {{ $attachment->creator->display_name }}</a>
            @endif
        </div>
    </div>
</div>
