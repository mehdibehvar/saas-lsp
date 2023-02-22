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
                       data-ajax='{"route": "{{ route('core.comment.partialUpdate', $comment->id) }}","_token":"{{ csrf_token() }}","status":"approved"}'
                       data-after-success="refresh">پذیرفتن</a>
                @endif
                <a href="#">پاسخ</a>
                <a href="#">ویرایش</a>
                <a class="text-danger-dark hoverable" data-jsc="ajax-request"
                   data-ajax='{"route": "{{ route('core.comment.partialUpdate', $comment->id) }}","_token":"{{ csrf_token() }}","status":"spam"}'
                   data-after-success="refresh">جفنگ</a>
                @if($comment->status == 'trash')
                    <a class="text-danger hoverable" data-jsc="ajax-request"
                       data-ajax='{"route": "{{ route('core.comment.partialUpdate', $comment->id) }}","_token":"{{ csrf_token() }}","id":"{{$comment->id}}"}'
                       data-after-success="refresh">حذف برای همیشه
                    </a>
                @else
                    <a class="text-danger-dark hoverable" data-jsc="ajax-request"
                       data-ajax='{"route": "{{ route('core.comment.partialUpdate', $comment->id) }}","_token":"{{ csrf_token() }}","status":"trash"}'
                       data-after-success="refresh">زباله دان
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
