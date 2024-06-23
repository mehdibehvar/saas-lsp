import {AUTH_TAB_CONTENT, ERROR_RENDER_MESSAGE, checkVThree} from "./consts";
import {toast} from "../toast";
import {findTargetTag} from "./successHandling";
import {dumpErrors, handleWizard} from "./helpers";

export const handleErrorAjaxForm = (ajaxForm, response, isVThree) => {
    ajaxForm.form.find("button:not([type=button]),[type=submit]").removeClass("spinner-left");
    ajaxForm.form.find(".upload-progress").remove();
    ajaxForm.reset();

    if (ajaxForm.form.data('after-success') == 'wizard' && response.response.status == 422) {
        dumpErrors(response.response.data.message);
        return;
    }
    if (ajaxForm.form.data('stable') === true) {
        return;
    }

    if (ajaxForm.form.attr("data-wizard") !== undefined) {
        ajaxForm.form.closest(".wizard-item").hide().fadeOut();
        $(ajaxForm.form.attr("data-wizard"))
            .hide()
            .fadeIn()
            .css('display', "-webkit-flex")
            .css('display', "flex");
    }
    

    const fnName = ajaxForm.form.data("after-failed");
    if (fnName && window[fnName]) {
        window[fnName]({
            tag: ajaxForm.form,
            response: response.response.data ?? response,
        });
    }

    if (ajaxForm.form.data('action') === 'refresh') {
        let backUrl = isVThree ? response.backUrl : response.data.backUrl;
        setTimeout(() => location.replace(backUrl), 700);
        return;
    }

    if (ajaxForm.form.data('action') === 'replace') {
        toast(ERROR_RENDER_MESSAGE, "danger");
        return;
    }

    if (isVThree) {
        dumpErrors(response);
    } else {
        dumpErrors(response.response?.data ?? response);
    }
    ajaxForm.form.find("button:not([type=button]),[type=submit]").removeClass("spinner-left");
};

export const handleErrorAjaxRequest = (tag, response, isVThree) => {
    let target = findTargetTag(tag);

    target.css("opacity", 1);
    tag.css("opacity", 1);

    if (tag.data("after-success") === 'wizard') {
        handleWizard(tag);
        if (isVThree) {
            dumpErrors(response);
        } else {
            dumpErrors(response.response?.data ?? response);
        }
        return    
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

    if (tag.data("after-success") === 'replace') {
        dumpErrors(ERROR_RENDER_MESSAGE);
        return;
    }

    if (tag.data("after-success") === 'refresh') {
        if (isVThree) {
            dumpErrors(response);
        } else {
            const message=response.response.data.message;
            dumpErrors(message?message:response.response?response.response:response);
        }
        return    
    }

    if (response) {
        dumpErrors(response);
    }

    tag.removeClass("spinner-left");
};
