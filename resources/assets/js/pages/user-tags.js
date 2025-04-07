import { toast } from '../app/toast';
import { unmountApp } from '../app/vuejs/themes/second-vue-app';

let tagsManagerInstance = null;

class UserTagsManager {
  constructor() {
    this.isUpdating = false;
    this.debounceTimeout = null;
    this.maxAllowedTags = 4;
    this.eventListeners = [];
    this.init();
  }

  init() {
    this.cleanup();

    const userTagsInputs = document.querySelectorAll('input.user-tags');
    if (userTagsInputs.length === 0) return;

    this.changeHandler = this.handleTagChange.bind(this);
    document.addEventListener('change', this.changeHandler);

    this.eventListeners.push({
      element: document,
      type: 'change',
      handler: this.changeHandler,
    });

    const modals = document.querySelectorAll('.modal');
    modals.forEach((modal) => {
      const modalCloseHandler = () => {
        this.cleanup();
      };

      modal.addEventListener('hidden.bs.modal', modalCloseHandler);
      this.eventListeners.push({
        element: modal,
        type: 'hidden.bs.modal',
        handler: modalCloseHandler,
      });
    });
  }

  cleanup() {
    if (this.eventListeners && this.eventListeners.length > 0) {
      this.eventListeners.forEach((listener) => {
        listener.element.removeEventListener(listener.type, listener.handler);
      });
      this.eventListeners = [];
    }

    if (this.debounceTimeout) {
      clearTimeout(this.debounceTimeout);
      this.debounceTimeout = null;
    }

    this.isUpdating = false;
  }

  // eslint-disable-next-line max-lines-per-function
  handleTagChange(e) {
    if (!e.target.matches('input.user-tags')) return;

    e.preventDefault();
    const checkbox = e.target;
    const form = checkbox.closest('form');

    if (this.isUpdating) {
      checkbox.checked = !checkbox.checked;
      return;
    }

    const currentCheckedCount = document.querySelectorAll(
      `input.user-tags:checked:not([id="${checkbox.id}"])`,
    ).length;
    if (currentCheckedCount >= this.maxAllowedTags) {
      checkbox.checked = false;
      toast('شما حداکثر ۳ گزینه می‌توانید انتخاب کنید!', 'danger');
      return;
    }

    try {
      this.isUpdating = true;
      const parent = checkbox.parentElement;
      if (checkbox.checked) {
        parent.classList.add('checked');
      } else {
        parent.classList.remove('checked');
      }

      this.showLoadingState(checkbox);
      if (this.debounceTimeout) {
        clearTimeout(this.debounceTimeout);
      }

      this.debounceTimeout = setTimeout(() => {
        // eslint-disable-next-line no-undefined
        if (typeof $ !== 'undefined' && form.dispatchEvent === undefined) {
          $(form).trigger('submit');
        } else {
          const submitEvent = new Event('submit', {
            bubbles: true,
            cancelable: true,
          });
          form.dispatchEvent(submitEvent);
        }

        setTimeout(() => {
          this.hideLoadingState(checkbox);
          this.isUpdating = false;
          this.debounceTimeout = null;
        }, 1000);
      }, 300);
    } catch (error) {
      console.error('Error:', error);
      this.isUpdating = false;
      checkbox.checked = !checkbox.checked;

      const parent = checkbox.parentElement;
      if (checkbox.checked) {
        parent.classList.add('checked');
      } else {
        parent.classList.remove('checked');
      }

      toast('خطا در پردازش درخواست', 'danger');
      this.hideLoadingState(checkbox);
    }
  }

  showLoadingState(checkbox) {
    const element = checkbox.parentElement;
    const loadingIndicator = document.createElement('span');
    loadingIndicator.className =
      'tag-loading-indicator spinner-border spinner-border-sm secondary';
    element.appendChild(loadingIndicator);
    checkbox.classList.add('d-none');
  }

  hideLoadingState(checkbox) {
    const element = checkbox.parentElement;
    const loadingIndicator = element.querySelector('.tag-loading-indicator');
    if (loadingIndicator) {
      loadingIndicator.remove();
      checkbox.classList.remove('d-none');
    }
  }
}
function loadUserTags(data) {
  if (!data?.tag) return;

  unmountApp();

  const targetSelector = data.tag.data('target');
  const target = document.querySelector(targetSelector);

  if (target) {
    target.innerHTML =
      '<div class="d-flex h-100"><span class="spinner md m-auto text-center"></span></div>';
  }
}

function handleUserTagsLoaded(data) {
  if (!data || !data.tag) return;

  const targetSelector = data.tag.data('target');
  const target = document.querySelector(targetSelector);

  if (target && data.response) {
    target.innerHTML = data.response;
    initUserTags();
  }
}

const updateTags = (data) => {
  const html = data.response.result.tags
    .map(
      (tag) =>
        `<div class="board-badge bg-secondary-7 text-secondary-85">${tag.name_fa}</div>`,
    )
    .join('');

  $('.user-tags-container .tags').html(html);

  // Update the selectedIds parameter in the ajax button's URL
  const actionBtn = $('.action-btn[data-jsc="ajax-request"]');
  const ajaxData = actionBtn.data('ajax');
  if (ajaxData && ajaxData.route) {
    const url = new URL(ajaxData.route);
    const selectedIds = data.response.result.tags
      .map((tag) => tag.id)
      .join(',');
    url.searchParams.set('selectedIds', selectedIds);
    ajaxData.route = url.toString();
    actionBtn.attr('data-ajax', JSON.stringify(ajaxData));
  }
};

function initUserTags() {
  if (tagsManagerInstance) {
    tagsManagerInstance.cleanup();
  }

  tagsManagerInstance = new UserTagsManager();
  return tagsManagerInstance;
}

export default initUserTags;

window.userTagsLoading = loadUserTags;
window.afterLoadUserTags = handleUserTagsLoaded;
window.updateTags = updateTags;
