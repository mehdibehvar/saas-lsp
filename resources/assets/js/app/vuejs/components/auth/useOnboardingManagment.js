// useAuth.js
import axios from "axios";
import { ref } from "vue";
import { uploadApi } from "../../../utilities/apiPath";
import { post } from "../../../utilities/httpClient/httpClient";

export const useOnboardingManagment = (apiKey) => {
    const uploadPercent = ref(0);
    const avatarUrl = ref(null);
    const onUploadProgress = (progressEvent) => {
        const { loaded, total } = progressEvent;
        let percent = Math.floor((loaded * 100) / total);
        if (percent <= 100) {
            uploadPercent.value = percent;
        }
    };
    const uploadMedia = async ( formData, uploadUrl) => {
        try {
            const res = await post(uploadUrl, formData, {
                headers: {
                    "Content-Type": "multipart/form-data",
                },
                onUploadProgress,
            });
            if (res.status) {
                avatarUrl.value = res.url;
                uploadPercent.value = 0;
                toast("با موفقیت آپلود شد.");
                // file.value=null;
            } else {
                uploadPercent.value = 0;
                toast(res.message.text,'errors');
            }
        } catch (error) {
            uploadPercent.value = 0;
            console.error(error)
        }
    };
    const handleUploadFile = async (file,entityId,entityType) => {
        if (file === null) {
            toast("فایل را انتخاب کنید.", "danger");
            return;
        }
        const formData = new FormData();
        formData.append("file", file);
         const  uploadUrl = uploadApi("core.media.api.admin.v3.media.store", {
            entityType:entityType,
            entityId:entityId,
        });
        uploadMedia( formData, uploadUrl);
    };
    return {
        handleUploadFile,
        uploadPercent,
        avatarUrl,
    };
};
