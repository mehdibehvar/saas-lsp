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
  return str.trim().replace(/[<>]/g, ''); // Basic XSS prevention
};
