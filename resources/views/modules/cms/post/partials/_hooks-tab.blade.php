<div class="list hoverable-list">
    @foreach($hooks as $hook)
        <span class="cursor-pointer"><i class="si-anchor icon"></i>{{ $hook->title_fa }}</span>
    @endforeach
</div>
