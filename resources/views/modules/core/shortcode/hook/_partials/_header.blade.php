<div class="row align-items-center g-4 g-md-5">
    <div class="col-xxxl-6">
        <img class="{{ $subClass }}banner {{ $subClass }}m-0" src="{{ $hook->banner['url'] ?? '' }}" alt="banner">
    </div>
    <div class="col-xxxl-6">
            <span class="{{ $subClass }}set-theme {{ $subClass }}t-h3 {{ $subClass }}t-hr {{ $subClass }}responsive-xxxl {{ $subClass }}pt-0">
                {{ $hook->title_fa }}
            </span>
    </div>
</div>
<div class="{{ $subClass }}set-theme {{ $subClass }}t-tags">
    {!! $hook->short_description !!}
</div>
