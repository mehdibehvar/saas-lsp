import JustValidate from 'just-validate';
import { createApp } from 'vue';


$(function () {
  let forms = $('form[data-jsc=ajax-form]');

  forms.each(function (index, form) {
    let validation = new JustValidate(form);

    if (form.elements['title']) {
      validation = validation.addField('input[name=title]', [
        {
          rule: 'required',
          errorMessage: 'نام پرسونا را وارد کنید.',
        },
        {
          rule: 'maxLength',
          value: 250,
          errorMessage: 'نام بسیار طولانی است.',
        },
      ]);
    }

    if (form.elements['file']) {
      validation = validation.addField('input[name=file]', [
        {
          rule: 'required',
          errorMessage: 'test',
        },
        {
          rule: 'files',
          value: {
            files: {
              types: [
                'image/jpeg',
                'image/svg+xml',
                'image/png',
                'image/webp',
                'image/gif',
                'application/pdf',
                'application/octet-stream',
                'application/zip',
              ],
            },
          },
          errorMessage: 'فرمت فایل معتبر نمی باشد.',
        },
        {
          rule: 'files',
          value: {
            files: {
              // Bytes => 1000B == 1KB
              maxSize: 1024 * 1000,
              minSize: 1 * 1000,
            },
          },
          errorMessage: 'اندازه فایل حداکثر می توانید 100KB باشد.',
        },
      ]);
    }
  });
});
$(function(){
  let mountedFlag = false;
  const mountApp = (id) => {
    const vueAppContainer = document.getElementById('second-app');
    const secondApp = createApp(Invoice,{id:id});
   console.log(mountedFlag);
   
    if(mountedFlag===false){
      console.log(vueAppContainer);
      secondApp.mount(vueAppContainer);
      mountedFlag = true;
    }
  };
  const invoicetab = $('#invoice-tab');
  const invoicetabcontent = $('#invoice-tab-content');
  invoicetab.on('click',()=> mountApp("123"));
})

