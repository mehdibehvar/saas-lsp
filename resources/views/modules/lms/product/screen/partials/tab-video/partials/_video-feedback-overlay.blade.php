<div class="side-overlay {{ is_null($startItemTransformer['nextItem']) ? 'dont-next-item' : '' }}" {!! !is_null($startItemTransformer['nextItem']) ? ' data-redirect="'.route('course.item',[$startItemTransformer['product']->slug,$startItemTransformer['chapter']->id,$startItemTransformer['nextItem']->id]).'"' : '' !!} data-simplebar data-simplebar-direction='rtl'>
    <span class="side-title" data-success-message-redirect="{{ $startItemTransformer['feedbackSuccessMessageRedirect'] }}" data-success-message="{{ $startItemTransformer['feedbackSuccessMessage'] }}">حس شما نسبت به این جلسه چی بود ؟</span>
    <small class="side-subtitle">پس از ثبت نظر به جلسه بعدی می‌روید</small>
    <ul class="video-list mt-auto">
        @foreach(array_reverse(config('product.videos_feedbacks_emojis')) as $emojis)
            <li class="list-item"
                data-jsc="ajax-request"
                data-stable="true"
                data-method="PUT"
                data-ajax='{"route": "{{ route('course.complete-item', [$startItemTransformer['product']->slug, $startItemTransformer['item']->id]) }}","rate":"{{ $emojis['value'] }}"}'
                data-after-success="closure"
                data-fn="videoFeedbackSave"
            >
                <img class="icon" src="{{ $emojis['icon_url'] }}" alt="{{ $emojis['title'] }}">
                <span class="title">{{ $emojis['title'] }}</span>
            </li>
        @endforeach
    </ul>
    @if(!is_null($startItemTransformer['nextItem']) && !$startItemTransformer['nextItem']->is_lock)
        <a class="card-info next-item disable" data-redirect="{{ route('course.item',[$startItemTransformer['product']->slug,$startItemTransformer['chapter']->id,$startItemTransformer['nextItem']->id]) }}">
            <div class="text truncate">
                <small class="subtitle op-50 truncate">جلسه بعدی<span class="d-none--sm">:</span></small>
                <span class="title truncate">{{ $startItemTransformer['nextItem']->title }}</span>
            </div>
            @include('components.countdown-circle', ['class'=>'d-none','time'=>'20', 'icon'=>'si-arrow-left-r', 'finishedFn'=>'videoFeedbackNextItem'])
        </a>
    @endif
</div>
