import { defineStore } from 'pinia';
import { ref } from 'vue';
import { get } from '../../utilities/httpClient/httpClient';
import { uploadApi } from '../../utilities/apiPath';
import { messages } from '../../utilities/static-messages';

export const useUploaderConfigStore = defineStore('uploaderConfig', () => {
  const allowedConfigs = ref(null);

  const getAllowedConfigs = async () => {
    try {
      const response = await get(uploadApi('core.media.api.admin.v3.media.allowed_configs'));
      if (response.status) {
        allowedConfigs.value = response.result;
      } else {
        vtoast.error(messages.SOMETHING_WENT_WRONG);
      }
      return response;
    } catch (error) {
      console.error('Error fetching uploader config:', error);
    }
  };


  return {
    allowedConfigs,
    getAllowedConfigs,
  };
});
