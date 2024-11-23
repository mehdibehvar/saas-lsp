import { publicApi } from './apiPath.js';
import { request } from './httpClient/httpClient';
import { endLoading, startLoading } from './loading.js';
import { toastErrorMessages } from './v3-errorHandler.js';

$(function () {
  const updateTasksNumber = async (tag, url, method) => {
    const tagCount = tag.querySelector('.tasks-number')
    const tagParent = tagCount.parentElement

    const json = formDataToJson(tag);

    tag.querySelector('button').disabled = false
    startLoading(tagParent, 'spinner-right');
    tagCount.style.display = 'none';
    const response = await request(method, url, json);
    if (response.status === true || response.success || response.status === 200) {
      endLoading(tagParent, 'spinner-right');
      tagCount.style.display = 'inline-block';
      tagCount.textContent = response.data.result.count
      if (response.data.result.count === 0) {
        tag.querySelector('button').disabled = true
      }
    } else {
      endLoading(tagParent, 'spinner-right');
      tagCount.style.display = 'inline-block';
      toastErrorMessages(response);
    }
  };
  const triggerUpdate = (element) => {
    updateTasksNumber(element.closest('form'), publicApi.GETTASKSNUMBER, 'post');
  };
  $('.update-live-form button').prop('disabled', true)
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
