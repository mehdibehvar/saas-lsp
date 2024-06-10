import { toast } from "./toast.js";
import { request } from "./utilities/httpClient/httpClient.js";
import { prependGallery } from "./utilities/prependGallery";
const authTabContent = $("#auth-tab-content");
const checkVThree = (url) => {
    return url.includes("/v3/");
};
export const Utils = {
    handleAjaxForm: function (ajaxForm) {
        const isVthree = checkVThree(ajaxForm.form.attr('action'));
        if (ajaxForm.form.find(".just-validate-error-field").length > 0) {
            return false;
        }
        if (ajaxForm.form.data("confirm") === 1) {
            if (!confirm("آیا از انجام این مورد مطمئن هستید؟")) {
                return false;
            }
        }
        ajaxForm.beforeFilesUpload(function () {
            let closure = ajaxForm.form.data("before-send");
            if (closure && window[closure]) {
                window[closure]({ tag: ajaxForm.form });
            }
            ajaxForm.form
                .find("button:not([type=button]),[type=submit]")
                .addClass("spinner-left");
        });
        ajaxForm.onFailedFileUpload(function (error) {
            ajaxForm.form
                .find("button:not([type=button]),[type=submit]")
                .removeClass("spinner-left");
            ajaxForm.form.find("input[type=file]").addClass("is-invalid");
            ajaxForm.form.find(".upload-progress").remove();
            console.log(error);
            if (JSON.parse(error.response).message) {
                toast(JSON.parse(error.response).message, "danger");
            }
        });
        ajaxForm.afterFileUpload(function () {
            // after files upload
        });
        ajaxForm.onSuccess(function (response) {
            ajaxForm.form
                .find("button:not([type=button]),[type=submit]")
                .removeClass("spinner-left");
            ajaxForm.form.find(".upload-progress").remove();
            if (isVthree) {
                toast(response.message.text ? response.message.text : 'موفق');
            } else if (response.data.message !== undefined || response.message !== undefined) {
                toast(response.data.message ?? response.message);
            }

            switch (ajaxForm.afterSuccessAction) {
                case "closure":
                    let fnName = ajaxForm.form.data("fn");
                    if (fnName && window[fnName]) {
                        window[fnName]({
                            tag: ajaxForm.form,
                            response: response.data.data ?? response.data,
                        });
                    } else {
                        alert("تابع پاس داده شده معتبر نمی باشد.");
                    }
                    break;
                case "hide-modal":
                    setTimeout(function () {
                        ajaxForm.form.closest(".modal").modal("hide");
                    }, 1000);
                    break;
                case "hide-form":
                    ajaxForm.form.delay(1000).slideUp(500);
                    break;
                case "refresh":
                    Utils.redirectTo(ajaxForm.form, response.data);
                    break;
                case "reset":
                    ajaxForm.form.trigger("reset");
                    ajaxForm.form.find(".ql-editor").html("");
                    break;
                case "replace":
                    Utils.closeAllModals();
                    if (isVthree) {
                        if (ajaxForm.form.data("target") === "#gallery-file-section") {
                            prependGallery(response.data);
                            $(ajaxForm.form.data("target"))
                            .css("opacity", 1)
                        }
                       return
                    }else{
                        $(ajaxForm.form.data("target"))
                        .css("opacity", 1)
                        .html(response.data.html ?? response.data.data.html);
                    }

                    break;
                case "append":
                    Utils.closeAllModals();
                    $(ajaxForm.form.data("target"))
                        .css("opacity", 1)
                        .append(response.data.html ?? response.data.data.html);
                    break;
                case "wizard":
                    ajaxForm.form.closest(".wizard-item").hide().fadeOut();
                    let wizard = $(ajaxForm.form.attr("data-wizard"));
                    wizard.trigger("reset");
                    wizard
                        .hide()
                        .fadeIn()
                        .css("display", "-webkit-flex")
                        .css("display", "flex");
                    wizard
                        .find("[data-jsc=countdown]")
                        .text(
                            parseInt(
                                wizard
                                    .find("[data-jsc=countdown]")
                                    .data("start")
                            )
                        );
                    break;
            }

            if (
                ajaxForm.form.is("[data-echo]") &&
                ajaxForm.form.attr("data-echo") === 1
            ) {
                console.log(response.data);
            }
        });
        ajaxForm.onErrorHandler = function (response) {
            console.log(response)
            ajaxForm.form
                .find("button:not([type=button]),[type=submit]")
                .removeClass("spinner-left");
            ajaxForm.form.find(".upload-progress").remove();

            ajaxForm.reset();
            switch (ajaxForm.form.data('after-success')) {
                case 'wizard':
                    if (authTabContent && response.status === 423) {
                        const registerTab = authTabContent.find('.item.left');
                        authTabContent.find("[type=button]")
                            .removeClass("spinner-left");
                        registerTab.trigger('click');
                        Utils.dumpErrors(response.response.data);
                        return
                    }
                    if (ajaxForm.form.data('stable') === true
                        || response.response.data.message.indexOf('الزامی') !== -1
                        || response.response.data.message.indexOf('یافت نشد') !== -1) {
                        break;
                    }
                    ajaxForm.form.closest(".wizard-item").hide().fadeOut();
                    let wizard = ajaxForm.form.attr("data-wizard");
                    $(wizard)
                        .hide()
                        .fadeIn()
                        .css("display", "-webkit-flex")
                        .css("display", "flex");
                    break;
                case "replace":
                    $(ajaxForm.form.data("target")).css("opacity", 1);
                    break;
            }
            let fnName = ajaxForm.form.data("after-failed");
            if (fnName && window[fnName]) {
                window[fnName]({
                    tag: ajaxForm.form,
                    response: response.response.data ?? response,
                });
            }
            if (
                response &&
                ajaxForm.form.data("without-toast") != true
            ) {
                if (isVthree) {
                    if (response.errors) {
                        response.errors.forEach((error, index) => {
                            const top = index * 70 + 40;
                            toast(error.message, 'danger', 700, 'top-left', top);
                        })
                    } else {
                        toast(response.message.text, 'danger', 700, 'top-left', top);
                    }
                } else {
                    Utils.dumpErrors(response.response.data.message);
                }
                if (
                    ajaxForm.form.is("[data-echo]") &&
                    ajaxForm.form.attr("data-echo") === 1
                ) {
                    console.log(response.response.data ?? response);
                }
            }
        };
        ajaxForm.submit();
    },
    handleAjaxRequest: async function (tag) {
        let closure = tag.data("before-send");
        if (closure && window[closure]) {
            window[closure]({ tag: tag });
        }

        const data = JSON.parse(
                tag.attr("data-ajax") ?? tag.attr("data-ajax_request")
            ),
            route = data.route,
            // method = tag.data("method") ?? "post",
            action = tag.data("after-success");
        const isVthree = checkVThree(route);

        if (
            tag.data("jsc") == "ajax-request-onChange" ||
            tag.data("jsc") == "ajax-request-onkeyup"
        ) {
            let name = tag.attr("name");
            data[name] = tag.val();
        }

        let target = tag.closest(tag.data("target"));
        if (target.length == 0) {
            target = tag.closest("form").find(tag.data("target"));
        }

        if (tag.data("confirm") === 1) {
            if (!confirm("آیا از انجام این مورد مطمئن هستید؟")) {
                return false;
            }
        }

        switch (action) {
            case "replace":
            case "append":
                if (target.length === 0) {
                    target = $(tag.data("target"));
                    if (target.length === 0) {
                        toast(
                            "سلکتور تنظیم شده " +
                                tag.data("target") +
                                " صحیح نمی باشد.",
                            "danger"
                        );
                        return false;
                    }
                }
                break;
            case "like":
                tag.find(".message").addClass("message-motion");
                tag.find(".bubble").addClass("bubble-motion");
                break;
        }

        if (tag.attr("data-stable") !== "true") {
            tag.css("opacity", 0.5);
            tag.addClass("spinner-left");
        }

        if (!data._token) {
            data._token = Utils.getCsrfToken();
        }

        try {
            const method = tag.data("method") ?? "post";
            const url = route;
            const response = await request(method, url, data, {});
            if (response.status) {
                const reqSuccessFun = function (response) {
                    tag.removeClass("spinner-left");
                    if (response.message) {
                        toast(response.message);
                    }
                    tag.css("opacity", 1);
                    switch (action) {
                        case "closure":
                            let fnName = tag.data("fn");
                            if (fnName && window[fnName]) {
                                window[fnName]({
                                    tag: tag,
                                    response: response.data.data,
                                });
                            } else {
                                alert("تابع پاس داده شده معتبر نمی باشد.");
                            }
                            break;
                        case "refresh":
                            let redirect_to = window.location.href;
                            if (tag.data("backurl")) {
                                redirect_to = tag.data("backurl");
                            }
                            if (response.data.backUrl) {
                                redirect_to = response.data.backUrl;
                            }
                            setTimeout(function () {
                                location.replace(redirect_to);
                            }, 700);
                            break;
                        case "replace":
                            target.html(response.data.html ?? response.data.data.html);
                            target.trigger("change");
                            if (
                                target.hasClass("modal") &&
                                target.css("display") != "flex"
                            ) {
                                target.trigger("open-modal");
                            }
                            break;
                        case "append":
                            target.append(response.data.html ?? response.data.data.html);
                            target.trigger("change");
                            break;
                        case "like":
                            let likeCounter = tag.find(".count"),
                                likeCount = likeCounter.data("count");
                            if (tag.hasClass("active")) {
                                likeCounter.data("count", --likeCount);
                                likeCounter.text(likeCount);
                                tag.removeClass("active");
                            } else {
                                likeCounter.data("count", ++likeCount);
                                likeCounter.text(likeCount);
                                tag.addClass("active");
                            }
                            setTimeout(() => {
                                tag.find(".message").removeClass(
                                    "message-motion"
                                );
                                tag.find(".bubble").removeClass(
                                    "bubble-motion"
                                );
                                target.html(response.data.html ?? response.data.data.html);
                            }, 800);
                            break;
                        case "bookmark":
                            if (tag.hasClass("si-bookmark-plus-r")) {
                                tag.removeClass("si-bookmark-plus-r").addClass(
                                    "si-bookmark-plus"
                                );
                            } else {
                                tag.removeClass("si-bookmark-plus").addClass(
                                    "si-bookmark-plus-r"
                                );
                            }
                            break;
                        case "wizard":
                            tag.closest(".wizard-item").hide().fadeOut();
                            let wizard = $(tag.attr("data-wizard"));
                            wizard.trigger("reset");
                            wizard
                                .hide()
                                .fadeIn()
                                .css("display", "-webkit-flex")
                                .css("display", "flex");
                            wizard
                                .find("[data-jsc=countdown]")
                                .text(
                                    parseInt(
                                        wizard
                                            .find("[data-jsc=countdown]")
                                            .data("start")
                                    )
                                );
                            break;
                    }
                };
                reqSuccessFun(response);
            } else {
                const reqErrorFun = function (response) {
                    target.css("opacity", 1);
                    tag.css("opacity", 1);
                    switch (tag.data("after-success")) {
                        case "wizard":
                            if (tag.data("stable") === true) {
                                break;
                            }
                            tag.closest(".wizard-item").hide().fadeOut();
                            let wizard = tag.attr("data-wizard");
                            $(wizard)
                                .hide()
                                .fadeIn()
                                .css("display", "-webkit-flex")
                                .css("display", "flex");
                            break;
                    }
                    let fnName = tag.data("after-failed");
                    if (fnName && window[fnName]) {
                        window[fnName]({
                            tag: tag,
                            response: response.response.data ?? response,
                        });
                    }
                    if (
                        response.response.data.backUrl != undefined
                        || response.backUrl != undefined
                    ) {
                        setTimeout(function () {
                            location.replace(
                                response.response.data.backUrl ?? response.backUrl
                            );
                        }, 700);
                    }
                    if (data.action == "replace") {
                        toast(
                            "خطایی در دریافت و رندر اطلاعات رخ داده است",
                            "danger"
                        );
                        return;
                    }
                    if (isVthree) {
                        if (response.errors) {
                            response.errors.forEach((error, index) => {
                                const top = index * 70 + 40;
                                toast(error.message, 'danger', 700, 'top-left', top);
                            })
                        } else {
                            toast(response.message.text, 'danger', 700, 'top-left', top);
                        }
                    } else {
                        Utils.dumpErrors(response.response.data.errors ?? response.response.data.message);
                    }
                    tag.removeClass("spinner-left");
                };
                reqErrorFun(response);
            }
        } catch (error) {
            console.log(error);
        }
    },
    isURL: function (url) {
        try {
            const newUrl = new URL(url);
            return newUrl.protocol === 'http:' || newUrl.protocol === 'https:';
        } catch (err) {
            return false;
        }
    },
    dumpErrors: function (error) {
        if (error === undefined || error.message === null) {
            toast("مشکلی رخ داده است، لطفا مجددا تلاش کنید.", "danger");
        } else if (error.constructor === "text".constructor) {
            toast(error, "danger");
        } else if (error.constructor === {}.constructor) {
            let messages = Object.keys(error).map((key) => [
                Number(key),
                error[key],
            ]);
            messages.forEach(function (message) {
                Utils.dumpErrors(message);
            });
        } else if (error.constructor === [].constructor) {
            error.forEach(function (message) {
                toast(message, "danger");
            });
        }
    },
    closeAllModals: function () {
        $("[data-jsc^=modal]").blur();
        $(".modal").css("display", "none");
    },
    closeNotStableModals: function () {
        $("[data-jsc^=modal]").blur();
        $(".modal:not(.stable)").css("display", "none");
    },
    closeAllFooters: function () {
        $(".list-row").removeClass("active");
        $(".list-row .footer").hide().removeClass("active");
        $(".list-row [data-jsc^=footer]").removeClass("active");
    },
    closeAllDropdown: function () {
        $(".dropdown").removeClass("show");
    },
    getCsrfToken: function () {
        return $("meta[name=_token]").attr("content");
    },
    redirectTo: function (tag, response) {
        let redirect_to = window.location.href,
            customUrl = tag
                .find("input[name=backurl]")
                .val();

        if (Utils.isURL(customUrl)) {
            redirect_to = customUrl;
        }
        if (response.backUrl && Utils.isURL(response.backUrl)) {
            redirect_to = response.backUrl;
        }
        if (response.data && response.data.backUrl && Utils.isURL(response.data.backUrl)) {
            redirect_to = response.data.backUrl;
        }

        setTimeout(function () {
            if (redirect_to.includes("#")) {
                location.replace(redirect_to);
                location.reload();
            } else {
                location.replace(redirect_to);
            }
        }, 700);
    },
};
