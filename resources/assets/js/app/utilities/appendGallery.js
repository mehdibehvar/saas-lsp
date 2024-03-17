function formatSizeUnits(bytes) {
    if (bytes >= 1073741824) {
        bytes = (bytes / 1073741824).toFixed(2) + " گیگابایت";
    } else if (bytes >= 1048576) {
        bytes = (bytes / 1048576).toFixed(2) + " مگابایت";
    } else if (bytes >= 1024) {
        bytes = (bytes / 1024).toFixed(2) + " کیلوبایت";
    } else if (bytes > 1) {
        bytes = bytes + " bytes";
    } else if (bytes == 1) {
        bytes = bytes + " byte";
    } else {
        bytes = "0 bytes";
    }
    return bytes;
}

export const prependGallery = (response) => {
    const attachments = response.result.core_attachments;
    if (attachments.length === 0) {
        return;
    }

    const lastItemUploaded = attachments[0];
    const size = formatSizeUnits(lastItemUploaded.size);
    const target = $("#gallery-file-section");
    const storageUrl = target.data("s_url");
    const galleryItem = `<div class="content">
        <img class="lg" src="${storageUrl}${lastItemUploaded.url}"
             alt="">
        <div class="list-col flex-grow-1">
            <span title="(۲۰ اسفند ۱۴۰۲)">${lastItemUploaded.title}</span>
            <div class="options ha-show">
                <a class="text-danger-dark" data-jsc="modal#action-modal"
                   data-modal='{"action":"/core/file-manager/${lastItemUploaded.id}/delete","backurl":"","header":"حذف فایل","message":"آیا قصد دارید این فایل را حذف کنید؟","btn":"حذف"}'
                   href="#">پاک کردن</a>
                <a href="${storageUrl}${lastItemUploaded.url}" target="_blank">نمایش</a>
            </div>
        </div>
        <div class="list-col sm align-items-center">
                                        <span class="subtitle">

            ${size}
        </div>
    </div>`;
    target.find(".gallery-list").prepend(galleryItem);
};
