<div class="list lg inline b-0 hoverable-list padding-top">
    @foreach ($hooks as $hook)
        <div class="justify-content-between">
            <div class="d-flex g-1">
                <i class="icon si-anchor"></i>
                <span>{{ $hook->title_fa }}</span>
            </div>
            @if ( $hook->status != "waiting")
                <div class="collapseddd d-none d-md-flex gap-1">
                    @relativeInclude('._hooks-copy-btns',['hooks' => $hook])
                </div>
                <div class="dropdown left border-radius-50 d-block d-md-none">
                    <button class="row-icon btn-circle sm si-copy-r"></button>
                    <div class="menu p-2 gap-2">
                        @relativeInclude('._hooks-copy-btns',['hooks' => $hook])
                    </div>
                </div>
            @else
                <a href="#" class="d-flex gap-1">
                    <i class="icon si-external-link-r text-warning"></i>
                    منتظر تایید
                </a>
            @endif
        </div>
    @endforeach
    @if (sizeof($hooks) == 0)
        <span class="text-secondary-30 justify-content-center">
            <span>هیچ قلاب مرتبطی یافت نشد!</span>
        </span>
    @endif
</div>
