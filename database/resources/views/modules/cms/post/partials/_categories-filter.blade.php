@foreach($categories as $category)
    @if(is_null($category->parent_id))
        <option class="level-0" value="{{ $category->id }}"
                @if($category->id == request()->get('category') ?? '') selected="selected" @endif>{{ $category->name_fa }}</option>
    @else
        <option class="level-1" value="{{ $category->id }}"
                @if($category->id == request()->get('category') ?? '') selected="selected" @endif>
            &nbsp;&nbsp;&nbsp;{{ $category->name_fa }}</option>
    @endif
    @relativeInclude('_categories-filter', ['categories' => $allCategories->where('parent_id', $category->id)])
@endforeach
