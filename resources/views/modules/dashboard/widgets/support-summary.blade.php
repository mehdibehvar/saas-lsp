<section data-jsc="tabs">
    <div class="header p-0 card-info sticky-header">
        <div class="tab item active">
            <span class="title">آخرین تیکت‌های من</span>
        </div>
        <div class="tab item">
            <span class="title">سوالات دوره‌های من</span>
        </div>
        <div class="tab item">
            <span class="title">نظرات</span>
        </div>
    </div>
    <div class="tab-content active">
        @foreach($userLastTopics as $topic)
            @include('modules.support.topic.partials._topic-item', ['withoutCommunity' => true])
        @endforeach
    </div>
    <div class="tab-content">
        @foreach($userCoursesTopics as $topic)
            @include('modules.support.topic.partials._topic-item', ['withoutCommunity' => true])
        @endforeach
    </div>
    <div class="tab-content">
        @foreach($userCoursesReviews as $review)
            <div class="list-row">
                <div class="content">
                    <div class="scrollable">
                        <img class="avatar lg" src="{{ $review->user->avatar_url }}"
                             alt="{{ $review->user->display_name }}">
                        <div class="list-col">
                            <span class="title">{{ $review->user->display_name }}</span>
                            <small class="subtitle">{{ $review->comment ?? '' }}</small>
                        </div>
                    </div>
                    <div class="list-col lg">
                        <small class="subtitle">دوره</small>
                        <span class="fs-14">{{ $review->product->title }}</span>
                    </div>
                    <div class="list-col lg">
                        <small class="subtitle">جلسه</small>
                        <span class="fs-14">{{ $review->productItem->title }}</span>
                    </div>
                    <div class="actions">
                        <span class="icon fs-30 {{ \App\Modules\LMS\QC\Enums\ReviewRate::from($review->rate)->toIcon() }}"></span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
