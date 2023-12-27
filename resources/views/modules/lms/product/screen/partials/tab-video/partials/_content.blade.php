<div class="row align-items-center">
    <div class="col-5">
        @if(!is_null($startItemTransformer['item']->log) && !is_null($startItemTransformer['item']->log->completed_at))
            <div class="alert bg-success w-fit">
                تکمیل شده
                <i class="si-check-circle d-none d-sm-flex"></i>
            </div>
        @else
            <form method="post" action="{{ route('course.complete-item', [$startItemTransformer['product']->slug, $startItemTransformer['item']->id]) }}"
                  class="ajax-form" data-jsc="ajax-form" data-after-success="refresh">
                @csrf
                @method('put')

            </form>
            <button class="btn-outline-primary sm show-video-screen-side-overlay">
                تکمیل جلسه
                <i class="si-check-r d-none d-sm-flex"></i>
            </button>
        @endif
    </div>
    <div class="col-7 d-flex justify-content-end">
        @if(!is_null($startItemTransformer['prevItem']))
            <a href="{{ route('course.item',[$startItemTransformer['product']->slug,$startItemTransformer['chapter']->id,$startItemTransformer['prevItem']->id]) }}"
               class="btn sm transparent light pe-0 ps-2 ps-sm-4" data-tooltip="{{ $startItemTransformer['prevItem']->title }}">
                <i class="si-chevron-right-r"></i>
                جلسه قبل
            </a>
        @endif
        @if(!is_null($startItemTransformer['nextItem']))
            <a href="{{ route('course.item',[$startItemTransformer['product']->slug,$startItemTransformer['chapter']->id,$startItemTransformer['nextItem']->id]) }}"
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
        <div class="t-tags compact text-secondary-70">
            {!! $startItemTransformer['item']->description !!}
        </div>
    </div>
</div>
