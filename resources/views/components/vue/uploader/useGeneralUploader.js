import { ref } from 'vue';
import videoImgUrl from '@assets/img/media-sample/mp4.png';
import thumbnailUrl from '@assets/img/thumbnail.png';
import { get } from '@assets/js/app/utilities/httpClient/httpClient';
import { useToast } from 'vue-toastification';
import { uploadApi } from '../../../../assets/js/app/utilities/apiPath';
import { messages } from '../../../../assets/js/app/utilities/static-messages';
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

  const getUploaderConfig = async () => {
    try {
      const response = await get(
        uploadApi('core.media.api.admin.v3.media.allowed_configs'),
      );
      if (response.status) {
        uploaderConfig.value = response.result;
        fileSizes.value = uploaderConfig.value.file_sizes;
        if (collectionName) {
          setValidation(collectionName);
        }
      } else {
        vtoast.error(messages.SOMETHING_WENT_WRONG);
      }
      return response;
    } catch (error) {
      console.log(error);
    }
  };
  const checkFileSize = (maxFileSize, fileSize) => {
    if (maxFileSize && fileSize > maxFileSize) {
      vtoast.error(`فایل باید حداکثر ${maxFileSize}MB باشد`);
      return false;
    }
    return true;
  };
  const toastResponseMsg = (res) => {
    res.errors &&
      res.errors.map((error) => {
        vtoast.error(error.message);
      });

    vtoast.error(
      res.message.text ? res.message.text : messages.SOMETHING_WENT_WRONG,
    );
  };
  return {
    currentItemsId,
    previewUrl,
    uploadedFile,
    validation,
    preViewLoading,
    fileSizes,
    checkIsInCurrent,
    setPreviewUrl,
    getUploaderConfig,
    setValidation,
    fetchUploadedFile,
    checkFileSize,
    toastResponseMsg
  };
}
