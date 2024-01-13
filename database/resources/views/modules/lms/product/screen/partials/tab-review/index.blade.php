<div class="tab-content padding pt-0">
    @if(!is_null($startItemTransformer['reviews']) && count($startItemTransformer['reviews'])>0)
        @relativeInclude('partials._header')
        <div class="row g-0">
            @foreach($startItemTransformer['reviews'] as $review)
                @relativeInclude('partials._review-item')
            @endforeach
        </div>
    @else
        <section>
            <div class="screen-alert">
                <i class="si-alert-circle-r icon sm"></i>
                <p class="text">{{ 'برای دوره '.$startItemTransformer['enrollment']->entity->title.' امتیازی ثبت نشده است' }}</p>
            </div>
        </section>
    @endif
</div>
