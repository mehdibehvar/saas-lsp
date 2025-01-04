<div class="nestable sortable-item"
data-id="{{ $post->pivot->id }}"
data-order="{{ $post->pivot->order }}"
data-route="{{ safe_route('cms.api.admin.v3.posts-series.update', ['id' => $post->pivot->id]) }}">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col full text-secondary-50">
                    <i class="icon si-arrows-move-2-r fs-28"></i>
                </div>
                <div class="list-col flex-grow-1">
                    <div class="fw-700">
                        <span>
                            <span class="title md">
                                <span class="item-order text-primary p-1 fs-20 fw-700">{{ $post->pivot->order }}</span>
                                {{ $post->title }}
                            </span>
                            <small class="subtitle">{{ $post->slug }}</small>
                        </span>
                    </div>
                </div>
                <i class="separator"></i>
                <div
                    class="list-col sm fs-12 fw-700 text-secondary">
                    <span class="text-secondary-20">{{ $post->type->toPersian() }}</span>
                </div>
                <i class="separator"></i>
                <div class="list-col xs align-items-center">
                    <span class="subtitle">
                        <i class="icon sm si-comment-text-r fs-20" data-tooltip="تعداد کامنت"></i>
                        {{ $post->totalComments }}
                    </span>
                    <span class="subtitle">
                        <i class="icon sm si-eye-r fs-20" data-tooltip="تعداد بازدید"></i>
                        {{ $post->views }}
                    </span>
                </div>
                <i class="separator"></i>
                <div
                class="list-col sm fs-12 fw-700 text-secondary">
                <span class="text-secondary-20">{{ $post->status->toPersian() }}</span>
            </div>
            </div>
            <div class="d-flex align-items-center">
                <a href="{{ safe_route('cms.post.edit', $post->id) }}" class="row-icon btn-circle sm si-edit-3-r"
                      data-tooltip="ویرایش"></a>
                <a href="" class="row-icon ha-show btn-circle sm si-minus-circle-r" data-tooltip="حذف از سری"
                   data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ safe_route('cms.api.admin.v3.posts-series.delete', ['id' => $post->pivot->id]) }}","header":"حذف مقاله از سری", "message":"آیا مطمئن هستید می‌خواهید مقاله {{ $post->title }} را از سری حذف کنید؟","btn":"حذف","method":"delete"}'>
                </a>
            </div>
        </div>
    </div>
</div>