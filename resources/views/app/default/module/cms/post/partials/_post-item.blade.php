<div class="list-row type-text post approved hover-action">
    <div class="content">
        <input type="checkbox" name="" class="ms-4">
        <div class="list-col flex-grow-1">
            <a href="#" class="title sm fw-600 text-primary-dark">{{ $post->title }}</a>
            <div class="options ha-show">
                <a href="{{ route('cms.post.edit', $post->id) }}">ویرایش</a>
                @if(request()->get('status') == 'trash')
                    <a class="text-danger hoverable" data-jsc="ajax-request"
                       data-ajax='{"route": "{{ route('cms.post.delete', $post->id) }}","_token":"{{ csrf_token() }}","status":"trash","id":"{{$post->id}}"}'
                       data-after-success="refresh">حذف برای همیشه</a>
                @else
                    <a class="text-danger-dark hoverable" data-jsc="ajax-request"
                       data-ajax='{"route": "{{ route('cms.post.partial.update', $post->id) }}","_token":"{{ csrf_token() }}","status":"trash","id":"{{$post->id}}"}'
                       data-after-success="refresh">افزودن به زباله‌دان</a>
                @endif
                <a href="#">پیش‌نمایش</a>
            </div>
        </div>
        <div class="list-col sm">
            <a href="#" class="subtitle text-primary-dark">
                {{ $post->user?->display_name }}
            </a>
            <span class="subtitle t-subtitle sm">{{ $post->createdAtInPersian }}</span>
        </div>
        <div class="list-col sm">
            <a href="#" class="subtitle text-primary-dark">
                {{ $post->mainCategory->name_fa ?? '-' }}
            </a>
        </div>
        <div class="list-col sm">
            <span class="subtitle">{{ $post->postStatusInPersian }}</span>
        </div>
        <div class="list-col xs align-items-center">
            @if($post->totalComments != '۰')
                <a href="{{ route('core.comment.list', ['et' => 'post', 'ei' => $post->id]) }}"
                   class="badge-message" target="_blank">{{ $post->totalComments }}</a>
            @else
                -
            @endif
        </div>
        <div class="list-col xs ms-0 align-items-end">
            <div class="row-icon btn-circle sm dropdown left ha-show" title="سئو">
                <i class="si-info"></i>
                <div class="menu lg">
                    <div class="subtitle truncate pb-0">
                        <i class="si-chart-line"></i>
                        جزئیات سئو:
                    </div>
                    <div class="separator"></div>
                    <span>
                                    <span>کلمه کلیدی:</span>
                                    <span class="subtitle lh-1">تنظیم نشده</span>
                                </span>
                    <span>
                                    <span>طرحواره:</span>
                                    <span class="subtitle lh-1">{{ $post->postTypeInPersian }}</span>
                                </span>
                    <span>
                                    <span>پیوندها:</span>
                                    <span class="subtitle lh-1 ps-2">
                                        <i class="sm si-link-2-r"></i>
                                        ۱۲
                                    </span>
                                    <span class="subtitle lh-1 ps-2">
                                        <i class="sm si-arrow-top-right-r"></i>
                                        ۱۲
                                    </span>
                                    <span class="subtitle lh-1">
                                        <i class="sm si-arrow-bottom-left-r"></i>
                                        ۱۲
                                    </span>
                                </span>
                </div>
            </div>
        </div>
    </div>
</div>
