<div class="list hoverable-list">
    @foreach($hooks as $hook)
        <span class="cursor-pointer"><i class="si-anchor icon"></i>{{ $hook->title_fa }}</span>
    @endforeach
    @if(sizeof($hooks) == 0)
        <span class="text-danger text-center d-block">هیچ قلاب مرتبطی یافت نشد!</span>
    @endif
</div>
