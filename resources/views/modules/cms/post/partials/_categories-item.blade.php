@foreach ($categories as $category)
    <label>
        <input type="checkbox" name="categories[]" value="{{ $category->id }}"
            @if (in_array($category->id, $transformer['terms']['ids'])) checked="checked" @endif>
        @if (is_null($category->parent_id))
            <span class="fw-700">{{ $category->name_fa }}</span>
        @else
            <span><span class="text-secondary-30">---</span>{{ $category->name_fa }}</span>
        @endif
        <input type="radio" name="main_category" class="me-auto show-after-check" title="دسته اصلی"
            value="{{ $category->id }}" @if ($category->id == $transformer['post']->mainCategory?->id) checked="checked" @endif>
    </label>
    @if (!empty($category->children))
        @relativeInclude('_categories-item', ['categories' => $category->children])
    @endif
@endforeach
