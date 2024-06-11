import {AUTH_TAB_CONTENT, ERROR_RENDER_MESSAGE, GENERIC_ERROR_MESSAGE, checkVThree, GENERIC_SUCCESS_MESSAGE} from "./consts";
import {toast} from "../toast";
import {findTargetTag} from "./successHandling";
import {dumpErrors, handleWizard} from "./helpers";

export const handleErrorAjaxForm = (ajaxForm, response) => {
    ajaxForm.form.find("button:not([type=button]),[type=submit]").removeClass("spinner-left");
    ajaxForm.form.find(".upload-progress").remove();
    ajaxForm.reset();

    if (ajaxForm.form.data('after-success') === 'wizard' && AUTH_TAB_CONTENT && response.status === 423) {
        const registerTab = AUTH_TAB_CONTENT.find('.item.left');
        AUTH_TAB_CONTENT.find("[type=button]").removeClass("spinner-left");
        registerTab.trigger('click');
        dumpErrors(response.response.data);
        return;
    }

    if (
        ajaxForm.form.data('stable') === true
        || response.response.data.message.includes('الزامی')
        || response.response.data.message.includes('یافت نشد')
    ) {
        return;
    }

    ajaxForm.form.closest(".wizard-item").hide().fadeOut();
    const wizard = $(ajaxForm.form.attr("data-wizard"));
    $(wizard).hide().fadeIn()
        .css('display', "-webkit-flex")
        .css('display', "flex");

    const fnName = ajaxForm.form.data("after-failed");
    if (fnName && window[fnName]) {
        window[fnName]({
            tag: ajaxForm.form,
            response: response.response.data ?? response,
        });
    }

    if (response.response.data.backUrl !== undefined || response.backUrl !== undefined) {
        setTimeout(() => location.replace(response.response.data.backUrl ?? response.backUrl), 700);
    }

    if (ajaxForm.form.data('action') === 'replace') {
        toast(ERROR_RENDER_MESSAGE, "danger");
        return;
    }

    if (checkVThree(response.response.config.url)) {
        dumpErrors(response.errors ?? response.message.text);
    } else {
        dumpErrors(response.response.data.errors ?? response.response.data.message);
    }
    ajaxForm.form.find("button:not([type=button]),[type=submit]").removeClass("spinner-left");
};

export const handleErrorAjaxRequest = (tag, response) => {
    let target = findTargetTag(tag);

    target.css("opacity", 1);
    tag.css("opacity", 1);

    if (tag.data("after-success") === 'wizard') {
        handleWizard(tag);
    }

    let fnName = tag.data("after-failed");
    if (fnName && window[fnName]) {
        window[fnName]({
            tag: tag,
            response: response.data,
        });
    }

    if (
        response.data &&
        response.data.backUrl != undefined
    ) {
        setTimeout(() => location.replace(response.data.backUrl), 700);
    }

    if (data.action == "replace") {
        dumpErrors(ERROR_RENDER_MESSAGE);
        return;
    }

    if (response) {
        dumpErrors(response.message);
    }

    tag.removeClass("spinner-left");
};
