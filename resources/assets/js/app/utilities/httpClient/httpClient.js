import { toastErrorMessages } from '../v3-errorHandler';
import { toastSuccessMessage } from '../v3-successHandler';
import { axiosInstance } from './http.interceptor';
const handleResponse = (response, showMessage, successMessage) => {
  if (showMessage===true) {
    if (successMessage) {
      toast(successMessage,'success',5000,'',40);
    } else if (response.data.status === true) {
      toastSuccessMessage(response.data);
    }
  }
  return response.data;
};

const handleError = (error, showMessage, errorMessage) => {
  if (showMessage===true) {
    if (errorMessage) {
      toast(errorMessage,'danger',5000,'',40);
    }
    toastErrorMessages(error);
  }
  return error;
};

export const post = async (url, data, configs={},options = { showMessage: true }) => {
  try {
    const response = await axiosInstance.post(url, data, configs);
    return handleResponse(response, options.showMessage, options.successMessage);
  } catch (error) {
      return handleError(error, options.showMessage, options.errorMessage);
  }
};

export const get = async (url, data,  configs={},options = { showMessage:false }) => {
  try {
    const response = await axiosInstance.get(url, data, configs);
    return handleResponse(response, options.showMessage, options.successMessage);
  } catch (error) {
    return handleError(error, options.showMessage, options.errorMessage);
  }
};

export const put = async (url, data, configs={},options = { showMessage: true }) => {
  try {
    const response = await axiosInstance.put(url, data, configs);
    return handleResponse(response, options.showMessage, options.successMessage);
  } catch (error) {
    return handleError(error, options.showMessage, options.errorMessage);
  }
};

export const del = async (url, data,  configs={},options = { showMessage: true }) => {
  try {
    const response = await axiosInstance.delete(url, data, configs);
    return handleResponse(response, options.showMessage, options.successMessage);
  } catch (error) {
    return handleError(error, options.showMessage, options.errorMessage);
  }
};

export const request = async (method, url, data, configs, options = { showMessage: true }) => {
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
