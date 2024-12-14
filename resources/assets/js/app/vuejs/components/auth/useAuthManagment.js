// useAuth.js
import { post, put } from '../../../utilities/httpClient/httpClient.js';
import Cookies from 'js-cookie';
import { endLoading, startLoading } from '../../../utilities/loading.js';
import { authApi } from '../../../utilities/apiPath.js';
import { lspDomain } from './useAuth.js';
import { useAuthStore } from '../../stores/authStore.js';
import { deleteTokenCookies } from '../../../utilities/logout.js';
import fingerprintUtility from '../../../utilities/fingerprint.js';
import { toastErrorMessages } from '../../../utilities/v3-errorHandler.js';
import { toastSuccessMessage } from '../../../utilities/v3-successHandler.js';
export const useAuthManagment = (submitBtnRef, goToCard) => {
  const { expireAt } = useAuthStore();
  const authRequest = async (method, url, data, btnRef, actions) => {
    try {
      startLoading(btnRef.value);
      let response;
      if (method === 'post') {
        response = await post(url, data);
      } else if (method === 'put') {
        response = await put(url, data);
      } else {
        throw new Error(`Unsupported method: ${method}`);
      }

      if (response.status === true) {
        const { auth } = response.result;
        deleteTokenCookies();
        Cookies.set('token', auth.token, {
          expires: expireAt,
          domain: lspDomain,
        });

        endLoading(btnRef.value);
        toastSuccessMessage(response);
        Cookies.remove('currentCard');
        Cookies.remove('uniqueKey');

        const redirectPath = response.result.redirect_path;
        window.location.href = `${redirectPath}`;
      } else {
        endLoading(btnRef.value);
        toastErrorMessages(response);
        response.errors?.forEach((error) => {
          actions.setFieldError(error.field, error.message);
        });
      }
    } catch (error) {
      console.error(error);
      endLoading(btnRef.value);
    }
  };
  const handleSubmitWithData = async (values, actions) => {
    const fingerprint = await fingerprintUtility.getFingerprint();

    const data = {
      password: values.password,
      unique_key: values.uniqueKey,
      auth_type: 'password',
      fingerprint: fingerprint,
    };
    authRequest('post', authApi.AUTH, data, submitBtnRef, actions);
  };
  const sendToken = async (values, btnRef) => {
    const unique_key = values.uniqueKey;
    try {
      startLoading(btnRef);
      const response = await post(authApi.SENDTOKEN, { unique_key });
      if (response.status === true) {
        endLoading(btnRef);
        toastSuccessMessage(response);
        if (values.retrivePass) {
          goToCard('retrive_card', unique_key);
        } else {
          goToCard('otpCard', unique_key);
        }
      } else {
        endLoading(btnRef);
        toastErrorMessages(response);
      }
      return response;
    } catch (error) {
      console.log(error);
    }
  };
  return {
    handleSubmitWithData,
    sendToken,
    goToCard,
    authRequest,
  };
};
