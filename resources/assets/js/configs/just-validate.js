import JustValidate from 'just-validate';
const MAX_FILE_SIZE=30;
export const SupportedFileTypes = [
  'image/jpeg',
  'image/svg+xml',
  'image/png',
  'image/webp',
  'image/gif',
  'application/pdf',
  'application/epub+zip',
  'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
  'application/msword',
  'application/vnd.ms-powerpoint',
  'application/vnd.ms-excel',
  'application/msexcel',
  'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
  'text/csv',
  'application/octet-stream',
  'application/zip',
  'video/mp4',
];
const validateForm = (form,validation) => {
  if (form.elements['title']) {
    validation.addField('input[name=title]', [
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
    validation.addField('input[name=file]', [
      {
        rule: 'files',
        value: {
          files: {
            types: SupportedFileTypes,
          },
        },
        errorMessage: 'فرمت فایل معتبر نمی باشد.',
      },
      {
        rule: 'files',
        value: {
          files: {
            // Bytes => 1000B == 1KB
            maxSize: 1048576 * MAX_FILE_SIZE, //30MB
          },
        },
        errorMessage: `اندازه فایل حداکثر می توانید ${MAX_FILE_SIZE} مگابایت باشد.`,
      },
    ]);
  }
};

$(function () {
  let fileForm = $('#file-manager-form')[0];
  
  if (fileForm && fileForm.getAttribute('data-jsc') !== 'ajax-form') {
    const FileManagerValidation = new JustValidate('#file-manager-form');
    validateForm(fileForm, FileManagerValidation);
  }

  let forms = $('form[data-jsc=ajax-form]');

  forms.each(function (index, form) {
    let validation = new JustValidate(form);
    validateForm(form, validation);
  });
});
