<div class="row align-items-center">
    <div class="col-5">
        @if(!is_null($startItemTransformer['item']->log) && !is_null($startItemTransformer['item']->log->completed_at))
            <div class="alert bg-success w-fit">
                تکمیل شده
                <i class="si-check-circle d-none d-sm-flex"></i>
            </div>
        @else
            <form method="post" action="{{ safe_route('course.complete-item', [$startItemTransformer['product']->slug, $startItemTransformer['item']->id]) }}"
                  class="ajax-form" data-jsc="ajax-form" data-after-success="refresh">
                @csrf
                @method('put')

                @if($startItemTransformer['nextItemLink'])
                    <input type="hidden" name="backurl" value="{{ $startItemTransformer['nextItemLink'] }}">
                @endif
            </form>
            <button class="btn-outline-primary sm show-video-screen-side-overlay">
                تکمیل جلسه
                <i class="si-check-r d-none d-sm-flex"></i>
            </button>
        @endif
    </div>
    <div class="col-7 d-flex justify-content-end">
        @if($startItemTransformer['prevItemLink'])
            <a href="{{ $startItemTransformer['prevItemLink'] }}"
               class="btn sm transparent light pe-0 ps-2 ps-sm-4" data-tooltip="{{ $startItemTransformer['prevItem']->title }}">
                <i class="si-chevron-right-r"></i>
                جلسه قبل
            </a>
        @endif
        @if($startItemTransformer['nextItemLink'])
            <a href="{{ $startItemTransformer['nextItemLink'] }}"
               class="btn sm transparent light ps-0 pe-2 pe-sm-4" data-tooltip="{{ $startItemTransformer['nextItem']->title }}">
                جلسه بعد
                <i class="si-chevron-left-r"></i>
            </a>
        @endif
    </div>
    <div class="col-12 mt-5 mb-2">
        <h3 class="t-title lg">
            {{ $startItemTransformer['item']->title }}
        </h3>
    </div>
    <div class="col-12">
        <div class="t-tags compact text-secondary-70 alert light">
            @if(
                setting('_env_video_streaming_provider') == 'arvan'
                ||
                env('VIDEO_STREAMING_PROVIDER') == 'arvan'
            )
                <q class='help player'>
                @if(device_is_mobile())
                برای جلو یا عقب بردن ۱۰ ثانیه‌ای ویدیو ، دوبار روی سمت چپ یا راست ویدیو کلیک کنید.
                @else
                برای جلو یا عقب بردن ۱۰ ثانیه‌ای ویدیو ، کلیدهای چپ و راست کیبورد را بفشارید.
                @endif
                </q>
            @endif
            {!! $startItemTransformer['item']->description !!}
        </div>
    </div>
</div>
