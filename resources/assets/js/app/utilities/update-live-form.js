import { publicApi } from './apiPath.js';
import { request } from './httpClient/httpClient';
import { endLoading, startLoading } from './loading.js';
import { toastErrorMessages } from './v3-errorHandler.js';

$(function () {
  const updateTarget = $('.update-target');
  const targetParent = updateTarget.parent();
  const updateTasksNumber = async (tag, url, method) => {
    const json = formDataToJson(tag);

    startLoading(targetParent, 'spinner-right');
    updateTarget.hide();
    const response = await request(method, url, json);
    if (response.status === true || response.success || response.status === 200) {
      endLoading(targetParent, 'spinner-right');
      updateTarget.show();
      $('.tasks-number').text(response.data.result.count);
    } else {
      endLoading(targetParent, 'spinner-right');
      updateTarget.show();
      toastErrorMessages(response);
    }
  };
  const triggerUpdate = (element) => {
    updateTasksNumber(element.closest('form'), publicApi.GETTASKSNUMBER, 'post');
  };
  $(
    '.update-live-form input:not([exclude="true"]), .update-live-form select:not([exclude="true"])',
  ).on('change', function (event) {
    triggerUpdate(event.target);
  });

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

  $('.update-live-form .datepicker').each(function () {
    observeGDateChange(this);
  });

  function update(data, keys, value) {
    if (keys.length === 0) return value;

    let key = keys.shift();

    if (key === undefined || key === '') {
      data = data || [];
      key = data.length;
    } else if (!isNaN(key)) {
      key = +key;
      data = data || [];
    } else {
      data = data || {};
    }

    data[key] = update(data[key], keys, value);
    return data;
  }

  function formDataToJson(form) {
    return Array.from(new FormData(form).entries()).reduce(
      (data, [field, value]) => {
        let [_, prefix, keys] = field.match(/^([^\[]+)((?:\[[^\]]*\])*)/);

        if (keys) {
          keys = Array.from(keys.matchAll(/\[([^\]]*)\]/g), (m) => m[1]);
          value = update(data[prefix], keys, value);
        }
        data[prefix] = value;
        return data;
      },
      {},
    );
  }
});
