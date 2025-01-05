import { Utils } from './utils';

$(function () {
  $(document).on('click', 'body', function (e) {
    Utils.closeAllDropdown();
  });

  $(document).on('click', '[data-jsc=dropdown], .dropdown', function (e) {
    e.stopPropagation();

    $(this).toggleClass('show');
  });
});
