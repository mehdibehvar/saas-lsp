@props(['type' => 'category', 'module' => 'cms', 'categories' => [], 'name' => 'categories[]'])

@push('scripts')
<script>
(() => {
    const organizeCategories = (categories) => {
        const categoryMap = new Map();
        const rootCategories = [];

        categories.forEach(category => categoryMap.set(category.id, { ...category, children: [] }));

        categories.forEach(category => {
            const categoryNode = categoryMap.get(category.id);
            if (category.parent_id === null) {
                rootCategories.push(categoryNode);
            } else {
                const parentNode = categoryMap.get(category.parent_id);
                if (parentNode) {
                    parentNode.children.push(categoryNode);
                }
            }
        });

        return rootCategories;
    };

    const renderCategory = (category, container, selectedCategories) => {
        const label = document.createElement('label');

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.name = '{{ $name }}';
        checkbox.value = category.id;
        if (selectedCategories.some(cat => cat.id === category.id)) {
            checkbox.checked = true;
        }

        const span = document.createElement('span');
        if (category.parent_id === null) {
            span.textContent = category.name_fa;
            span.classList.add('fw-700');
        } else {
            const dashSpan = document.createElement('span');
            dashSpan.classList.add('text-secondary-30');
            dashSpan.textContent = '---';
            span.append(dashSpan, document.createTextNode(category.name_fa));
        }

        const radio = document.createElement('input');
        radio.type = 'radio';
        radio.classList.add('me-auto', 'show-after-check');
        radio.name = 'main_category';
        radio.title = 'دسته اصلی';
        radio.value = category.id;
        if (selectedCategories.some(cat => cat.pivot?.is_main && cat.id === category.id)) {
            radio.checked = true;
        }

        label.append(checkbox, span, radio);
        container.appendChild(label);

        if (category.children && category.children.length > 0) {
            category.children.forEach(child => {
                renderCategory(child, container, selectedCategories);
            });
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        const selectedCategories = @json($categories);

        fetch(`{!! route('core.term.api.admin.v3.term.index') !!}?search=type:${@json($type)};module:${@json($module)}&searchFields=type;module&searchJoin=and&per_page=900&field_sets={"core_terms":"id,name_fa,parent_id"}`)
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('categories-list');
                if (data && data.status && Array.isArray(data.result)) {
                    const organizedCategories = organizeCategories(data.result);
                    organizedCategories.forEach(category => renderCategory(category, container, selectedCategories));
                } else {
                    console.error('Unexpected data structure:', data);
                }
            })
            .catch(error => console.error('Error fetching categories:', error));
    });
})();
</script>
@endpush

<div id="categories-list" class="list hoverable-list p-xs t-sm scrollable" style="max-height: 250px;"></div>
