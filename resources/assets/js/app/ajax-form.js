import { Utils } from './utils.js';
import { request } from './utilities/httpClient/httpClient.js';
import { checkVThree } from './utils/consts.js';
import { handleSubmitForm } from './vthree-ajax-form.js';

class AjaxForm {
  constructor(form) {
    this.form = form;
    this.afterSuccessAction = form.attr('data-after-success');
    this.onSuccessHandler = null;
    this.onErrorHandler = null;
  }

  async submit() {
    try {
      this.reset();
      await this.submitToServer();
    } catch (error) {
      console.error('An error occurred during submission:', error);
    }
  }

  reset() {}

  async submitToServer() {
    const formPayload = new FormData(this.form[0]);
    const submitBtn = this.form.find('button:not([type=button]),[type=submit]');

    try {
      const method = this.form.attr('method');
      const url = this.form.attr('action');
      let headers = {};
      if (
        this.form.attr('enctype') === 'multipart/form-data' &&
        this.form.find('input[type="file"][upload="false"]').length > 0
      ) {
        headers = { 'Content-Type': 'multipart/form-data' };
      }
      submitBtn.addClass('spinner-left');
      const response = await request(method, url, formPayload, {
        headers: headers,
      });

      if ((response.status && (response.status === true || response.status === 200)) || response?.data?.success === true) {
        this.onSuccessHandler(response);
        submitBtn.removeClass('spinner-left');
      } else {
        this.onErrorHandler(response);
        submitBtn.removeClass('spinner-left');
      }
    } catch (error) {
      console.log(error);
    }
  }

  onSuccess(callback) {
    this.onSuccessHandler = callback;
  }

  onError(callback) {
    this.onErrorHandler = callback;
  }

}

$(function () {
  // Form ajax
  $(document).on(
    'submit',
    '[data-jsc=ajax-form], [data-jsc=ajax-form-onChange]',
    function (e) {
      e.preventDefault();
      let form = $(this);
      if (
        form.data('after-success') === 'replace' &&
        form.attr('data-stable') !== 'true'
      ) {
        $(form.data('target')).css('opacity', 0.4);
      }
      if (checkVThree(form.attr('action'))) {
        handleSubmitForm(form)
      }else{
        let ajaxForm = new AjaxForm(form);
        Utils.handleAjaxForm(ajaxForm);
      }
    },
  );

  $(document).on('change', '[data-jsc=ajax-form-onChange]', function (e) {
    e.preventDefault();
    $(this).trigger('submit');
  });
  const onchangeFormCheckBox = $('[data-jsc=ajax-form-onChange]').find(
    'input[type="checkbox"]',
  );
  onchangeFormCheckBox.on('change', function () {
    const hiddenInputVal = this.checked == true ? 1 : 0;
    $(this)
      .prev('input[type="hidden"]:not([name="_token"]')
      .val(hiddenInputVal);
  });
});
