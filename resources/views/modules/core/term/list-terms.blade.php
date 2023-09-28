<div class="content tab-content active">
    <div class="padding-x">
        @if($terms->count() > 0)
            @foreach($terms->where('parent_id', null) as $term)
                @relativeInclude('partials._term-item', compact('term'))
            @endforeach
        @else
            آیتمی یافت نشد!
        @endif
    </div>
</div>
