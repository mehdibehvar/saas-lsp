@props(['type' => 'category', 'module' => 'cms', 'categories' => [], 'name' => 'categories[]'])

@push('scripts')

@endpush
<div id="categories-list"
    data-type="{{ $type }}"
    data-module="{{ $module }}"
    data-name="{{ $name }}"
    data-categories="{{ json_encode($categories) }}"
    class="list hoverable-list p-xs t-sm scrollable"
    style="max-height: 250px;">
</div>