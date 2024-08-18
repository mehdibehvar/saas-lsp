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
