<div class="emoji-rate-chart padding mb-5 align-items-center justify-content-center justify-content-xxl-end">
    <div class="full w-100 w-xxl-fit align-items-center align-items-xxl-start mb-4 mb-xl-5 mb-xxxl-0">
        <span class="t-title md">امتیازهای کاربران</span>
        <small class="t-subtitle">تاکنون {{ !is_null($startItemTransformer['reviews']) ? to_persian(sizeof($startItemTransformer['reviews'])) : '' }} کاربر امتیاز ثبت
            کرده‌اند</small>
    </div>
    @foreach(config('product.videos_feedbacks_emojis') as $key => $emojis)
        <div class="float-right" data-tooltip="{{ $emojis['title'] }}">
            <img src="{{ $emojis['icon_url'] }}" alt="{{ $emojis['title'] }}" class="icon">
            <span class="count">{{ isset($reviewsCount[$key]) ? to_persian($reviewsCount[$key]->count()) : '۰' }}</span>
        </div>
    @endforeach
</div>
