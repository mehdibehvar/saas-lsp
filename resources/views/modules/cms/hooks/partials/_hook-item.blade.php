<div class="list-row type-text post approved hover-action">
    <div class="content">
        <input type="checkbox" name="" class="ms-4">
        <div class="list-col flex-grow-1">
            <a href="{{ $hook->slug }}" class="title sm fw-600 text-primary-dark">{{ $hook->title_fa }}</a>
            <span class="subtitle">{{ $hook->title_en }}</span>
            <div class="options ha-show">
                <a href="{{ route('cms.post.edit', $hook->id) }}">ویرایش</a>
                <a class="text-danger hoverable" data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ route('cms.hook.delete', $hook->id) }}","header":"حذف قلاب","message":"آیا قصد دارید این قلاب را حذف کنید؟","btn":"بستن"}'>
                    حذف
                </a>
            </div>
        </div>
        <div class="list-col sm">
            <a href="#" class="subtitle text-primary-dark">
                {{ $hook->mainCategory->name_fa ?? '-' }}
            </a>
        </div>
        <div class="list-col sm">
            <span class="subtitle">
            {{ $hook->status->toPersian() }}
            </span>
        </div>
        <div class="list-col sm">
            <span class="subtitle">
            {{ $hook->created_at_fa }}
            </span>
        </div>
        <div class="list-col sm">
            <span class="subtitle">
            {{ $hook->updated_at_fa }}
            </span>
        </div>
    </div>
</div>
