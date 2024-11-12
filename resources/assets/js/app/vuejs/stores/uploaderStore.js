import { defineStore } from 'pinia';
import { ref } from 'vue';
import { get } from '../../utilities/httpClient/httpClient';
import { uploadApi } from '../../utilities/apiPath';
import { messages } from '../../utilities/static-messages';

export const useUploaderConfigStore = defineStore('uploaderConfig', () => {
  const allowedConfigs = ref({});

  const toastResponseMsg = (res) => {
    const messagesToDisplay = res.errors?.map((error) => error.message) || [
      res.message || messages.SOMETHING_WENT_WRONG,
    ];
    messagesToDisplay.forEach((msg) => toast(msg, 'danger'));
  };

  const getAllowedConfigs = async () => {
    try {
      const response = await get(
        uploadApi('core.media.api.admin.v3.media.allowed_configs'),
      );
      response.status
        ? (allowedConfigs.value = response.result)
        : toastResponseMsg(response);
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
