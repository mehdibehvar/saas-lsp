import { Utils } from './utils';
import { unmountApp } from './vuejs/themes/second-vue-app';

$(function () {
  $(document).on('click', 'body', function (e) {
    Utils.closeAllDropdown();

    // stable
    if ($(e.target).is('.modal')) {
      unmountApp();
      Utils.closeNotStableModals();
    }
  });

  $(document).on('click', '[data-jsc=dropdown], .dropdown', function (e) {
    e.stopPropagation();

    $(this).toggleClass('show');
  });
});
