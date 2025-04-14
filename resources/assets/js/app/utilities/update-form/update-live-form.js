import { publicApi } from '../apiPath.js';
import { formDataToJson, handleRequest } from './useUpdateLiveForm.js';

const updateTasksNumber = async (tag, url, method) => {
  const tagCount = tag.querySelector('.counts-number');
  const tagParent = tagCount.parentElement;
  const json = formDataToJson(tag);
  tagCount.style.display = 'none';
  await handleRequest(tag, url, method, json, tagParent, tagCount);
};
const triggerUpdate = (element) => {
  let form = element.closest('form');
  updateTasksNumber(element.closest('form'), $(form).data('actionCount'), 'post');
};

const observeGDateChange = (element) => {
  const observer = new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
      if (
        mutation.type === 'attributes' &&
        mutation.attributeName === 'data-gdate'
      ) {
        triggerUpdate(element);
      }
    });
  });

  observer.observe(element, { attributes: true });
};

export const initUpdateLiveForm = () => {
  $('.update-live-form .get-output-btn').prop('disabled', true);
  $(
    '.update-live-form input:not([exclude="true"]), .update-live-form select:not([exclude="true"])',
  ).on('change', function (event) {
    triggerUpdate(event.target);
  });
  $(
      '.update-live-form input:not([exclude="true"])',
  ).on('input', function (event) {
    triggerUpdate(event.target);
  });
  $('.update-live-form .datepicker').each(function () {
    observeGDateChange(this);
  });
};
