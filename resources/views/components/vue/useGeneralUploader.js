import { ref } from "vue";
import videoImgUrl from "../../../assets/img/media-sample/mp4.png";
import thumbnailUrl from "../../../assets/img/thumbnail.png";
import {
    del,
    put,
} from "../../../assets/js/app/utilities/httpClient/httpClient";
import { useToast } from "vue-toastification";
export default function useGeneralUploader() {
    const previewUrl = ref("");
    const uploadedList = ref(null);
    const currentItemsId = ref([]);
    const vtoast = useToast();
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
    const deleteItem = async (item) => {
        try {
            currentItemsId.value = [...currentItemsId.value, item.id];
            const res = await del(`/admin/v3/core/media/delete/${item.id}`);
            if (res.status) {
                const index = uploadedList.value.findIndex(
                    (i) => i.id === item.id
                );
                if (index !== -1) {
                    uploadedList.value.splice(index, 1);
                    // emit("updateAttachments", uploadedList.value);
                    vtoast.success("آیتم حذف شد");
                }
                currentItemsId.value = [];
            } else {
                vtoast.error(res.message.text);
                currentItemsId.value = [];
            }
        } catch (error) {
            let message = error.message;
            vtoast.error(message ? message : "خطایی رخ داده است");
            currentItemsId.value = [];
        }
    };
    const changeStatus = async (item) => {
        try {
            const newStatus = item.status === "active" ? "inactive" : "active";
            currentItemsId.value = [...currentItemsId.value, item.id];
            const res = await put(`/admin/v3/core/media/update/${item.id}`, {
                status: newStatus,
            });
            if (res.status) {
                const index = uploadedList.value.findIndex(
                    (i) => i.id === item.id
                );
                if (index !== -1) {
                    uploadedList.value[index].status = newStatus;
                    // emit("updateAttachments", uploadedList.value);
                    vtoast.success("وضعیت آیتم تغییر کرد");
                }
                currentItemsId.value = [];
            } else {
                vtoast.error(res.message.text);
            }
        } catch (error) {
            let message = error.message;
            vtoast.error(message ? message : "خطایی رخ داده است");
            currentItemsId.value = [];
        }
    };
    const checkIsInCurrent = (id) => {
        return currentItemsId.value.includes(id) ? true : false;
    };

    return {
        currentItemsId,
        previewUrl,
        uploadedList,
        checkIsInCurrent,
        setPreviewUrl,
        deleteItem,
        changeStatus,
    };
}
