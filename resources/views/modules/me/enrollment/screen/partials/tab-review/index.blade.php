<div class="tab-content padding pt-0">
    @relativeInclude('partials._header')
    <div class="row g-0">
        @foreach($reviews as $review)
            @relativeInclude('partials._review-item')
        @endforeach
    </div>
</div>
