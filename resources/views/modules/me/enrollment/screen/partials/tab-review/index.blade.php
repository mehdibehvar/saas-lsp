<div class="tab-content padding pt-0">
    @if(!is_null($reviews) && sizeof($reviews)>0)
        @relativeInclude('partials._header')
        <div class="row g-0">
            @foreach($reviews as $review)
                @relativeInclude('partials._review-item')
            @endforeach
        </div>
    @else
        <section>
            <div class="screen-alert">
                <i class="si-alert-circle-r icon sm"></i>
                <p class="text">{{ 'برای دوره '.$enrollment->product->title.' امتیازی ثبت نشده است' }}</p>
            </div>
        </section>
    @endif
</div>
