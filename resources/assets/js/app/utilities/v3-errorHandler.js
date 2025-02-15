import { sanitizeString } from './common';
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
const showErrorsInAlertBox = (error, index, form) => {
  const alertBox = form.find('.errors-alert-box .alert'); ///a div with alert class in div with errors-alert-box class
  alertBox.removeClass('d-none');
  if (error && alertBox.length > 0) {
    const errorMessageElement = `<span class="error-msg">${sanitizeString(error.message)}</span>`;
    alertBox.append(errorMessageElement);
  } else {
    toast(error.message, 'danger', 5000, 'top-left', index * 70 + 110); ///if there is no alert box, show error message in toast
  }
};
const errorMessageElement = (err) => {
  if (err.customError) {
    return err.customError;
  }

  return `<span class="error-field text-danger-85">${err.message}</span>`;
};

export const v3handleError = (form, response) => {
  if (response.errors) {
    if (response.message) {
      toast(response.message, 'danger', 5000, '', 40);
    } else {
      toast(response.errors[0].message, 'danger', 5000, '', 40);
    }
    response.errors.forEach((err, index) => {
      const fieldError = form.find(
        `input[name="${err.field}"], select[name="${err.field}"], textarea[name="${err.field}"],.${err.field}`,
      );
      if (fieldError.length > 0) {
        $(errorMessageElement(err)).insertAfter($(fieldError).parent());
      } else {
        showErrorsInAlertBox(err, index, form); ///if there is no field error, show error message in alert box
      }
    });
  } else if (response.data.customError) {
    console.log(response.data);
    $(errorMessageElement(response.data)).insertAfter($('.custom-error').parent());
  } else {
    toastErrorMessages(response);
  }
};
