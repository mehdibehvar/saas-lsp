<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="sticky-note deadline @if($post->deadline < now()) bg-danger-70 @endif">
                <span class="title">{{ \App\Utilities\DateTime::toPersianDate($post->deadline,'d') }}</span>
                <small class="subtitle">{{ \App\Utilities\DateTime::toPersianDate($post->deadline,'F') }}</small>
            </div>
            <div class="list-col flex-grow-1 full">
                <span class="title">
                    مقاله:
                    <a href="#" class="text-primary-dark">{{ $post->title }}</a>
                </span>
                <small class="subtitle">
                    <img class="avatar sm" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                         alt="{{ $post->user->display_name }}">
                    {{ $post->user->display_name }}
                </small>
            </div>
            <div class="separator si-folder-r"></div>
            <div class="list-col lg">
                <span class="title">دسته:
                    <a href="#" class="text-primary-dark">{{ $post->mainCategory->name_fa ?? '-' }}</a>
                </span>
                <small class="subtitle">
                    {{ $post->postContentWordCount }} کلمه نوشته‌شده
                </small>
            </div>
        </div>
        <a target="_blank" href="{{ route('cms.post.edit', $post->id) }}"
           class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
