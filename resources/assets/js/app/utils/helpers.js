import {GENERIC_ERROR_MESSAGE, GENERIC_SUCCESS_MESSAGE} from "./consts";
import {prependGallery} from "../utilities/prependGallery";
import {toast} from "../toast";
import index from "primevue/passthrough/tailwind";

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
    if (tag.data("stable") === true) {
        return;
    }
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
        && isURL(customUrl = tag.find("input[name=backurl]").val())
    ) {
        redirectTo = customUrl;
    }

    if (response.backUrl !== undefined && isURL(response.backUrl)) {
        redirectTo = response.backUrl;
    }

    if (response.data.backUrl !== undefined && isURL(response.data.backUrl)) {
        redirectTo = response.data.backUrl;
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
    error,
    ttl = 7000,
    position = 'top-left',
    top= 40
) => {
    if (error === undefined && error.message === null) {
        toast(GENERIC_ERROR_MESSAGE, "danger", ttl, position, top);
    } else if (error.message !== null) {
        toast(error.message, "danger", ttl, position, top);
    } else if (typeof error === "string") {
        toast(error, "danger", ttl, position, top);
    } else if (typeof error === "object") {
        Object.values(error).forEach(
            (message, index) => dumpErrors(message, ttl, position, (index * 70) + 40)
        );
    } else if (Array.isArray(error)) {
        error.forEach(
            (message, index) => dumpErrors(message, ttl, position, (index * 70) + 40)
        );
    }
};

export const dumpSuccessMessages = (
    messages,
    ttl = 7000,
    position = 'top-left',
    top= 40
) => {
    if (messages === undefined && messages.message === undefined && messages.message === null) {
        toast(GENERIC_SUCCESS_MESSAGE, 'success', ttl, position, top);
    } else if (typeof messages === "string") {
        console.log(messages)
        toast(messages, 'success', ttl, position, top);
    } else if (typeof messages === "object") {
        Object.values(messages).forEach(
            (message, index) => dumpSuccessMessages(message, ttl, position, (index * 70) + 40)
        );
    } else if (Array.isArray(messages)) {
        messages.forEach(
            (message, index) => dumpSuccessMessages(message, ttl, position, (index * 70) + 40)
        );
    }
};
