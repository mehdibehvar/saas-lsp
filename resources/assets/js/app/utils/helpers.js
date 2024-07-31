import {GENERIC_ERROR_MESSAGE, GENERIC_SUCCESS_MESSAGE} from "./consts";
import {prependGallery} from "../utilities/prependGallery";
import {toast} from "../toast";
import {Utils} from "../utils";

export const handleClosure = (tag, response) => {
    const fnName = tag.data("fn");
    if (fnName && window[fnName]) {
        window[fnName]({
            tag: tag,
            response: response.data.data ?? response.data,
        });
    } else {
        toast(GENERIC_ERROR_MESSAGE);
    }
};

export const handleReplace = (response, targetTag, isVThree) => {
    targetTag.css("opacity", 1);

    if (isVThree && targetTag.attr('id') === "#gallery-file-section") {
        prependGallery(response.data);
    } else {
        targetTag.html(response.data.html ?? response.data.data.html);
    }

    targetTag.trigger("change");
    if (targetTag.hasClass("modal") && targetTag.css("display") !== "flex") {
        targetTag.trigger("open-modal");
    }
};

export const handleWizard = (tag) => {
    tag.closest(".wizard-item").hide().fadeOut();
    const wizard = $(tag.attr("data-wizard"));
    wizard
        .trigger("reset")
        .hide()
        .fadeIn()
        .css("display", "-webkit-flex")
        .css("display", "flex");

    if (wizard.find("[data-jsc=countdown]").length > 1) {
        const countdownTag = wizard.find("[data-jsc=countdown]");
        countdownTag.text(
            parseInt(countdownTag.data("start"))
        );
    }
};

export const redirectTo = (tag, response) => {
    let redirectTo = window.location.href;
    let customUrl;
    if (tag.data("backurl") !== undefined) {
        redirectTo = tag.data("backurl");
    }

    if (
        tag.find("input[name=backurl]").length > 0
        && Utils.isURL(customUrl = tag.find("input[name=backurl]").val())
    ) {
        redirectTo = customUrl;
    }

    if (response.backUrl !== undefined && Utils.isURL(response.backUrl)) {
        redirectTo = response.backUrl;
    }
    if (response.data?.backUrl !== undefined && Utils.isURL(response.data.backUrl)) {
        redirectTo = response.data.backUrl;
    }
    if (response.data?.data?.backUrl !== undefined && Utils.isURL(response.data.data.backUrl)) {
        redirectTo = response.data.data.backUrl;
    }
    setTimeout(() => {
        if (redirectTo.includes("#")) {
            location.replace(redirectTo);
            location.reload();
        } else {
            location.replace(redirectTo);
        }
    }, 700);
};

export const dumpErrors = (
    errorMessage,
    ttl = 7000,
    position = 'top-left',
    top = 40
) => {
    dumpMessages(errorMessage, 'danger', ttl, position, top);
};

export const dumpSuccessMessages = (
    successMessage,
    ttl = 7000,
    position = 'top-left',
    top = 40
) => {
    dumpMessages(successMessage, 'success', ttl, position, top);
}

export const dumpMessages = (
    messages,
    type,
    ttl = 7000,
    position = 'top-left',
    top = 40
) => {
    if (messages === undefined || messages === '') {
        return;
    } else if (messages.response !== undefined) {
        dumpMessages(messages.response, type, ttl, position, top);
    } else if (messages.errors !== undefined) {
        dumpMessages(messages.errors, type, ttl, position, top);
    } else if (messages.text !== undefined) {
        toast(messages.text, type, ttl, position, top);
    } else if (messages.message !== undefined) {
        dumpMessages(messages.message, type, ttl, position, top);
    } else if (messages.data !== undefined) {
        dumpMessages(messages.data, type, ttl, position, top);
    } else if (typeof messages === "object") {
        Object.values(messages).forEach(
            (message, index) => dumpMessages(message, type, ttl, position, (index * 70) + 40)
        );
    } else if (Array.isArray(messages)) {
        messages.forEach(
            (message, index) => dumpMessages(message, type, ttl, position, (index * 70) + 40)
        );
    } else if (messages === undefined) {
        let genericMessage = type === 'success' ? GENERIC_SUCCESS_MESSAGE : GENERIC_ERROR_MESSAGE;
        toast(genericMessage, type, ttl, position, top);
    } else if (typeof messages === "string") {
        toast(messages, type, ttl, position, top);
    }
};
