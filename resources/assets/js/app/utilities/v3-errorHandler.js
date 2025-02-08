import { messages } from './static-messages';

export const toastErrorMessages = (response) => {  
  if (response.errors && response.errors.length > 0) {
    response.errors.forEach((err, index) => {
      toast(err.message, 'danger', 5000, 'top-left', index * 70 + 40);
    });
  } else {
    toast(
      response.message ? response.message : messages.SOMETHING_WENT_WRONG,
      'danger',
    );
  }
};
export const v3handleError = (form, response) => {
  if (response.errors) {
    if (response.message) {
      toast(response.message,'danger', 5000, '', 40)
    } else {
      toast(response.errors[0].message,'danger', 5000, '', 40);
    }
    response.errors.forEach((err, index) => {
      const fieldError = form.find(
        `input[name="${err.field}"], select[name="${err.field}"], textarea[name="${err.field}"]`,
      );
      const errorMessageElement = `<span class="error-field text-danger-85">${err.message}</span>`;
      if (fieldError.length > 0) {
        $(errorMessageElement).insertAfter($(fieldError).parent());
      } else {
        toast(err.message, 'danger', 5000, 'top-left', index * 70 + 40);
      }
    });
  } else {
    toastErrorMessages(response);
  }
};
