import { ref } from "vue";
import {
    del,
    get,
    put,
} from "../../../assets/js/app/utilities/httpClient/httpClient";
import { useConfirm } from "primevue/useconfirm";
import { useToast } from "vue-toastification";
import { uploadApi } from "../../../assets/js/app/utilities/apiPath";

export default function useAttachmentManagement(
    entityType,
    entityId,
    collectionName
) {
    const attachments = ref([]);
    const isLoading = ref(true);
    const params = ref({});
    const isLoadingListRow = ref(false);
    const vtoast = useToast();
    const confirm = useConfirm();
    const currentIdLoading = ref([]);

    const fetchAttachmentsList = async () => {
        try {
            isLoading.value = true;
            isLoadingListRow.value = true;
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
                attachments.value = response.result;
                isLoading.value = false;
                isLoadingListRow.value = false;
            } else {
                vtoast.error(response.message.text || "خطایی رخ داده است");
            }
        } catch (error) {
            vtoast.error("خطایی رخ داده است");
        } finally {
            isLoading.value = false;
            isLoadingListRow.value = false;
        }
    };
  
    const deleteSingleAttachment = async (mediaId) => {
        const confirmOptions = {
            message: "آیا از حذف این مورد مطمئنید ؟",
            header: "تاییدیه حذف",
            acceptLabel: "بلی",
            rejectLabel: "نه",
            accept: async () => {
                currentIdLoading.value = [...currentIdLoading.value, mediaId];
                try {
                    const response = await del(uploadApi("core.media.api.admin.v3.media.delete", { uuid: mediaId, }));
                    if (response.status) {
                        attachments.value = attachments.value.filter(
                            (item) => item.id !== mediaId
                        );
                        vtoast.success("آیتم مورد نظر حذف شد.");
                    } else {
                        vtoast.error(response.message.text);
                    }
                } catch (error) {
                    vtoast.error("خطایی رخ داده است");
                }
            },
        };
        confirm.require(confirmOptions);
    };

    const updateSingleAttachment = (response) => {
        const index = attachments.value.findIndex(
            (item) => item.id === response.id
        );
        if (index !== -1) {
            const updatedAttachment = {
                ...attachments.value[index],
                status: response.status || attachments.value[index].status,
                title: response.title || attachments.value[index].title,
            };
            attachments.value.splice(index, 1, updatedAttachment);
        } else {
            console.error("Attachment not found for update:", response.id);
        }
    };
    const updateListTitle = (response) => {
        const index = attachments.value.findIndex(
            (item) => item.id === response.id
        );
        if (index !== -1) {
            const updatedAttachment = {
                ...attachments.value[index],
                title: response.title,
            };
            attachments.value.splice(index, 1, updatedAttachment);
        } else {
            console.error("Attachment not found for update:", response.id);
        }
    };

    const handleChangeMediaStatus = async (attachment) => {
        const data = {
            status: attachment.status === "active" ? "inactive" : "active", // Toggle status
        };
        const mediaId = attachment.id;
        try {
            currentIdLoading.value = [...currentIdLoading.value, mediaId];
            const response = await put(
                uploadApi("core.media.api.admin.v3.media.update", {
                    uuid: mediaId,
                }),
                data
            );
            if (response.status) {
                updateSingleAttachment(response.result);
                currentIdLoading.value = currentIdLoading.value.filter(
                    function (item) {
                        return item !== mediaId;
                    }
                );
                vtoast.success(
                    response.result.status === "active"
                        ? "وضعیت فعال شد."
                        : "وضعیت غیر فعال شد."
                );
            } else {
                vtoast.error(res.message.text);
                currentIdLoading.value = currentIdLoading.value.filter(
                    function (item) {
                        return item !== mediaId;
                    }
                );
            }
        } catch (error) {
            console.log(error);
        }
    };

    return {
        attachments,
        isLoadingListRow,
        isLoading,
        currentIdLoading,
        fetchAttachmentsList,
        deleteSingleAttachment,
        updateSingleAttachment,
        handleChangeMediaStatus,
        updateListTitle,
    };
}
