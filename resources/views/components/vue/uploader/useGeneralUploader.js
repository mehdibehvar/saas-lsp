import { ref } from "vue";
import videoImgUrl from "@assets/img/media-sample/mp4.png";
import thumbnailUrl from "@assets/img/thumbnail.png";
import {
get
} from "@assets/js/app/utilities/httpClient/httpClient";
import { useToast } from "vue-toastification";
import { uploadApi } from "../../../../assets/js/app/utilities/apiPath";
import { messages } from "../../../../assets/js/app/utilities/static-messages";
export default function useGeneralUploader(entityType,entityId, collectionName) {
    const previewUrl = ref("");
    const preViewLoading = ref(true);
    const uploadedFile = ref({});
    const uploaderConfig=ref({});
    const validation=ref([]);
    const currentItemsId = ref([]);
    const vtoast = useToast();
    const params = ref({});
    const isImage = (file) => {
        return file.type.startsWith("image");
    };

    const isVideo = (file) => {
        return file.type.startsWith("video");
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
            preViewLoading.value=true;
            if (collectionName) {
              params.value={
                entityType: entityType,
                entityId: entityId,
                _query: {
                    collection_name: collectionName,
                },
            }
            } else {
                params.value={
                    entityType: entityType,
                    entityId: entityId
                }
            }
            const response = await get(
                uploadApi("core.media.api.admin.v3.media.index", params.value)
            );
            if (response.status) {
                uploadedFile.value =  response.result[0];
                preViewLoading.value=false;
            } else {
                vtoast.error(response.message.text || "خطایی رخ داده است");
                preViewLoading.value=false;
            }
        } catch (error) {
            console.log(error);
        } 
    };

    // const deleteItem = async (item) => {
    //     try {
    //         currentItemsId.value = [...currentItemsId.value, item.id];
    //         const res = await del(uploadApi("core.media.api.admin.v3.media.delete", { uuid: item.id}));
    //         if (res.status) {
    //             const index = uploadedList.value.findIndex(
    //                 (i) => i.id === item.id
    //             );
    //             if (index !== -1) {
    //                 uploadedList.value.splice(index, 1);
    //                 vtoast.success("آیتم حذف شد");
    //             }
    //             currentItemsId.value = [];
    //         } else {
    //             vtoast.error(res.message.text);
    //             currentItemsId.value = [];
    //         }
    //     } catch (error) {
    //         let message = error.message;
    //         vtoast.error(message ? message : "خطایی رخ داده است");
    //         currentItemsId.value = [];
    //     }
    // };

    // const changeStatus = async (item) => {
    //     try {
    //         const newStatus = item.status === "active" ? "inactive" : "active";
    //         currentItemsId.value = [...currentItemsId.value, item.id];
    //         const res = await put(uploadApi("core.media.api.admin.v3.media.update", { uuid: item.id }), {
    //             status: newStatus,
    //         });
    //         if (res.status) {
    //             const index = uploadedList.value.findIndex(
    //                 (i) => i.id === item.id
    //             );
    //             if (index !== -1) {
    //                 uploadedList.value[index].status = newStatus;
    //                 // emit("updateAttachments", uploadedList.value);
    //                 vtoast.success("وضعیت آیتم تغییر کرد");
    //             }
    //             currentItemsId.value = [];
    //         } else {
    //             vtoast.error(res.message.text);
    //         }
    //     } catch (error) {
    //         let message = error.message;
    //         vtoast.error(message ? message : "خطایی رخ داده است");
    //         currentItemsId.value = [];
    //     }
    // };

    const checkIsInCurrent = (id) => {
        return currentItemsId.value.includes(id) ? true : false;
    };

    const setValidation=(collectionName)=>{
      validation.value=uploaderConfig.value[collectionName];
    };

    const getUploaderConfig= async ()=>{
        try {
            const response=await get(uploadApi("core.media.api.admin.v3.media.allowed_configs"));
            if (response.status) {
                uploaderConfig.value=response.result;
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
     }

    return {
        currentItemsId,
        previewUrl,
        uploadedFile,
        validation,preViewLoading,
        checkIsInCurrent,
        setPreviewUrl,
        getUploaderConfig,
        setValidation,
        fetchUploadedFile
    };
}
