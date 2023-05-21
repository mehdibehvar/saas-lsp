<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="sticky-note deadline @if($post->deadline < now()) bg-danger-70 @endif">
                <span
                    class="title fa-number">{{ \App\Core\General\Utilities\DateTime::toPersianDate($post->deadline,'d') }}</span>
                <small
                    class="subtitle">{{ \App\Core\General\Utilities\DateTime::toPersianDate($post->deadline,'F') }}</small>
            </div>
            <div class="list-col flex-grow-1 full">
                <span class="title">
                    مقاله:
                    <a href="#" class="text-primary-dark">{{ $post->title }}</a>
                </span>
                <small class="subtitle">
                    <img class="avatar sm" src="{{ asset('img/demo/avatar').'/'.FAKER('avatar') }}"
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
        <span class="row-icon btn-circle sm si-info"
              data-jsc="footer.edit-post"></span>
        <a target="_blank" href="{{ route('cms.post.edit', $post->id) }}"
           class="row-icon btn-circle sm si-edit-3"></a>
    </div>
    <div class="footer edit-post">
        <div class="card-inline row justify-content-between align-items-start">
            <form class="row" action="{{ route('cms.post.partial.update', $post->id) }}" method="post"
                  data-jsc="ajax-form"
                  data-after-success="refresh">
                @csrf
                <input type="hidden" name="id" value="{{ $post->id }}">
                <div class="col-xxl-5 col-lg-5 col-md-6 mt-2">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="title" value="{{ $post->title }}" placeholder="عنوان">
                    </div>
                </div>
                <div class="col-xxl-5 col-lg-5 col-md-6 mt-2">
                    <div class="input-group">
                        <label>ددلاین</label>
                        <input type="text" name="deadline" class="datepicker-start sm ltr" placeholder="ددلاین"
                               value="{{ $post->deadline }}">
                    </div>
                </div>

                <div class="col-xxl-2 col-lg-2 col-md-6 mt-2 mt-2">
                    <button class="btn-primary sm me-auto">
                        <i class="si-diskette d-none d-sm-inline-flex"></i>
                        بروزرسانی
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
