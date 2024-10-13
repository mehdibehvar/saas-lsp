export const toastSuccessMessage = (response) => {
  if (response.message) {
    toast(response.message);
  }
};

export const handleAfterSuccess = (response, afterSuccessAction) => {
  toastSuccessMessage(response);
  switch (afterSuccessAction) {
    case 'refresh': {
      location.reload();
    }
    default:
      break;
  }
};
