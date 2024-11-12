import { defineStore } from 'pinia';
import { ref } from 'vue';
import { get } from '../../utilities/httpClient/httpClient';
import { uploadApi } from '../../utilities/apiPath';
import { messages } from '../../utilities/static-messages';

export const useUploaderConfigStore = defineStore('uploaderConfig', () => {
  const allowedConfigs = ref(null);

  const toastResponseMsg = (res) => {
    if (res.errors) {
      res.errors.map((error) => {
        toast(error.message, 'danger');
      });
    } else {
      toast(
        res.message ? res.message : messages.SOMETHING_WENT_WRONG,
        'danger',
      );
    }
  };
  const getAllowedConfigs = async () => {
    try {
      const response = await get(
        uploadApi('core.media.api.admin.v3.media.allowed_configs'),
      );

      if (response.status === true) {
        allowedConfigs.value = response.result;
      } else {
        toastResponseMsg(response);
      }
    } catch (error) {
      toast(messages.TRY_AGAIN, 'danger');
      console.error('Error fetching uploader config:', error);
    }
  };

  return {
    allowedConfigs,
    getAllowedConfigs,
  };
});
