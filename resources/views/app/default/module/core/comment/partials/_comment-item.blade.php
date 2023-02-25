<div class="list-row type-text comment approved hover-action @if($comment->status == 'pending') bg-warning-5 @endif">
    <div class="content flex-wrap">
        @if($comment->status == 'pending')
            <span class="status bg-warning"></span>
        @endif
        <input type="checkbox" name="" class="ms-3 ms-sm-4">
        <img class="avatar lg position-sm-absolute start-pos-8"
             src="{{ $comment->profileImage }}">
        <div class="list-col md">
            <span class="title">{{ $comment->author_name }} <small
                    class="microtitle pe-1">({{ $comment->createdAtInPersian }})</small></span>
            <a href="#" class="subtitle text-primary-dark">{{ $comment->author_email }}</a>
        </div>
        <div class="list-col flex-grow-1 pe-4 me-2 pe-sm-0 me-sm-0">
            <a href="#" class="subtitle text-primary-dark truncate d-block"><i
                    class="si-chart-bar text-primary-dark ps-2 top-pos-3 position-relative"></i>{{ $comment->commentableData?->title }}
            </a>
            <p class="subtitle">{{ $comment->content }}</p>
            <div class="options ha-show">
                @if($comment->status == 'pending')
                    <a class="text-success hoverable" data-jsc="ajax-request"
                       data-ajax='{"route": "{{ route('core.comment.partial.update', $comment->id) }}","_token":"{{ csrf_token() }}","status":"approved"}'
                       data-after-success="refresh">پذیرفتن</a>
                @endif
                <span class="hovarable" data-jsc="footer.comment-reply">پاسخ</span>
                <span class="hovarable" data-jsc="footer.comment-edit">ویرایش</span>
                <a class="text-danger-dark hoverable" data-jsc="ajax-request"
                   data-ajax='{"route": "{{ route('core.comment.partial.update', $comment->id) }}","_token":"{{ csrf_token() }}","status":"spam"}'
                   data-after-success="refresh">جفنگ</a>
                @if($comment->status == 'trash')
                    <a class="text-danger hoverable" data-jsc="ajax-request"
                       data-ajax='{"route": "{{ route('core.comment.delete', $comment->id) }}","_token":"{{ csrf_token() }}"}'
                       data-after-success="refresh">حذف برای همیشه
                    </a>
                @else
                    <a class="text-danger-dark hoverable" data-jsc="ajax-request"
                       data-ajax='{"route": "{{ route('core.comment.partial.update', $comment->id) }}","_token":"{{ csrf_token() }}","status":"trash"}'
                       data-after-success="refresh">زباله دان
                    </a>
                @endif
            </div>
        </div>
    </div>
    <div class="footer comment-reply">
        <div class="card-inline row justify-content-between align-items-start">
            <form class="row" action="{{ route('core.comment.create') }}" method="post"
                  data-jsc="ajax-form"
                  data-after-success="refresh">
                @csrf
                <input type="hidden" name="et" value="{{ request()?->get('et') }}">
                <input type="hidden" name="ei" value="{{ $comment->entity_id }}">
                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                <input type="hidden" name="author_name" value="{{ $currentUser->display_name }}">
                <input type="hidden" name="author_email" value="{{ $currentUser->email }}">
                <input type="hidden" name="author_id" value="{{ $currentUser->id }}">
                <input type="hidden" name="status" value="approved">
                <div class="col-12">
                    <div class="ajax-response"></div>
                </div>
                <div class="col-xxl-12 col-lg-12 col-md-12 mt-2">
                    <div class="input textarea">
                        <label>محتوای کامنت</label>
                        <textarea name="content" rows="4"
                                  placeholder="محتوای کامنت">{{ $comment->content }}</textarea>
                    </div>
                </div>
                <div class="col-xxl-12 col-lg-12 col-md-12 mt-2 mt-2 ltr">
                    <button class="btn-primary sm me-auto">
                        <i class="si-diskette d-none d-sm-inline-flex"></i>
                        بروزرسانی
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div class="footer comment-edit">
        <div class="card-inline row justify-content-between align-items-start">
            <form class="row" action="{{ route('core.comment.partial.update', $comment->id) }}" method="post"
                  data-jsc="ajax-form"
                  data-after-success="refresh">
                @csrf
                <input type="hidden" name="id" value="{{ $comment->id }}">
                <div class="col-12">
                    <div class="ajax-response"></div>
                </div>
                <div class="col-xxl-6 col-lg-6 col-md-6 mt-2">
                    <div class="input-group">
                        <label>نام کاربر</label>
                        <input type="text" name="author_name" value="{{ $comment->author_name }}"
                               placeholder="نام کاربر">
                    </div>
                </div>
                <div class="col-xxl-6 col-lg-6 col-md-6 mt-2">
                    <div class="input-group">
                        <label>ایمیل کاربر</label>
                        <input type="text" name="author_email" placeholder="ایمیل کاربر"
                               value="{{ $comment->author_email }}">
                    </div>
                </div>
                <div class="col-xxl-12 col-lg-12 col-md-12 mt-2">
                    <div class="input textarea">
                        <label>محتوای کامنت</label>
                        <textarea name="content" rows="4"
                                  placeholder="محتوای کامنت">{{ $comment->content }}</textarea>
                    </div>
                </div>
                <div class="col-xxl-12 col-lg-12 col-md-12 mt-2 mt-2 ltr">
                    <button class="btn-primary sm me-auto">
                        <i class="si-diskette d-none d-sm-inline-flex"></i>
                        بروزرسانی
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
