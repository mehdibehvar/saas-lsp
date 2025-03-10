import { TOAST_CONFIG } from '../../toast';
import { isNonEmptyString, isValidObject, sanitizeString } from '../common';
import { messages } from '../static-messages';
import { axiosInstance } from './http.interceptor';

// نمایش پیام موفقیت
const showSuccessMessage = (response, successMessage) => {
  try {
    const { type, duration, offset } = TOAST_CONFIG.SUCCESS;

    if (isNonEmptyString(successMessage)) {
      toast(successMessage, type, duration, '', offset);
      return;
    }

    const apiMessage = response?.data?.message;
    if (isNonEmptyString(apiMessage)) {
      toast(apiMessage, type, duration, '', offset);
    }
  } catch (error) {
    console.error('Error in showSuccessMessage:', error);
  }
};

// نمایش پیام خطا
const showErrorMessage = (error, errorMessage) => {
  try {
    const { type, duration, offset } = TOAST_CONFIG.ERROR;

    if (isNonEmptyString(errorMessage)) {
      toast(errorMessage, type, duration, '', offset);
      return;
    }

    let apiErrorMessage = error?.message;
    if (error.code === 'ERR_NETWORK') {
      apiErrorMessage = messages.ERR_NETWORK;
    }
    if (isNonEmptyString(apiErrorMessage)) {
      toast(apiErrorMessage, type, duration, '', offset);
    } else {
      const firstError = error?.errors?.[0];
      toast(
        firstError ? firstError : messages.SOMETHING_WENT_WRONG,
        type,
        duration,
        '',
        offset,
      );
    }
  } catch (error) {
    console.error('Error in showErrorMessage:', error);
    toast(
      messages.SOMETHING_WENT_WRONG,
      TOAST_CONFIG.ERROR.type,
      TOAST_CONFIG.ERROR.duration,
      '',
      TOAST_CONFIG.ERROR.offset,
    );
  }
};

// نمایش خطاهای فرم
const handleFormErrors = (errors, form) => {
  if (!form) {
    errors.forEach((err, index) => {
      toast(err.message, 'danger', 5000, 'top-left', (index + 1) * 70 + 40);
    });
    return;
  }
  try {
    if (!Array.isArray(errors)) return;
    errors.forEach((err, index) => {
      const fieldError = form.find(
        `input[name="${err.field}"], select[name="${err.field}"], textarea[name="${err.field}"]`,
      );
      const errorMessageElement = `<span class="error-field text-danger-85">${sanitizeString(err.message)}</span>`;

      if (fieldError.length > 0) {
        $(errorMessageElement).insertAfter($(fieldError).parent());
      } else {
        toast(err.message, 'danger', 5000, 'top-left', (index + 1) * 70 + 40);
      }
    });
  } catch (error) {
    console.error('Error in handleFormErrors:', error);
  }
};

// مدیریت پاسخ موفقیت‌آمیز
const handleResponse = (response, showMessage, successMessage) => {
  try {
    if (showMessage === true) {
      showSuccessMessage(response, successMessage);
    }
    return response?.data ?? {};
  } catch (error) {
    console.error('Error in handleResponse:', error);
    return {};
  }
};

// مدیریت خطاها
const handleError = (error, showMessage, errorMessage, form) => {
  try {
    if (showMessage === true) {
      showErrorMessage(error, errorMessage);
    }

    const errors = error?.errors;
    if (Array.isArray(errors) && showMessage === true) {
      handleFormErrors(errors, form);
    }

    return error;
  } catch (innerError) {
    console.error('Error in handleError:', innerError);
    return Promise.reject(error);
  }
};

// Validation function for request parameters
const validateRequestParams = (url, configs = {}, options = {}) => {
  if (!isNonEmptyString(url)) {
    throw new Error('URL is required and must be a non-empty string');
  }

  if (!isValidObject(configs)) {
    throw new Error('Configs must be an object');
  }

  if (!isValidObject(options)) {
    throw new Error('Options must be an object');
  }

  return {
    validatedConfigs: { ...configs },
    validatedOptions: {
      showMessage: Boolean(options.showMessage),
      successMessage: options.successMessage,
      errorMessage: options.errorMessage,
    },
  };
};

// متدهای درخواست
export const post = async (
  url,
  data,
  configs = {},
  options = { showMessage: true },
  form = null,
) => {
  try {
    const { validatedConfigs, validatedOptions } = validateRequestParams(
      url,
      configs,
      options,
    );
    const response = await axiosInstance.post(url, data, validatedConfigs);
    return handleResponse(
      response,
      validatedOptions.showMessage,
      validatedOptions.successMessage,
    );
  } catch (error) {
    return handleError(error, options.showMessage, options.errorMessage, form);
  }
};

export const get = async (
  url,
  configs = {},
  options = { showMessage: false },
  form = null,
) => {
  try {
    const { validatedConfigs, validatedOptions } = validateRequestParams(
      url,
      configs,
      options,
    );
    const response = await axiosInstance.get(url, validatedConfigs);
    return handleResponse(
      response,
      validatedOptions.showMessage,
      validatedOptions.successMessage,
    );
  } catch (error) {
    return handleError(error, options.showMessage, options.errorMessage, form);
  }
};

export const put = async (
  url,
  data,
  configs = {},
  options = { showMessage: true },
  form = null,
) => {
  try {
    const { validatedConfigs, validatedOptions } = validateRequestParams(
      url,
      configs,
      options,
    );
    const response = await axiosInstance.put(url, data, validatedConfigs);
    return handleResponse(
      response,
      validatedOptions.showMessage,
      validatedOptions.successMessage,
    );
  } catch (error) {
    return handleError(error, options.showMessage, options.errorMessage, form);
  }
};

export const del = async (
  url,
  configs = {},
  options = { showMessage: true },
  form = null,
) => {
  try {
    const { validatedConfigs, validatedOptions } = validateRequestParams(
      url,
      configs,
      options,
    );
    const response = await axiosInstance.delete(url, validatedConfigs);
    return handleResponse(
      response,
      validatedOptions.showMessage,
      validatedOptions.successMessage,
    );
  } catch (error) {
    return handleError(error, options.showMessage, options.errorMessage, form);
  }
};

export const request = async (method, url, data, configs) => {
  try {
    const response = await axiosInstance.request({
      url: url,
      method: method,
      data: data,
      ...configs,
    });
    const result = response;
    return result;
  } catch (error) {
    return error;
  }
};
