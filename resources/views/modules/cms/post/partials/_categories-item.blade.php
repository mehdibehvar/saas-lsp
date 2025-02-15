@props(['type' => 'category', 'module' => 'cms', 'categories' => [], 'name' => 'categories[]'])

@push('scripts')
<script>
(() => {
    // Organize categories into a nested hierarchy
    const organizeCategories = (categories) => {
        const categoryMap = new Map();
        const rootCategories = [];

        // Map each category by its ID and initialize its children
        categories.forEach(category => categoryMap.set(category.id, { ...category, children: [] }));

        // Build the hierarchical structure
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

    // Render a single category and its children
    const renderCategory = (category, container, prefix = '', selectedCategories) => {
        const label = document.createElement('label');
        label.style.display = 'flex';
        label.style.alignItems = 'center';
        label.style.width = '100%';
        label.style.marginBottom = '8px';

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.name = '{{ $name }}';
        checkbox.value = category.id;
        checkbox.style.marginLeft = '8px';
        if (selectedCategories.some(cat => cat.id === category.id)) {
            checkbox.checked = true;
        }

        const span = document.createElement('span');
        span.style.flex = '1';
        if (category.parent_id === null) {
            span.classList.add('fw-700');
        }
        if (!prefix) {
            span.textContent = category.name_fa;
        } else {
            const dashSpan = document.createElement('span');
            dashSpan.classList.add('text-secondary-30');
            dashSpan.textContent = prefix;
            span.append(dashSpan, document.createTextNode(category.name_fa));
        }

        const radio = document.createElement('input');
        radio.type = 'radio';
        radio.name = 'main_category';
        radio.classList.add('me-auto', 'show-after-check');
        radio.title = 'دسته اصلی';
        radio.value = category.id;
        if (selectedCategories.some(cat => cat.pivot?.is_main && cat.id === category.id)) {
            radio.checked = true;
        }

        label.append(checkbox, span, radio);
        container.appendChild(label);

        // Recursively render children
        if (category.children && category.children.length > 0) {
            const childContainer = document.createElement('div');
            childContainer.style.width = '100%';
            category.children.forEach(child => {
                renderCategory(child, childContainer, prefix ? '--- ' : '-- ', selectedCategories);
            });
            container.appendChild(childContainer);
        }
    };

    document.addEventListener('DOMContentLoaded', () => {
        const selectedCategories = @json($categories);
        
        fetch(`{!! route('core.term.api.admin.v3.term.index') !!}?search=type:${@json($type)};module:${@json($module)}&searchFields=type;module&searchJoin=and&per_page=900&field_sets={"core_terms":"id,name_fa,parent_id"}`)
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('categories-list');
                container.style.display = 'flex';
                container.style.flexDirection = 'column';
                container.style.width = '100%';
                if (data && data.status && Array.isArray(data.result)) {
                    const organizedCategories = organizeCategories(data.result);
                    organizedCategories.forEach(category => renderCategory(category, container, '', selectedCategories));
                } else {
                    console.error('Unexpected data structure:', data);
                }
            })
            .catch(error => console.error('Error fetching categories:', error));
    });
})();
</script>
@endpush

<div id="categories-container">
    <div id="categories-list"></div>
</div>
