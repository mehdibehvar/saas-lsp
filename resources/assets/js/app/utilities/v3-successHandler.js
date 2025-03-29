import { route } from 'ziggy-js';
import { handleClosure } from '../utils/helpers';

export const toastSuccessMessage = (response) => {
  if (response.message) {
    toast(response.message);
  }
};

export const handleAfterSuccess = (response, form, redirectRoutName) => {
  toastSuccessMessage(response);
  const afterSuccessAction = form.data('after-success');

  switch (afterSuccessAction) {
    case 'closure':
      handleClosure(form, response);
      break;
    case 'refresh': {
      location.reload();
      break;
    }
    case 'redirect': {
      if (response.result.id && redirectRoutName) {
        window.location.href = route(redirectRoutName, {
          identifier: response.result.id,
        });
      } else {
        location.reload();
      }
      break;
    }
    default:
      break;
  }
};
