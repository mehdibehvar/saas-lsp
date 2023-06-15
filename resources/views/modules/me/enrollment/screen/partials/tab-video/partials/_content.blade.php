<div class="row align-items-center padding">
    <div class="col-lg-3">
        @if(!is_null($item->log) && !is_null($item->log->completed_at))
            <button type="submit" class="btn-success">
                تکمیل شده
                <i class="si-check-circle"></i>
            </button>
            @else
            <form method="post" action="{{ route('me.enrollment.complete-item', [$product->id, $item->id]) }}" class="ajax-form" data-jsc="ajax-form" data-after-success="refresh">
                @csrf
                @method('put')
                <button type="submit" class="btn-outline-primary">
                    تکمیل جلسه
                    <i class="si-check-r"></i>
                </button>
            </form>
        @endif
    </div>
    <div class="col-lg-9 d-flex justify-content-end">
        @if(!is_null($item->prev()))
            <a href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$item->prev()->id]) }}" class="btn-light-secondary ms-2" data-tooltip="{{ $item->prev()->title }}">
                <i class="si-chevron-right-r"></i>
                جلسه قبل
            </a>
        @endif
        @if(!is_null($item->next()))
            <a href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$item->next()->id]) }}" class="btn-light-secondary ms-2" data-tooltip="{{ $item->next()->title }}">
                جلسه بعد
                <i class="si-chevron-left-r"></i>
            </a>
        @endif
            @if(!is_null($chapter->prev()))
                <a href="{{ route('me.enrollment.screen',[$product->id,$chapter->prev()->id,$item->id]) }}" class="btn-light-secondary ms-2" data-tooltip="{{ $chapter->prev()->title }}">
                    <i class="si-chevron-right-r"></i>
                    سرفصل قبل
                </a>
            @endif
            @if(!is_null($chapter->next()))
                <a href="{{ route('me.enrollment.screen',[$product->id,$chapter->next()->id,$item->id]) }}" class="btn-light-secondary ms-2" data-tooltip="{{ $chapter->next()->title }}">
                    سرفصل بعد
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
