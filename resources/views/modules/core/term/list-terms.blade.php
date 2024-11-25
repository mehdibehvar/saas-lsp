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
    <div class="row row-fix-m">
        <div class="col-12 pt-4">
            {{ $terms->appends(request()->all())->links('Component::pagination') }}
        </div>
    </div>
</div>
