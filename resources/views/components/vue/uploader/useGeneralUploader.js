/* eslint-disable max-lines-per-function */
import { ref } from 'vue';
import videoImgUrl from '@assets/img/defaults/mp4.png';
import thumbnailUrl from '@assets/img/thumbnail.png';
import { get } from '@assets/js/app/utilities/httpClient/httpClient';
import { useToast } from 'vue-toastification';
import { uploadApi } from '../../../../assets/js/app/utilities/apiPath';
import { messages } from '../../../../assets/js/app/utilities/static-messages';
import { useUploaderConfigStore } from '../../../../assets/js/app/vuejs/stores/uploaderStore';
export default function useGeneralUploader(
  entityType,
  entityId,
  collectionName,
) {
  const previewUrl = ref('');
  const preViewLoading = ref(true);
  const uploadedFile = ref({});
  const uploaderConfig = ref({});
  const validation = ref([]);
  const currentItemsId = ref([]);
  const vtoast = useToast();
  const params = ref({});
  const fileSizes = ref({});
  const { allowedConfigs } = useUploaderConfigStore();
  const isImage = (file) => {
    return file.type.startsWith('image');
  };

  const isVideo = (file) => {
    return file.type.startsWith('video');
  };

  const setPreviewUrl = (file) => {
    previewUrl.value = isImage(file)
      ? URL.createObjectURL(file)
      : isVideo(file)
        ? videoImgUrl
        : thumbnailUrl;
  };
  const fetchUploadedFile = async () => {
    try {
      preViewLoading.value = true;
      if (collectionName) {
        params.value = {
          entityType: entityType,
          entityId: entityId,
          _query: {
            collection_name: collectionName,
          },
        };
      } else {
        params.value = {
          entityType: entityType,
          entityId: entityId,
        };
      }
      const response = await get(
        uploadApi('core.media.api.admin.v3.media.index', params.value),
      );
      if (response.status) {
        uploadedFile.value = response.result[0];
        preViewLoading.value = false;
      } else {
        vtoast.error(response.message.text || 'خطایی رخ داده است');
        preViewLoading.value = false;
      }
    } catch (error) {
      console.log(error);
    }
  };

  const checkIsInCurrent = (id) => {
    return currentItemsId.value.includes(id) ? true : false;
  };

  const setValidation = (collectionName) => {
    validation.value = uploaderConfig.value.mime_types[collectionName];
  };

  const checkFileSize = (maxFileSize, fileSize) => {
    if (maxFileSize && fileSize > maxFileSize) {
      toast(`فایل باید حداکثر ${maxFileSize}MB باشد`, 'danger');
      return false;
    }
    return true;
  };
  const toastResponseMsg = (res) => {
    res.errors &&
      res.errors.map((error) => {
        vtoast.error(error.message);
      });

    vtoast.error(res.message ? res.message : messages.SOMETHING_WENT_WRONG);
  };
  const setUploaderConfig = () => {
    if (allowedConfigs) {
      uploaderConfig.value = allowedConfigs;
      fileSizes.value = uploaderConfig.value.file_sizes;
      if (collectionName) {
        setValidation(collectionName);
      }
    }
  };
  setUploaderConfig();
  return {
    currentItemsId,
    previewUrl,
    uploadedFile,
    validation,
    preViewLoading,
    fileSizes,
    checkIsInCurrent,
    setPreviewUrl,
    setValidation,
    fetchUploadedFile,
    checkFileSize,
    toastResponseMsg,
  };
}
export const emitStartUploadingFile = (element) => {
  try {
    element.dispatchEvent(
      new CustomEvent('startupload', {
        detail: {
          isStart: true,
        },
      }),
    );
  } catch (error) {
    console.log(error);
  }
};
export const emitUploadedFile = (element, formData, media) => {
  try {
    element.dispatchEvent(
      new CustomEvent('uploaded', {
        detail: {
          formData: formData,
          media: media,
        },
      }),
    );
  } catch (error) {}
};
export const emitEndUploadingFile = (element) => {
  try {
    element.dispatchEvent(
      new CustomEvent('endupload', {
        detail: {
          isEnd: true,
        },
      }),
    );
  } catch (error) {
    console.log(error);
  }
};

// change only the image src due to high commonly usage only for image SRCs
export const setTargetElementImg = (targetElement, result) => {
  if (!targetElement) return;
  if (targetElement.hasAttribute('src')) {
    targetElement.src = result.url;
  } else {
    targetElement.style.backgroundImage = `url(${result.url})`;
    targetElement.style.width = '100%';
    targetElement.style.height = result.dimension.height;
  }
};
export const handleTargetElmLoading = (targetElement) => {
  if (!targetElement) return;
  if (targetElement.hasAttribute('src')) {
    targetElement.src = '';
    targetElement.parentElement.classList.add('spinner-center');
  } else {
    targetElement.style.backgroundImage = "url('')";
    targetElement.classList.add('spinner-center');
  }
};
export const handleRemoveTargetElmLoading = (targetElement) => {
  if (!targetElement) return;
  if (targetElement.hasAttribute('src')) {
    targetElement.parentElement.classList.remove('spinner-center');
  } else {
    targetElement.classList.remove('spinner-center');
  }
};
