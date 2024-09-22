import { request } from './utilities/httpClient/httpClient';
import { messages } from './utilities/static-messages';
const handleAfterSuccess = (response, afterSuccessAction) => {
  if (response.message?.text) {
    toast(response.message.text);
  }
  switch (afterSuccessAction) {
    case 'refresh': {
      location.reload();
    }
    default:
      break;
  }
};
const handleError = (response) => {
  if (response.errors) {
    response.errors.forEach((err, index) => {
      toast(err.message, 'danger', 1500, 'top-left', index * 70 + 40);
    });
  } else {
    toast(response.message.text?response.message.text:messages.SOMETHING_WENT_WRONG,'danger');
  }
};
export const handleSubmitForm = async (form) => {
  const submitBtn = form.find('button:not([type=button]),[type=submit]');
  const url = form.attr('action');
  const afterSuccessAction = form.data('after-success');
  const method = form.attr('method');
  const payload = new FormData(form[0]);

  try {
    submitBtn.addClass('spinner-left');
      let headers = {};
      if (
          form.attr('enctype') === 'multipart/form-data' &&
          form.find('input[type="file"][upload="false"]').length > 0
      ) {
          headers = { 'Content-Type': 'multipart/form-data' };
      }
    const response = await request(method, url, payload, {headers: headers});

    if (response.status === 200) {
      handleAfterSuccess(response.data, afterSuccessAction);
      submitBtn.removeClass('spinner-left');
    } else {
      handleError(response);
      submitBtn.removeClass('spinner-left');
    }
  } catch (error) {
    console.error(error);
  }
};
