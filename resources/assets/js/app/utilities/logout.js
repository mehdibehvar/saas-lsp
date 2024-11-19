import { get } from './httpClient/httpClient';
import { authApi } from './apiPath';
import { checkLogin } from './check-login';
export function deleteTokenCookies() {
  // Get all cookies
  var cookies = document.cookie.split(';');
  for (var i = 0; i < cookies.length; i++) {
    var cookie = cookies[i].trim();
    var eqPos = cookie.indexOf('=');
    var name = eqPos > -1 ? cookie.substr(0, eqPos) : cookie;

    if (name === 'token') {
      // Delete the cookie from current domain
      document.cookie = name + '=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/';

      // Delete the cookie from all subdomains
      var domainParts = window.location.hostname.split('.');
      while (domainParts.length > 0) {
        var domain = domainParts.join('.');
        document.cookie =
          name +
          '=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/;domain=.' +
          domain;
        document.cookie =
          name +
          '=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/;domain=' +
          domain; // Without leading dot
        domainParts.shift();
      }
    }
  }
}

export const handleLogout = () => {
    const logoutBtn = $('.logout_btn');
    logoutBtn.on('click', async function (e) {
        try {
          const response = await get(authApi.LOGOUT);
          if (response.status) {
            deleteTokenCookies();
            checkLogin.setIsLogin(false);
            window.location.href = '/login';
          } else if (response.response.status === 403) {
            deleteTokenCookies();
          } else {
            toast('خطایی رخ داده', 'danger');
          }
        } catch (error) {
          console.log(error);
        }
      });
}
