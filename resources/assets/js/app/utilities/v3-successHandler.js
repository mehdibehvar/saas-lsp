import { route } from 'ziggy-js';

export const toastSuccessMessage = (response) => {
  if (response.message) {
    toast(response.message);
  }
};

export const handleAfterSuccess = (
  response,
  afterSuccessAction,
  redirectRoutName,
) => {
  toastSuccessMessage(response);

  switch (afterSuccessAction) {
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
