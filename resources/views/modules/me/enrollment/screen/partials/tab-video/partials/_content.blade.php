<div class="row align-items-center padding">
    <div class="col-lg-3">
        <form method="post" action="{{ route('me.enrollment.complete-item', [$product->id, $item->id]) }}" class="ajax-form" data-jsc="ajax-form" data-after-success="refresh">
            @csrf
            @method('put')
            <button type="submit" class="btn-outline-primary">
                تکمیل جلسه
                <i class="si-check-r"></i>
            </button>
        </form>
    </div>
    <div class="col-lg-9 d-flex justify-content-end">
        @if(!is_null($item->prev()))
            <a href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$item->prev()?->id]) }}" class="btn-light-secondary ms-2">
                <i class="si-chevron-right-r"></i>
                جلسه قبل
            </a>
            @endif
            @if(!is_null($item->next()))
                <a href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$item->next()?->id]) }}" class="btn-light-secondary ms-2">
                    جلسه بعد
                    <i class="si-chevron-left-r"></i>
                </a>
            @endif
    </div>
    <div class="col-12 mt-5">
        <h3 class="t-title lg">
            {{ $item->title }}
        </h3>
    </div>
    <div class="col-12">
        <p class="t-text text-secondary-70">{!! $item->description !!}</p>
    </div>
</div>
