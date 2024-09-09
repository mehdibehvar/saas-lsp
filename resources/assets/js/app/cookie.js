export const setCookie = (name, value, expire, path) => {
  document.cookie =
    name +
    '=' +
    value +
    ';expires=' +
    new Date(expire).toUTCString() +
    ';path=' +
    path;
};

export const getCookie = (name) => {
    let cookie = document.cookie;
    let cookieArray = cookie.split("; ");
    for (let i = 0; i < cookieArray.length; i++) {
        let key = cookieArray[i].split("=");
        if (key[0] === name) {
            return key[1];
        }
    }
    return "";
}
