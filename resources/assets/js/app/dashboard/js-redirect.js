export const  initJsRedirect = () => {
  const jsRedirect = $('.js-redirect');
  if (jsRedirect.length === 0) {    
    return;
  }
  jsRedirect.on('click', function (e) {
    e.preventDefault();
    window.location = $(this).data('link');
  });
};
