import { sanitizeString, isHtmlString } from './common';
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
  const alertBox = form.find('.errors-alert-box');
  const errorBox = alertBox.find('.errors-alert');

  if (error && alertBox.length > 0) {
    const errorMessage = `<span class="error-msg">${sanitizeString(error.message)}</span>`;

    if (error.customError) {
      if (isHtmlString(error.customError)) {
        alertBox.html((errorBox[0]?.outerHTML ?? '') + error.customError);
      } else {
        alertBox
          .find('.errors-alert')
          .removeClass('d-none')
          .html(
            `<span class="error-msg">
              ${sanitizeString(error.customError)}
            </span>`,
          );
      }
    } else {
      alertBox.find('.errors-alert').removeClass('d-none').html(errorMessage);
    }
  } else {
    toast(error.message, 'danger', 5000, 'top-left', index * 70 + 110);
  }
};

const errorMessageElement = (err) => {
  return `<span class="error-field text-danger-85">${err.message}</span>`;
};
const getFieldError=(form, err) =>{
  const errorFieldSelector = `.error-msg-container [name="${err.field}"]`;
  const inputFieldSelectors = `input[name="${err.field}"], select[name="${err.field}"], textarea[name="${err.field}"]`;

  return form.find(errorFieldSelector).length > 0
      ? form.find(errorFieldSelector)
      : form.find(inputFieldSelectors).first();
}

export const v3handleError = (form, response) => {
  if (response.errors) {
    if (response.message) {
      toast(response.message, 'danger', 5000, '', 40);
    } else {
      toast(response.errors[0].message, 'danger', 5000, '', 40);
    }
    response.errors.forEach((err, index) => {
      
      const fieldError = getFieldError(form, err);

      if (fieldError.length > 0) {
        $(errorMessageElement(err)).insertAfter($(fieldError).parent());
      } else {
        showErrorsInAlertBox(err, index, form); ///if there is no field error, show error message in alert box
      }
    });
  } else if (response.data?.customError) {
    showErrorsInAlertBox(response.data, 0, form);
  } else {
    toastErrorMessages(response);
  }
};
