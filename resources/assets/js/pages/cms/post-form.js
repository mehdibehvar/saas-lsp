import { addSticyIdToURLHooks } from './post-change-hooks-url';
import { initRenderCategory } from './render-category-list';

const toggleTerminologyOptions = (e) => {
  const type = e.target.value;
  const terminologyOptionEl = $('#terminology_options');
  if (type === 'terminology' || type === 'encyclopedia') {
    terminologyOptionEl.removeClass('d-none');
    terminologyOptionEl.addClass('d-block');
  } else {
    terminologyOptionEl.removeClass('d-block');
    terminologyOptionEl.addClass('d-none');
  }
};
export const initCmsPost = () => {
  if ($('.fn-cms-post-form').length === 0) return;
  initRenderCategory();
  addSticyIdToURLHooks();
  $('.article-type').length &&
    $('.article-type').on('change', (e) => toggleTerminologyOptions(e));
};
