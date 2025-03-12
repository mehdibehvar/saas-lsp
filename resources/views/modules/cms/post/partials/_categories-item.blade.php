@props(['type' => 'category', 'module' => 'cms', 'categories' => [], 'name' => 'categories[]'])
<div class="padding-x mb-2 mb-sm-4">
    <div class="input-group sm">
        <input id="categories-search" class="sm" type="text" placeholder="جستجو...">
        <button class="sm si-search-r" type="submit"></button>
    </div>
</div>
<div id="categories-list"
    data-type="{{ $type }}"
    data-module="{{ $module }}"
    data-name="{{ $name }}"
    data-categories="{{ json_encode($categories) }}"
    class="list hoverable-list p-xs t-sm scrollable"
    style="max-height: 250px;">
</div>