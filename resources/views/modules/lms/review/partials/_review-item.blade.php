<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ $review->user->avatar_url }}" alt="{{ $review->user->real_name }}">
            <div class="list-col">
                <span class="title">{{ $review->user->real_name }}</span>
                <small class="subtitle">ثبت شده در {{ $review->created_at_in_persian }}</small>
            </div>
            <div class="separator si-star-r d-none d-md-flex"></div>
            <div class="list-col sm">
                <small class="subtitle">امتیاز</small>
                <span class="title">{{ $review->rate ? \App\Modules\LMS\QC\Enums\ReviewRate::tryFrom($review->rate)->toPersian() : '-' }}</span>
            </div>
            <div class="list-col lg">
                <small class="subtitle">دوره</small>
                <span class="title">{{ $review->product->title }}</span>
            </div>
        </div>
        <span class="title text-success d-none d-lg-flex">{{ $review->status_in_persian }}</span>
        <span class="row-icon btn-circle sm si-comment-text" data-jsc="footer.footedit"></span>
    </div>
    <div class="footer footedit">
        <form class="card-inline row ajax-form" method="post" action="{{ route('lms.review.update', $review->id) }}" data-jsc="ajax-form">
            @csrf
            @method('put')
            <div class="col-sm-6">
                <select name="rate" name="rate">
                    <option value="" selected="selected">انتخاب کنید ...</option>
                    @foreach($reviewRate as $rate)
                        <option value="{{ $rate->value }}" {{ $review->rate && \App\Modules\LMS\QC\Enums\ReviewRate::tryFrom($review->rate) == $rate->value ? 'selected' :''  }}>{{ $rate->toPersian() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6">
                <select name="status">
                    @foreach($reviewStatus as $status)
                        <option value="{{ $status->value }}" {{ $review?->status == $status->value ? 'selected' :''  }}>{{ $status->toPersian() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <div class="input textarea">
                    <textarea name="comment">{{ $review?->comment }}</textarea>
                    <label>توضیحات درخواست کاربر را بنویسید</label>
                </div>
            </div>
            <div class="col-12">
                <div class="input textarea">
                    <textarea name="criticism">{{ $review?->criticism }}</textarea>
                    <label>اگر کاربر نقدی به دوره داشته بنویسید</label>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <input type="text" class="ltr" name="audio_url" value="{{ $review?->audio_url }}" placeholder="فایل صوتی ریویو">
                    <a href="https://7learn.com/uploader/" class="btn si-export-r"></a>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="input-group">
                    <input type="text" class="ltr" name="video_url" value="{{ $review?->video_url }}" placeholder="فایل ویدیویی ریویو">
                    <a href="https://7learn.com/uploader/" class="btn si-export-r"></a>
                </div>
            </div>
            <div class="col-lg-2 col-sm-3 me-auto">
                <button class="btn-primary w-100">ثبت تغییرات</button>
            </div>
        </form>
    </div>
</div>
