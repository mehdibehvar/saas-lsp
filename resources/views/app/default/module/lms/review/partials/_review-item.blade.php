<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ $review->user->real_name }}">
            <div class="list-col">
                <span class="title">{{ $review->user->real_name }}</span>
                <small class="subtitle">ثبت شده در {{ $review->created_at_in_persian }}</small>
            </div>
            <div class="separator si-star-r d-none d-md-flex"></div>
            <div class="list-col sm">
                <small class="subtitle">امتیاز</small>
                <span class="title">{{ $review->rate_in_persian }}</span>
            </div>
            <div class="list-col lg">
                <small class="subtitle">دوره</small>
                <span class="title">{{ $review->product->title }}</span>
            </div>
        </div>
        <span class="title text-success d-none d-lg-flex">{{ $review->status_in_persian }}</span>
        <a href="" class="row-icon btn-circle sm si-comment-text"></a>
    </div>
</div>
