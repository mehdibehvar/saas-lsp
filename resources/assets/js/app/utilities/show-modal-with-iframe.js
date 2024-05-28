const showModalWithIframe = (iframeSrc, modalId) => {
    const modal = $(`#${modalId}`);
    const iframe = modal.find("iframe");
    iframe.after('<div class="loading-modal spinner"></div>');
    iframe.attr("src", iframeSrc);
    modal.trigger("open-modal");
    iframe.on("load", function () {
        modal.find(".loading-modal").remove();
    });
};
$(function () {
    const showIframeModalBtn = $("#show-modal-iframe-btn");
    const iframeSrc = showIframeModalBtn.data("iframe-src");
    const modalId = showIframeModalBtn.data("modal-id");
    showIframeModalBtn.on("click", function () {
        showModalWithIframe(iframeSrc, modalId);
    });
});