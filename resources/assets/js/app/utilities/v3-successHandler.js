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
    case 'redirect': {
     console.log(response);
     if (response.result.redirect) {
      window.location.href = response.result.back_url
     } else {
      location.reload();
     }
     
    }
    default:
      break;
  }
};
