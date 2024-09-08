import { request } from './utilities/httpClient/httpClient';
const handleAfterSuccess=(response, afterSuccessAction)=>{
    toast(response.message.text);
    switch (afterSuccessAction) {
        case 'refresh':{
            location.reload()
        };
        case 'append':{

        };
        default:
            break;
    }
}
const handleError = (response) => {
    response.errors.forEach((err,index) => {
        toast(err.message,'danger',1000,'top-left',index * 70 + 40);
    });
  };
export const handleSubmitForm = async (form) => {
  const url = form.attr('action');
  const afterSuccessAction = form.data('after-success');
  const method = form.attr('method');
  const payload = new FormData(form[0]);


  try {
    const response = await request(method, url, payload, {});
    
    if (response.status===200) {
      handleAfterSuccess(response.data,afterSuccessAction);
    } else {
      handleError(response);
    }
  } catch (error) {
    console.error(error);
  }
};
