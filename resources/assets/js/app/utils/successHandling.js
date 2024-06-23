import {handleClosure, handleReplace, handleWizard, redirectTo, dumpSuccessMessages} from "./helpers";
import {Utils} from "../utils";

export const handleSuccessAjaxRequest = (tag, response, isVThree) => {
    let action = tag.data("after-success");
    let target = findTargetTag(tag);

    tag.removeClass("spinner-left");
    if (response.message !== undefined) {
        dumpSuccessMessages(response.message)
    }
    tag.css("opacity", 1);
    switch (action) {
        case "closure":
            handleClosure(tag, response);
            break;
        case "refresh":
            if (response.data.message) {
                dumpSuccessMessages(response.data.message);
            }
            redirectTo(tag, response);
            break;
        case "replace":
            handleReplace(response, target, isVThree)
            break;
        case "append":
            target.append(response.data.html ?? response.data.data.html);
            target.trigger("change");
            break;
        case "like":
            handleLikeResponse(tag);
            setTimeout(() => {
                tag.find(".message").removeClass("message-motion");
                tag.find(".bubble").removeClass("bubble-motion");
                target.html(response.data.html ?? response.data.data.html);
            }, 800);
            break;
        case "bookmark":
            handleBookmarkResponse(tag);
            break;
        case "wizard":
            handleWizard(tag);
            break;
    }
};

export const handleSuccessAjaxForm = (ajaxForm, response, isVThree) => {
    ajaxForm.form
        .find("button:not([type=button]),[type=submit]")
        .removeClass("spinner-left");
    ajaxForm.form
        .find(".upload-progress")
        .remove();

    if (isVThree) {
        dumpSuccessMessages(response.data);
    } else {
        if (response.data.message) {
            dumpSuccessMessages(response.data.message);
        }
    }

    switch (ajaxForm.afterSuccessAction) {
        case "closure":
            handleClosure(ajaxForm.form, response);
            break;
        case "hide-modal":
            setTimeout(() => ajaxForm.form.closest(".modal").modal("hide"), 1000);
            break;
        case "hide-form":
            ajaxForm.form.delay(1000).slideUp(500);
            break;
        case "refresh":
            redirectTo(ajaxForm.form, response.data);
            break;
        case "reset":
            ajaxForm.form.trigger("reset");
            ajaxForm.form.find(".ql-editor").html("");
            break;
        case "replace":
            Utils.closeAllModals();
            handleReplace(response, findTargetTag(ajaxForm.form), isVThree);
            break;
        case "append":
            Utils.closeAllModals();
            $(ajaxForm.form.data("target"))
                .css("opacity", 1)
                .append(response.data.html ?? response.data.data.html);
            break;
        case "wizard":
            handleWizard(ajaxForm.form);
            break;
    }

    if (ajaxForm.form.is("[data-echo]") && ajaxForm.form.attr("data-echo") === 1) {
        console.log(response.data);
    }
};

export const handleLikeResponse = (tag) => {
    const likeCounter = tag.find(".count");
    let likeCount = likeCounter.data("count");
    if (tag.hasClass("active")) {
        likeCounter.data("count", --likeCount);
        likeCounter.text(likeCount);
        tag.removeClass("active");
    } else {
        likeCounter.data("count", ++likeCount);
        likeCounter.text(likeCount);
        tag.addClass("active");
    }
};

export const handleBookmarkResponse = (tag) => {
    if (tag.hasClass("si-bookmark-plus-r")) {
        tag.removeClass("si-bookmark-plus-r").addClass("si-bookmark-plus");
    } else {
        tag.removeClass("si-bookmark-plus").addClass("si-bookmark-plus-r");
    }
};

export const findTargetTag = (tag) => {
    let target = tag.closest(tag.data("target"));
    if (target.length > 0) {
        return target;
    }

    target = tag.closest("form").find(tag.data("target"));
    if (target.length > 0) {
        return target;
    }

    return $(tag.data("target"));
};
