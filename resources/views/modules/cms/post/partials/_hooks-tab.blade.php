<div class="list lg inline border-0 hoverable-list padding-top">
    @foreach($hooks as $hook)
        <span>
            <i class="icon si-anchor"></i>
            <span>{{ $hook->title_fa }}</span>
        </span>
    @endforeach
    @if(sizeof($hooks) == 0)
        <span class="text-secondary-30 justify-content-center">
            <span>هیچ قلاب مرتبطی یافت نشد!</span>
        </span>
    @endif
</div>
