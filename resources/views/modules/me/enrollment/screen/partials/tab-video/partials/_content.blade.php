<div class="row align-items-center padding">
    <div class="col-6">
        @if(!is_null($item->log) && !is_null($item->log->completed_at))
            <div class="alert bg-success w-fit">
                تکمیل شده
                <i class="si-check-circle d-none d-sm-flex"></i>
            </div>
        @else
            <form method="post" action="{{ route('me.enrollment.complete-item', [$product->id, $item->id]) }}"
                  class="ajax-form" data-jsc="ajax-form" data-after-success="refresh">
                @csrf
                @method('put')
                <button type="submit" class="btn-outline-primary sm">
                    تکمیل جلسه
                    <i class="si-check-r d-none d-sm-flex"></i>
                </button>
            </form>
        @endif
    </div>
    <div class="col-6 d-flex justify-content-end">
        @if(!is_null($item->next()))
            <a href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$item->next()->id]) }}"
               class="btn sm transparent light  pe-0 ps-2 pe-sm-4" data-tooltip="{{ $item->next()->title }}">
                <i class="si-chevron-right-r d-none d-sm-flex"></i>
                جلسه بعد
            </a>
        @endif
        @if(!is_null($item->prev()))
            <a href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$item->prev()->id]) }}"
               class="btn sm transparent light  ps-0 pe-2  ps-sm-4" data-tooltip="{{ $item->prev()->title }}">
                جلسه قبل
                <i class="si-chevron-left-r d-none d-sm-flex"></i>
            </a>
        @endif
    </div>
    <div class="col-12 mt-5 mb-2">
        <h3 class="t-title lg">
            {{ $item->title }}
        </h3>
    </div>
    <div class="col-12 t-text text-secondary-70">
        {!! $item->description !!}
    </div>
</div>
