import { request } from '../httpClient/httpClient.js';
import { endLoading, startLoading } from '../loading.js';
import { toastErrorMessages } from '../v3-errorHandler.js';
  const  update=(data, keys, value) => {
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
  
  export const formDataToJson = (form) => {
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


  export const handleRequest = async (tag, url, method,json,tagParent,tagCount) => {
    startLoading(tagParent, 'spinner-right');
    const response = await request(method, url, json);
    if (response.status === true || response.success || response.status === 200) {
      endLoading(tagParent, 'spinner-right');
      tagCount.style.display = 'inline-block';
      tagCount.textContent = response.data.result.count;
      if (response.data.result.count === 0) {
        tag.querySelector('button').disabled = true;
      }
    } else {
      endLoading(tagParent, 'spinner-right');
      tagCount.style.display = 'inline-block';
      toastErrorMessages(response);
    }
  };
  
