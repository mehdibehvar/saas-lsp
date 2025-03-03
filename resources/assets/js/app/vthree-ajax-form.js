import { cleanErrorFields } from './utilities/common';
import { request } from './utilities/httpClient/httpClient';
import { v3handleError } from './utilities/v3-errorHandler';
import { handleAfterSuccess } from './utilities/v3-successHandler';

export const handleSubmitForm = async (form) => {
  const submitBtn = form.find('button:not([type=button]),[type=submit]');
  const url = form.attr('action');
  const redirectRoutName = form.data('redirect-route-name');
  const afterSuccessAction = form.data('after-success');
  const method = form.attr('method');
  const payload = new FormData(form[0]);
  cleanErrorFields(form);
  try {
    submitBtn.addClass('spinner-left');
    let headers = {};
    if (
      form.attr('enctype') === 'multipart/form-data' &&
      form.find('input[type="file"][upload="false"]').length > 0
    ) {
      headers = { 'Content-Type': 'multipart/form-data' };
    }
    const response = await request(method, url, payload, { headers: headers });

    if (
      response.status === true ||
      response.success ||
      response.status === 200
    ) {
      handleAfterSuccess(response.data, afterSuccessAction,redirectRoutName);
      submitBtn.removeClass('spinner-left');
    } else {
      v3handleError(form, response);
      submitBtn.removeClass('spinner-left');
    }
  } catch (error) {
    console.error(error);
  }
};
