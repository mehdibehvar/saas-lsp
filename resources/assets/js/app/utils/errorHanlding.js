import {AUTH_TAB_CONTENT, ERROR_RENDER_MESSAGE, checkVThree} from "./consts";
import {toast} from "../toast";
import {findTargetTag} from "./successHandling";
import {dumpErrors, handleWizard, redirectTo} from "./helpers";

export const handleErrorAjaxForm = (ajaxForm, response, isVThree) => {
    ajaxForm.form.find("button:not([type=button]),[type=submit]").removeClass("spinner-left");
    ajaxForm.form.find(".upload-progress").remove();
    ajaxForm.reset();

    if (ajaxForm.form.data('after-success') == 'wizard' && response.response.status == 422) {
        if (! ajaxForm.form.data('without-toast')) {
            dumpErrors(response);
        }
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
            response: response?.response?.data ?? response,
        });
    }

    if (ajaxForm.form.data('action') === 'refresh') {
        redirectTo(ajaxForm.form, response);
        return;
    }

    if (ajaxForm.form.data('action') === 'replace') {
        dumpErrors(ERROR_RENDER_MESSAGE);
        return;
    }

    if (! ajaxForm.form.data('without-toast')) {
        dumpErrors(response);
    }
    ajaxForm.form.find("button:not([type=button]),[type=submit]").removeClass("spinner-left");
};

export const handleErrorAjaxRequest = (tag, response) => {
    let target = findTargetTag(tag);

    target.css("opacity", 1);
    tag.css("opacity", 1);

    if (tag.data("after-success") === 'wizard') {
        handleWizard(tag);
        dumpErrors(response);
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

    if (response) {
        dumpErrors(response);
    }

    tag.removeClass("spinner-left");
};
