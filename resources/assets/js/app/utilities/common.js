export const formatSizeUnits = (bytes) => {
  if (bytes >= 1073741824) {
    bytes = `${(bytes / 1073741824).toFixed(2)} گیگابایت`;
  } else if (bytes >= 1048576) {
    bytes = `${(bytes / 1048576).toFixed(2)} مگابایت`;
  } else if (bytes >= 1024) {
    bytes = `${(bytes / 1024).toFixed(2)} کیلوبایت`;
  } else if (bytes > 1) {
    bytes = `${bytes} bytes`;
  } else if (bytes == 1) {
    bytes = `${bytes} byte`;
  } else {
    bytes = '0 bytes';
  }
  return bytes;
};

export const generateRandomString = () => {
  const characters =
    'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
  let randomString = '';

  for (let i = 0; i < 32; i++) {
    const randomIndex = Math.floor(Math.random() * characters.length);
    randomString += characters.charAt(randomIndex);
  }

  return randomString;
};

export const secondsToTimeFormat = (time) => {
  const seconds = Math.floor(time);
  const pad = (num) => String(num).padStart(2, '0');
  const hours = Math.floor(seconds / 3600);
  const minutes = Math.floor((seconds % 3600) / 60);
  const remainingSeconds = seconds % 60;

  return `${pad(hours)}:${pad(minutes)}:${pad(remainingSeconds)}`;
};

export const pointSlider = () => {
  const pointValue = $('.point-value');
  if (pointValue.length > 0) {
    const output = pointValue.find('.output');
    const pointSlider = pointValue.next('.point-slider');
    pointSlider.on('input', function (e) {
      output.text(e.target.value);
    });
  }
};

// Utility functions
export const isValidObject = (obj) =>
  obj && typeof obj === 'object' && !Array.isArray(obj);
export const isNonEmptyString = (str) =>
  typeof str === 'string' && str.trim().length > 0;
export const sanitizeString = (str) => {
  if (!isNonEmptyString(str)) return '';
  // Allow br, span, p tags but remove all other tags
  return str.trim().replace(/<(?!\/?(br|span|p)(?=>|\s.*>))\/?[^>]*>/gi, '');
};

export const createUrl = (baseUrl, constPart, varPart) => {
  // Ensure all parts are strings
  baseUrl = baseUrl || '';
  constPart = constPart || '';
  varPart = varPart || '';

  // Remove trailing slash from baseUrl if it exists
  if (baseUrl.endsWith('/')) {
    baseUrl = baseUrl.slice(0, -1);
  }

  // Normalize constPart by removing leading/trailing slashes
  constPart = constPart.replace(/^\/|\/$/g, '');

  // Remove leading slash from varPart
  varPart = varPart.replace(/^\//, '');

  // Construct the final URL
  let finalUrl = baseUrl;
  if (constPart) {
    finalUrl += `/${constPart}`;
  }
  if (varPart) {
    finalUrl += `/${varPart}`;
  }

  return finalUrl;
};

export const createClientUrl = (constPart, varPart) => {
  const clientUrl = import.meta.env.CLIENT_URL || '';
  return createUrl(clientUrl, constPart, varPart);
};

export const cleanErrorFields = (form) => {
  form.find('.error-field').each(function () {
    const errorField = $(this);
    errorField.remove();
  });
  const alertBox = form.find('.errors-alert-box');
  alertBox.find('.errors-alert').empty();
  alertBox.find('.errors-alert').addClass('d-none');
  alertBox.find('.custom-error').remove();
};

export const isHtmlString = (str) => {
  const doc = document.createElement('div');
  doc.innerHTML = str.trim();

  return Array.from(doc.childNodes).some((node) => node.nodeType === 1);
};
