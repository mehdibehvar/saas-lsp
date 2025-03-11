import { route } from 'ziggy-js';
import { request } from '../../app/utilities/httpClient/httpClient';

export const initRenderCategory = () => {
  const container = document.getElementById('categories-list');
  const name = container.dataset.name;
  let allCategories = []; // Store all categories for filtering
  
  const organizeCategories = (categories) => {
    const categoryMap = new Map();
    const rootCategories = [];

    categories.forEach((category) =>
      categoryMap.set(category.id, { ...category, children: [] }),
    );

    categories.forEach((category) => {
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
    label.dataset.categoryId = category.id;
    label.dataset.categoryName = category.name_fa.toLowerCase();

    const checkbox = document.createElement('input');
    checkbox.type = 'checkbox';
    checkbox.name = `${name}`;
    checkbox.value = category.id;
    if (selectedCategories.some((cat) => cat.id === category.id)) {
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

    label.append(checkbox, span);
    
    container.appendChild(label);

    if (category.children && category.children.length > 0) {
      category.children.forEach((child) => {
        renderCategory(child, container, selectedCategories);
      });
    }
  };
  
  // Function to filter categories based on search term
  const filterCategories = (searchTerm) => {
    searchTerm = searchTerm.toLowerCase().trim();
    
    // Get all category labels
    const categoryLabels = container.querySelectorAll('label');
    
    // Show/hide categories based on search term
    categoryLabels.forEach(label => {
      const categoryName = label.dataset.categoryName;
      
      if (searchTerm === '' || categoryName.includes(searchTerm)) {
        label.style.display = '';
      } else {
        label.style.display = 'none';
      }
    });
  };
  
  // Initialize search functionality
  const initSearch = () => {
    const searchInput = document.getElementById('categories-search');
    if (searchInput) {
      searchInput.addEventListener('input', (e) => {
        filterCategories(e.target.value);
      });
    }
  };
  
  const getCategories = async () => {
    const type = container.dataset.type;
    const module = container.dataset.module;
    const categories = JSON.parse(container.dataset.categories);
    const selectedCategories = categories;
    const url = route('core.term.api.admin.v3.term.index');
      
    const config = {
      params: {
        search: `type:${type};module:${module}`,
        searchFields: 'type;module',
        searchJoin: 'and',
        per_page: 900,
        field_sets: JSON.stringify({ "core_terms": 'id,name_fa,parent_id' }),
      },
    };
    const response = await request('get', url, {}, config);
    const data = response.data;

    if (data && data.status && Array.isArray(data.result)) {
      allCategories = data.result; // Store all categories for filtering
      const organizedCategories = organizeCategories(data.result);
      organizedCategories.forEach((category) =>
        renderCategory(category, container, selectedCategories),
      );
      
      // Initialize search after categories are rendered
      initSearch();
    } else {
      console.error('Unexpected data structure:', data);
    }
  };
  
  getCategories();
};
