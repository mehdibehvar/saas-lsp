import {redirectTo, dumpErrors} from "./utils/helpers";
import {checkVThree, CONFIRM_MESSAGE, GENERIC_ERROR_MESSAGE} from "./utils/consts";
import { request } from "./utilities/httpClient/httpClient.js";
import {findTargetTag, handleSuccessAjaxForm, handleSuccessAjaxRequest} from "./utils/successHandling";
import {handleErrorAjaxForm, handleErrorAjaxRequest} from "./utils/errorHanlding";

const handleAjaxForm = (ajaxForm) => {

    if (ajaxForm.form.data('in-processing')) {
        return
    }
    ajaxForm.form.data('in-processing', true)

    const isVThree = checkVThree(ajaxForm.form.attr('action'));

    if (ajaxForm.form.find(".just-validate-error-field").length > 0) {
        return false;
    }

    if (ajaxForm.form.data("confirm") === 1) {
        if (!confirm(CONFIRM_MESSAGE)) {
            return false;
        }
    }

    ajaxForm.beforeFilesUpload(
        () => {
            const closure = ajaxForm.form.data("before-send");
            if (closure && window[closure]) {
                window[closure]({ tag: ajaxForm.form });
            }
            ajaxForm.form.find("button:not([type=button]),[type=submit]").addClass("spinner-left");
        }
    );

    ajaxForm.onFailedFileUpload(
        (error) => {
            ajaxForm.form.find("button:not([type=button]),[type=submit]").removeClass("spinner-left");
            ajaxForm.form.find("input[type=file]").addClass("is-invalid");
            ajaxForm.form.find(".upload-progress").remove();
            dumpErrors(error)
        }
    );

    ajaxForm.onSuccess(
        (response) => {
            handleSuccessAjaxForm(ajaxForm, response, isVThree);
            ajaxForm.form.data('in-processing', false);
        }
    );

    ajaxForm.onError(
        (response) => {
            handleErrorAjaxForm(ajaxForm, response, isVThree);
            ajaxForm.form.data('in-processing', false);
        }
    );

    ajaxForm.afterFileUpload(
        () => {}
    );

    ajaxForm.submit();
};

const handleAjaxRequest = async (tag) => {

    if (tag.data('in-processing')) {
        return
    }
    tag.data('in-processing', true)

    const closure = tag.data("before-send");
    if (closure && window[closure]) {
        window[closure]({ tag });
    }

    const data = JSON.parse(tag.attr("data-ajax") ?? tag.attr("data-ajax_request"));
    const route = data.route;
    const action = tag.data("after-success");
    const isVThree = checkVThree(route);

    if (tag.data("jsc") === "ajax-request-onChange" || tag.data("jsc") === "ajax-request-onkeyup") {
        const name = tag.attr("name");
        data[name] = tag.val();
    }

    let target = findTargetTag(tag);

    if (tag.data("confirm") === 1) {
        if (!confirm(CONFIRM_MESSAGE)) {
            return false;
        }
    }

    if (["replace", "append"].includes(action)) {
        if (target.length === 0) {
            target = $(tag.data("target"));
            if (target.length === 0) {
                dumpErrors(GENERIC_ERROR_MESSAGE)
                return false;
            }
        }
    }

    if (action === "like") {
        tag.find(".message").addClass("message-motion");
        tag.find(".bubble").addClass("bubble-motion");
    }

    if (tag.attr("data-stable") !== "true") {
        tag.css("opacity", 0.5).addClass("spinner-left");
    }

    if (!data._token) {
        data._token = Utils.getCsrfToken();
    }

    try {
        const method = tag.data("method") ?? "post";
        const response = await request(method, route, data, {});
        if (response.status) {
            handleSuccessAjaxRequest(tag, response, isVThree);
        } else {
            handleErrorAjaxRequest(tag, response);
        }
    } catch (error) {
        console.error(error);
    }

    tag.data('in-processing', false);
};

const isURL = (url) => {
    try {
        const newUrl = new URL(url);
        return newUrl.protocol === 'http:' || newUrl.protocol === 'https:';
    } catch {
        return false;
    }
};

const closeAllModals = () => {
    $("[data-jsc^=modal]").blur();
    $(".modal").css("display", "none");
};

const closeNotStableModals = () => {
    $("[data-jsc^=modal]").blur();
    $(".modal:not(.stable)").css("display", "none");
};

const closeAllFooters = () => {
    $(".list-row").removeClass("active");
    $(".list-row > .footer").hide().removeClass("active");
    $(".list-row [data-jsc^=footer]").removeClass("active");
};

const closeAllDropdown = () => {
    $(".dropdown").removeClass("show");
};

const getCsrfToken = () => $("meta[name=_token]").attr("content");

const updateSelectRelatedTo = (_this) => {
    const value = _this.val();
    if (value === null || value === undefined) return;

    const values = value.split(',');
    _this.parent().find('input[name=entity_type]').val(values[0]);
    _this.parent().find('input[name=entity_id]').val(values[1]);
};

export const Utils = {
    handleAjaxForm,
    handleAjaxRequest,
    isURL,
    dumpErrors,
    closeAllModals,
    closeNotStableModals,
    closeAllFooters,
    closeAllDropdown,
    getCsrfToken,
    redirectTo,
    updateSelectRelatedTo,
};

