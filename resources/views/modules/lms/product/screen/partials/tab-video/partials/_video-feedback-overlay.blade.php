<div class="side-overlay {{ is_null($nextItem) ? 'dont-next-item' : '' }}" {!! !is_null($nextItem) ? ' data-redirect="'.route('course.item',[$product->slug,$chapter->id,$nextItem->id]).'"' : '' !!} data-simplebar data-simplebar-direction='rtl'>
    <span class="side-title" data-user="{{ auth()->user()?->display_name != '' ? auth()->user()?->display_name : auth()->user()?->real_name }}">حس شما نسبت به این جلسه چی بود ؟</span>
    <small class="side-subtitle">پس از ثبت نظر به جلسه بعدی می‌روید</small>
    <ul class="video-list mt-auto">
        <li class="list-item"
            data-jsc="ajax-request"
            data-stable="true"
            data-method="PUT"
            data-ajax='{"route": "{{ route('course.complete-item', [$product->slug, $item->id]) }}","rate":"5"}'
            data-after-success="closure"
            data-fn="videoFeedbackSave"
        >
            <img class="icon" src="{{ asset('img/face/hearts.svg') }}" alt="">
            <span class="title">عالی بود</span>
        </li>
        <li class="list-item"
            data-jsc="ajax-request"
            data-stable="true"
            data-method="PUT"
            data-ajax='{"route": "{{ route('course.complete-item', [$product->slug, $item->id]) }}","rate":"4"}'
            data-after-success="closure"
            data-fn="videoFeedbackSave"
        >
            <img class="icon" src="{{ asset('img/face/smile.svg') }}" alt="">
            <span class="title">خوب بود</span>
        </li>
        <li class="list-item"
            data-jsc="ajax-request"
            data-stable="true"
            data-method="PUT"
            data-ajax='{"route": "{{ route('course.complete-item', [$product->slug, $item->id]) }}","rate":"3"}'
            data-after-success="closure"
            data-fn="videoFeedbackSave"
        >
            <img class="icon" src="{{ asset('img/face/meh.svg') }}" alt="">
            <span class="title">نسبتا خوب بود</span>
        </li>
        <li class="list-item"
            data-jsc="ajax-request"
            data-stable="true"
            data-method="PUT"
            data-ajax='{"route": "{{ route('course.complete-item', [$product->slug, $item->id]) }}","rate":"2"}'
            data-after-success="closure"
            data-fn="videoFeedbackSave"
        >
            <img class="icon" src="{{ asset('img/face/frown-slight.svg') }}" alt="">
            <span class="title">بد بود</span>
        </li>
        <li class="list-item"
            data-stable="true"
            data-method="PUT"
            data-ajax='{"route": "{{ route('course.complete-item', [$product->slug, $item->id]) }}","rate":"1"}'
            data-after-success="closure"
            data-fn="videoFeedbackSave"
        >
            <img class="icon" src="{{ asset('img/face/angry.svg') }}" alt="">
            <span class="title">خیلی بد بود</span>
        </li>
    </ul>
    @if(!is_null($nextItem))
        <a class="card-info next-item disable" data-redirect="{{ route('course.item',[$product->slug,$chapter->id,$nextItem->id]) }}">
            <div class="text truncate flex-row flex-md-column align-items-center align-items-md-start">
                <small class="subtitle op-50 truncate">جلسه بعدی<span class="d-none--sm">:</span></small>
                <span class="title truncate">{{ $nextItem->title }}</span>
            </div>
            @include('components.countdown-circle', ['class'=>'d-none','time'=>'20', 'icon'=>'si-arrow-left-r', 'finishedFn'=>'videoFeedbackNextItem'])
        </a>
    @endif
</div>
