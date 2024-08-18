import { generateRandomString } from './randoms';

$(function () {
  $(document).on('click', '.reload-coupon-code', function () {
    $(this)
      .parent()
      .parent()
      .find('input[name=label]')
      .val(generateRandomString(8));
  });
});
