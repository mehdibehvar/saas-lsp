<div class="input-group">
    <label>دسته‌بندی</label>
    <select name="main_category" class="select2-template sm" id="category_filter"
            data-placeholder="دسته بندی"
            data-template="categories"
            data-ajax-url="{{safe_route('core.term.list',['type'=>'category','module'=>'portfolio'])}}">
        @isset($category)
            <option
                value="{{$category->id}}">{{$category->name_fa}}</option>
        @endisset
    </select>
</div>
