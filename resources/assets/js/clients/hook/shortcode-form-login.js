import { setCookie } from '../../app/cookie';
$(function () {
  let date = new Date();
  setCookie(
    'from_hook',
    $('#hook-login-form').data('cookie-value'),
    date.setDate(date.getDate() + 1),
    '/',
  );
});
