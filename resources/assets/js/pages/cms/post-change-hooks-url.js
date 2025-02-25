const result = [];

const updateHookTerms = () => {
  const hookLink = $('.cms-post-ajax-tab');
  if (hookLink.length) {
    const currentData = hookLink.data('ajax') || {};

    const decodedRoute = decodeURIComponent(currentData.route);
    const baseRoute = decodedRoute.split('?')[0];

    const termsParams = result
      .map((item, index) => `&${encodeURIComponent(`terms[${index}]`)}=${item}`)
      .join('');

    const newRoute = `${baseRoute}?customFilters=related_hooks${termsParams}`;

    currentData.route = newRoute;

    hookLink.attr('data-ajax', JSON.stringify(currentData));
  }
};

const parseTermsFromURLObject = (inputObject) => {
  try {
    const decodedUrl = decodeURIComponent(inputObject.route);
    const urlObj = new URL(decodedUrl);
    const searchParams = urlObj.searchParams;
    const terms = [];
    for (const [key, value] of searchParams.entries()) {
      if (key.startsWith('terms[')) {
        terms.push(parseInt(value, 10));
      }
    }

    return terms;
  } catch (error) {
    console.error('Error parsing the URL:', error);
    return [];
  }
};

$(document).on('DOMContentLoaded', function () {
  const hookLink = $('.cms-post-ajax-tab');
  if (!hookLink.length) return;
  const currentData = hookLink.data('ajax') || {};
  const itemValues = parseTermsFromURLObject(currentData);
  itemValues.forEach((item) => result.push(String(item)));
});

$(document).on('change', '#categories-list', function (e) {
  if (e.target.type === 'checkbox') {
    const value = e.target.value;

    if (e.target.checked) {
      if (!result.includes(value)) {
        result.push(value);
      }
    } else {
      const index = result.indexOf(value);
      if (index > -1) {
        result.splice(index, 1);
      }
    }

    updateHookTerms();
  }
});

export const addSticyIdToURLHooks = () => {
  $('#post-tags-select2').on('select2:select', (e) => {
    const data = e.params.data;
    const value = data.id;
    if (!result.includes(value)) {
      result.push(value);
    }
    updateHookTerms();
  });

  $('#post-tags-select2').on('select2:unselect', (e) => {
    const data = e.params.data;
    const value = data.id;

    const index = result.indexOf(value);
    if (index > -1) {
      result.splice(index, 1);
    }
    updateHookTerms();
  });
};
