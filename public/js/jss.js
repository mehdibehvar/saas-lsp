$ = window.jQuery || window.$

$(document).ready(function ($) {
    "use strict";

    // $('.toPersianDigit').val().toPersianDigit();
    $('.en-number').each(function (index, elm) {
        $(elm).text(toEnNumber($(elm).text()));
    });

    $('[name=title],[name=slug],[class^=datepicker],[type=color]').each(function (index, elm) {
        $(elm).attr('autocomplete', 'off');
    });

    $('.fa-number').each(function (index, elm) {
        $(elm).text(toFaNumber($(elm).text()))
    });

    $('[data-jsc=countdown]').each(function (index, elm) {
        let _elm = $(elm);
        setInterval(function () {
            let val = parseInt(_elm.text())

            if (val <= 0) {
                _elm.text(0)
            } else {
                _elm.text(val - 1)
            }
        }, 1000)
    });

    $('.datepicker, .datepicker-start, .datepicker-end, .datepicker-middle, .datepicker-fa')
        .each(function () {
            $(this).attr('autocomplete', 'off')
        });

    $(document).on('change', '.en-number', function (e) {
        $(this).text(toEnNumber($(this).text()));
    });

    $(document).on('change', '.fa-number', function (e) {
        $(this).text(toFaNumber($(this).text()));
    });

    $(document).on('keyup', '.slugify, input[name=slug]', function (e) {
        $(this).val(toEnNumber(slugNormalizer($(this).val())));
    });
    $(document).on('change', '.slugify, input[name=slug]', function (e) {
        $(this).val($(this).val().replace(/^-+|-+$/gm, ''));
    });

    $(document).on('keyup', '.mobile, input.en-number, input[name=mobile]', function (e) {
        $(this).val(toEnNumber($(this).val()));
    });
    $(document).on('change', '.mobile, input.en-number, input[name=mobile]', function (e) {
        $(this).val(toEnNumber($(this).val()));
    });

    $('.slugify, input[name=slug]').each(function (index, elm) {
        $(elm).val(slugNormalizer($(elm).val()))
    });

    // Special event - for close model or dropdown.
    $(document).on('click', 'body', function (e) {

        Utils.closeAllDropdown();
        // stable
        if ($(e.target).is('.modal')) {
            Utils.closeNotStableModals();
        }
    });
    $(document).on('click', '.modal .close', function () {
        Utils.closeAllModals();
    });
    $(document).on('keydown', function (e) {
        if (e.key === "Escape") {
            // close in press Escape
            Utils.closeAllModals();
        }
    });

    // inline edit
    $(document).on('click', '[data-jsc=edit]', function (e) {
        e.preventDefault();
        let _this = $(this),
            contentbox = _this.closest('.content-box');

        contentbox.addClass('d-none');
        contentbox.next('.edit-box').removeClass('d-none');
    });
    $(document).on('click', '[data-jsc=close-edit]', function (e) {
        e.preventDefault();
        let _this = $(this),
            editBox = _this.closest('.edit-box');

        editBox.addClass('d-none');
        editBox.prev('.content-box').removeClass('d-none');
    });

    // Dropdown
    $(document).on('click', '[data-jsc=dropdown], .dropdown', function (e) {
        e.stopPropagation();

        $(this).toggleClass('show');
    });

    // Request ajax without form
    $(document).on('click', '[data-jsc=ajax-request]', function (e) {
        e.preventDefault();

        Utils.handleAjaxRequest($(this));
    });

    $(document).on('change', '[data-jsc=ajax-request-onChange]', function (e) {
        e.preventDefault();

        Utils.handleAjaxRequest($(this));
    });

    $(document).on('keyup', '[data-jsc=ajax-request-onkeyup]', function (e) {
        e.preventDefault();

        Utils.handleAjaxRequest($(this));
    });

    $(document).on('change', '[data-jsc=submit-onChange]', function (e) {
        e.preventDefault();
        $(this).trigger('submit')
    });

    // Form ajax
    $(document).on('submit', '[data-jsc=ajax-form], [data-jsc=ajax-form-onChange]', function (e) {
        e.preventDefault();
        let form = $(this);
        if (form.data('after-success') == 'replace') {
            $(form.data('target')).css('opacity', .4);
        }
        Utils.handleAjaxForm(form);
    });

    $(document).on('change', '[data-jsc=ajax-form-onChange]', function (e) {
        e.preventDefault();
        $(this).trigger('submit')
    });

    // Copy text
    $(document).on('click', '[data-jsc=copy]', function (e) {
        e.stopPropagation();
        e.preventDefault();
        try {
            let _this = $(this),
                value = _this.attr('data-value'),
                tempInput = document.createElement("input");

            tempInput.value = value;
            document.body.append(tempInput);
            tempInput.select();
            document.execCommand("copy");
            tempInput.remove();
            _this.addClass("text-success");
            setTimeout(function () {
                _this.removeClass("text-success");
            }, 1000)
        } catch (e) {
            console.log(e)
        }
    });

    // Tabs Component
    $(document).on('click', '[data-jsc=tabs] .item', function (e) {
        e.preventDefault();

        let parent = $(this).closest("[data-jsc=tabs]");
        parent.find('> * > .item').removeClass('active');
        $(this).addClass('active');
        parent.find("> .tab-content").removeClass('active');
        parent.find("> .tab-content:eq(" + $(this).index() + ")").addClass('active');
    });

    // Modal
    $(document).on('click', '[data-jsc^=modal]', function (e) {
        e.preventDefault();
        e.stopPropagation();
        let _this = $(this),
            modal = $("." + _this.data("jsc")),
            data = _this.data('modal');

        Utils.closeAllModals();
        modal.fadeIn(200).css('display', 'flex');

        if (data && data.action !== undefined) {
            modal.attr('action', data.action);
        }
        if (data && data.header !== undefined) {
            modal.find('.content-header').html(data.header);
        }
        if (data && data.backurl !== undefined) {
            modal.find('input[name=backurl]').val(data.backurl);
        }
        if (data && data.message !== undefined) {
            modal.find('.content').html(data.message);
        }
        if (data && data.btn !== undefined) {
            modal.find('button').html(data.btn);
        }
        if (data && data.method !== undefined) {
            modal.find('input[name=_method]').val(data.method);
        }
    });

    $(document).on('open-modal', '.modal', function (e) {
        Utils.closeAllModals();
        $(this).css('display', 'flex');
    });

    // Footer
    $(document).on('click', '.list-row [data-jsc^=footer]', function (e) {
        e.preventDefault();
        let _this = $(this);

        if (_this.is('.active')) {
            Utils.closeAllFooters();
        } else {
            Utils.closeAllFooters();
            _this.addClass('active').closest(".list-row").addClass('active').find("." + _this.data("jsc")).show();
        }
    });

    // Gallery
    $(document).on('click', '[data-jsc=gallery]', function (e) {
        let gallery = $(this);

        // when click on thumbnails
        if ($(e.target).is('.thumbnails .item img')) {
            let _this = $(e.target);

            GalleryUtils.changeScreen(gallery, _this)
        }

        // when click on prev
        if ($(e.target).is('.control .prev')) {
            let current = gallery.find('.thumbnails .item.active'),
                _this = current.prev().find('img');
            if (_this.length == 0) {
                _this = gallery.find('.thumbnails .item:last-of-type img')
            }

            GalleryUtils.changeScreen(gallery, _this)
        }

        // when click on next
        if ($(e.target).is('.control .next')) {
            let current = gallery.find('.thumbnails .item.active'),
                _this = current.next().find('img');
            if (_this.length == 0) {
                _this = gallery.find('.thumbnails .item:first-of-type img')
            }

            GalleryUtils.changeScreen(gallery, _this)
        }
    });
    $('[data-jsc=gallery] .screen').removeClass('spinner-center');

    // Out of Standard
    $(document).on('click', '.search-box .search-btn', function (e) {
        let _this = $(this);

        if (window.outerWidth <= 991.98 && !_this.closest('.search-box').hasClass('active')) {
            e.preventDefault();
            _this.closest('.search-box').addClass('active');
            _this.closest('.search-box').find('input').focus();
        }
    });

    $(document).on('click', '.search-box .close-btn', function () {
        $(this).closest('.search-box').removeClass('active');
    });

    $(document).on('focus', '.input input, .input textarea', function () {
        $(this).closest('.input').addClass('focus');
    });

    $(document).on('focusout', '.input input, .input textarea', function () {
        let _this = $(this);
        _this.closest('.input').removeClass('focus');
        if (_this.val() == '') {
            _this.closest('.input').removeClass('not_empty');
        } else {
            _this.closest('.input').addClass('not_empty');
        }
    });

    $('.input input, .input textarea').each(function () {
        let _this = $(this);

        if (_this.val() != '') {
            _this.closest('.input').addClass('not_empty');
        }
    });

    $(document).on('click', '.accordions .accordion .label', function () {
        let _this = $(this);

        _this.closest('.accordion').toggleClass('expanded');
        $('.accordions .accordion').not(_this.closest('.accordion')).removeClass('expanded');
    });

    $(document).on('click', '.classic-accordions .classic-accordion .header', function () {
        let _this = $(this);

        _this.closest('.classic-accordion').toggleClass('expanded');
        $('.classic-accordions .classic-accordion').not(_this.closest('.classic-accordion')).removeClass('expanded');
    });

    $(document).on('click', '[data-jsc=checked-all]', function (e) {
        let _this = $(this),
            target = _this.parent().parent().parent().find('input[type=checkbox]');

        if (this.checked == true) {
            target.prop('checked', true);
        } else {
            target.prop('checked', false);
        }
        target.trigger('change')
    });

    $(document).on('click', '.theme-switcher', function () {
        let _this = $(this),
            value;
        if (_this.hasClass('si-moon-r')) {
            value = 'dark';
            _this.removeClass('si-moon-r').addClass('si-sun-r');
        } else {
            value = 'light';
            _this.removeClass('si-sun-r').addClass('si-moon-r');
        }

        setCookie('themeMode', value, new Date().getTime() + (10 * 365 * 24 * 60 * 60 * 1000), '/');
        location.reload();
    });

    $(document).on('click', '.nestable-collapse-toggle', function (e) {
        let _this = $(this);

        if (
            ($(e.target).hasClass('row-icon') || $(e.target).is('input') || $(e.target).is('label')) &&
            !$(e.target).hasClass('si-arrow-bottom-circle')
        ) {
            return;
        }

        _this.toggleClass('active').closest('.nestable').children('.nestable').toggleClass('active');
        _this.closest('.nestable').toggleClass('active-nestable');
    });

    $(document).on('keyup', '.jump-next-input', function (e) {
        e.preventDefault();

        let _this = $(this),
            val = _this.val();

        //shift was down when tab was pressed
        if (e.shiftKey && e.keyCode == 9) {
            _this.val('')
            updateOtpInput();
            return;
        }

        // backspace
        if (e.which == 8) {
            let prev = _this.prev('.jump-next-input');
            if (prev.length > 0) {
                prev.focus().val('');
            } else {
                _this.prevUntil('.jump-next-input').prev('.jump-next-input').focus().val('');
            }

            updateOtpInput();
            return;
        }

        if (!$.isNumeric(val)) {
            _this.val('');
            return false;
        }

        let next = $(this).next('.jump-next-input');
        if (next.length > 0) {
            next.focus();
        } else {
            _this.nextUntil('.jump-next-input').next('.jump-next-input').focus();
        }
        updateOtpInput();
        if ($('input[name=otp]').val().length == 6) {
            _this.parent().parent().parent().find('button.btn-submit').trigger('click');
        }
    });

    $(document).on('click', '.reload-coupon-code', function () {
        $(this).parent().parent().find('input[name=label]').val(generateRandomString(8))
    });

    $(function () {

        let form = $('.exists-number-format'),
            input = form.find('.number-format');

        if (input.length > 0) {
            input.each(function (index, elm) {
                toNumberFormat($(elm))
            });

            input.on('keyup', function (event) {
                // When user select text in the document, also abort.
                let selection = window.getSelection().toString();
                if (selection !== '') {
                    return;
                }

                // When the arrow keys are pressed, abort.
                if ($.inArray(event.keyCode, [38, 40, 37, 39]) !== -1) {
                    return;
                }

                toNumberFormat($(this), event);
            });

            form.on("submit", function () {

                let input = $(this).find('.number-format'),
                    int = input.val().replace(/[^\d.]/g, '');

                input.val(parseInt(int));

            });
        }

    });

});

// inpage search script
$(document).on('keyup', '#inpagesearch', function (e) {
    // inpage search script
    keyword = $(this).val().toLowerCase();
    $(".srbox, .srtext").removeClass("srmatch srhide");
    $(".srcontext .srmsg").remove();
    if (keyword.length == 0)
        return false;
    var matches = 0;
    $(".srtext").each(function (i, tag) {
        box = $(this).closest(".srbox");
        if ($(this).html().toLowerCase().includes(keyword)) {
            $(this).removeClass("srhide");
            box.addClass("srmatch").removeClass("srhide");
            matches++;
        } else {
            $(this).addClass("srhide");
            if (!box.is('.srmatch'))
                box.addClass("srhide");
        }
    });
    if($(".srcontext").hasClass('msginputgroup')){
        $("<div class='srmsg max-w-fit d-flex align-items-center ps-xxs'>" +
            "<span class='badge bg-primary-20 text-secondary h-fit py-1 px-xxs t-small fs-13'>"+matches+" نتیجه</span>" +
            "</div>").appendTo(".srmsgparent");
    }else{
        if(matches == 0){
            $("<p class='srmsg t-title text-secondary-60 text-end'>نتیجه ای برای این جستجو یافت نشد</p>").prependTo(".srcontext");
        }else{
            $("<p class='srmsg t-title text-secondary-60 text-end'>"+matches+" نتیجه یافت شد.</p>").prependTo(".srcontext");
        }
    }
});

class AjaxForm {
    constructor(form) {
        this.form = form;
        this.afterSuccessAction = form.attr('data-after-success');
        this.beforeFilesUploadHandler = null;
        this.afterFilesUploadHandler = null;
        this.onSuccessHandler = null;
        this.onErrorHandler = null;
        this.onFailedFileUploadHandler = null;
    }

    async submit() {
        this.reset();
        this.beforeFilesUploadHandler();
        const uploadedFiles = await this.uploadFiles()
            .then(null, this.onFailedFileUploadHandler);
        this.afterFilesUploadHandler();
        await this.submitToServer(uploadedFiles);
    }

    selectedFiles() {
        const matchedFiles = this.form.find('input[type="file"]');
        const files = {};
        Object.keys(matchedFiles).forEach(function (key) {
            if (!isNaN(parseInt(key))) {
                const inputFiles = matchedFiles[key].files;
                if (inputFiles.length > 0) {
                    files[matchedFiles[key].name] = matchedFiles[key].files[0];
                }
            }
        });
        return files;
    }

    reset() {

    }

    async uploadFiles() {
        const _this = this;
        const files = this.selectedFiles();
        if (Object.keys(files).length === 0) {
            return Promise.all([]);
        }
        return Promise.all(Object.keys(files).map(function (fileName) {
            return new Promise(function (resolve, reject) {
                const attachment = new Attachment(_this.form, fileName);
                attachment.onSuccess(function (response) {
                    resolve({name: fileName, response: JSON.stringify(response.data.data)});
                });
                attachment.onError(function (response) {
                    reject({name: fileName, response: JSON.stringify(response.responseJSON.data)});
                })
                attachment.upload(files[fileName]);
            })
        }));
    }

    async submitToServer(files) {
        const _this = this;
        const formPayload = new FormData(this.form[0]);
        if (files === undefined) {
            return;
        }
        Object.values(files).forEach(function (file) {
            if (formPayload.has(file.name)) {
                formPayload.set(file.name, file.response);
            }
        });
        let headers = $('meta[name=user_token]').length ? {Authorization: 'Bearer ' + $('meta[name=user_token]').attr('content')} : {};
        $.ajax({
            url: _this.form.attr('action'),
            method: _this.form.attr('method'),
            headers: headers,
            data: formPayload,
            processData: false,
            contentType: false,
            success: this.onSuccessHandler,
            error: this.onErrorHandler,
        })
    }

    onSuccess(callback) {
        this.onSuccessHandler = callback;
    }

    onError(callback) {
        this.onErrorHandler = callback;
    }

    onFailedFileUpload(callback) {
        this.onFailedFileUploadHandler = callback;
    }

    beforeFilesUpload(callback) {
        this.beforeFilesUploadHandler = callback;
    }

    afterFileUpload(callback) {
        this.afterFilesUploadHandler = callback;
    }
}

class Attachment {
    constructor(form, fileName) {
        const _this = this;
        this.form = form;
        this.fileName = fileName;
        this.ID = this.generateID();
        this.uploader = new FileUploader();
        // this.onStart = this.onStart.bind(this);
        // this.onFinish = this.onFinish.bind(this);
        this.onProgress = this.onProgress.bind(this);
        // this.onSuccess = this.onSuccess.bind(this);
        // this.onError = this.onError.bind(this);
        // this.uploader.startHandler = this.onStart;
        // this.uploader.finishHandler = this.onFinish;
        this.uploader.progressHandler = this.onProgress;
        // this.uploader.successHandler = this.onSuccess;
        // this.uploader.errorHandler = this.onError;
        this.progressBar = null;
        this.progressBarPercent = null;
    }

    generateID() {
        return (Math.random() + 1).toString(36).substring(5);
    }

    generateProgressBar() {
        return `<div class="upload-progress ${this.fileName}"><div id="progress_bar_percent_${this.ID}" class="progress-percent"></div>
        <div id="progress_bar_${this.ID}"  class="progress"><div class="progress-bar"></div></div></div>`;
    }

    appendProgressBar() {
        const inputFile = this.form.find('input[name=' + this.fileName + "]");
        inputFile.after(this.generateProgressBar());
        this.progressBar = this.form.find(`#progress_bar_${this.ID} .progress-bar`);
        this.progressBarPercent = this.form.find(`#progress_bar_percent_${this.ID}`);
    }

    onStart(callback) {
        this.uploader.startHandler = callback;
    }

    onFinish(callback) {
        this.uploader.finishHandler = callback;
    }

    onProgress(evt) {
        if (evt.lengthComputable) {
            const progress = Math.ceil((evt.loaded / evt.total) * 100)
            this.updateProgressBar(progress)
        }
    }

    onSuccess(callback) {
        // this.progressBar.text('در حال ذخیره سازی ...')
        this.uploader.successHandler = callback;
    }

    onError(callback) {
        this.uploader.errorHandler = callback;
    }

    updateProgressBar(progress) {
        this.progressBar.css('width', `${progress}%`)
        this.progressBarPercent.text(`${progress}%`);
    }

    upload(file) {
        this.appendProgressBar();
        this.uploader.upload(storage_action_url(), file, this.form);
    }
}

class FileUploader {
    constructor() {
        this.formData = new FormData()
        this.progressHandler = null
        this.startHandler = null
        this.finishHandler = null
        this.successHandler = null
        this.errorHandler = null
        this.ajaxRequest = null
    }

    upload(url, file, form, headers = {}) {
        const _this = this;
        this.formData.append('file', file);
        let apiKey = form.find('input[name=api_key]').val() ?? null,
            entityType = form.find('input[name=entity_type]').val() ?? null,
            entityId = form.find('input[name=entity_id]').val() ?? null;

        apiKey && this.formData.append('api_key', apiKey);
        entityType && this.formData.append('entity_type', entityType);
        entityId && this.formData.append('entity_id', entityId);

        this.ajaxRequest = $.ajax({
            url,
            headers,
            type: 'POST',
            data: _this.formData,
            contentType: false,
            processData: false,
            crossDomain: true,
            beforeSend: function (xhr) {
                xhr.withCredentials = true
            },
            success: this.successHandler,
            error: this.errorHandler,
            xhr: function () {
                const xhr = new window.XMLHttpRequest()
                if (xhr.upload) {
                    xhr.upload.addEventListener('progress', _this.progressHandler, false)
                    xhr.upload.addEventListener('load', _this.finishHandler, false)
                    xhr.upload.addEventListener('loadstart', _this.startHandler, false)
                }
                return xhr
            }
        })
    }

    cancel() {
        this.ajaxRequest.abort()
    }
}

class Tooltipper {
    constructor() {
        this.clearTooltips = () => {
            for (const uid in this.trackedElements) {
                const tooltip = document.body.querySelector(`tool-tip[uid="${uid}"]`);
                if (tooltip && tooltip.isConnected) {
                    tooltip.remove();
                }
            }
        };
        this.clickTooltip = (e) => {
            const el = e.target?.closest("[data-tooltip],[title]");
            if (!(el instanceof HTMLElement) || el?.getAttribute("data-tooltip") === null) {
                return;
            }
            if (e instanceof KeyboardEvent) {
                if (e.key !== " ") {
                    return;
                }
            }
            if (!el.dataset.tooltipUid) {
                el.dataset.tooltipUid = this.uuid();
            }
            const tooltip = document.body.querySelector(`tool-tip[uid="${el.dataset.tooltipUid}"]`);
            if (tooltip) {
                tooltip?.remove();
            }
        };
        this.showTooltip = (e) => {
            const el = e.target;
            if (!(el instanceof HTMLElement) || el.getAttribute("data-tooltip") === null || typeof TouchEvent !== "undefined" && e instanceof TouchEvent || e instanceof FocusEvent && this.deviceType !== 1) {
                return;
            }
            let text = this.getTitle(el);
            if (!text || !text.length) {
                console.warn(`Tooltip could not be created -- missing aria-label, tooltip, or title attribute.`);
                return;
            }
            if (!el.dataset.tooltipUid) {
                el.dataset.tooltipUid = this.uuid();
            }
            let tooltip = document.body.querySelector(`tool-tip`) || document.createElement("tool-tip");
            tooltip.setAttribute("uid", el.dataset.tooltipUid);
            tooltip.innerHTML = text;
            tooltip.setAttribute("role", "tooltip");
            tooltip.style.position = "absolute";
            tooltip.style.zIndex = "999999";
            tooltip.style.opacity = "0";
            if (!tooltip.isConnected) {
                document.body.appendChild(tooltip);
            }
            this.placeTooltip(el, tooltip);
            tooltip.classList.add("visible");
            tooltip.style.opacity = "1";
            if (!(el.dataset.tooltipUid in this.trackedElements)) {
                this.trackedElements[el.dataset.tooltipUid] = null;
            }
        };
        this.hideTooltip = (e) => {
            const el = e.target;

            if (!(el instanceof HTMLElement) || el?.getAttribute("data-tooltip") === null || !el?.dataset?.tooltipUid) {
                return;
            }
            const tooltip = document.body.querySelector(`tool-tip[uid="${el.dataset.tooltipUid}"]`);
            if (tooltip && tooltip.isConnected) {
                tooltip.remove();
            }
        };
        this.getTitle = (el) => {
            let text = el.getAttribute("data-tooltip");
            if (!text || !text.length) {
                text = el.getAttribute("aria-label");
            }
            if (!text || !text.length) {
                text = el.getAttribute("title");
            }

            return text;
        };
        this.uuid = () => {
            return (Math.random() + 1).toString(36).substring(5);
        };
        this.trackedElements = {};
        this.deviceType = 1;
        document.addEventListener("mouseenter", this.showTooltip, {capture: true, passive: true});
        document.addEventListener("focus", this.showTooltip, {capture: true, passive: true});
        document.addEventListener("mouseleave", this.hideTooltip, {capture: true, passive: true});
        document.addEventListener("blur", this.hideTooltip, {capture: true, passive: true});
        document.addEventListener("click", this.clickTooltip, {capture: true, passive: true});
        document.addEventListener("keypress", this.clickTooltip, {capture: true, passive: true});
        document.addEventListener("touchstart", () => {
            this.deviceType = 2
        }, {capture: true, passive: true});
        document.addEventListener("mousemove", () => {
            this.deviceType = 1
        }, {capture: true, passive: true});
        window.addEventListener("scroll", this.clearTooltips, {capture: true, passive: true});
        window.addEventListener("resize", this.clearTooltips, {capture: true, passive: true});
        this.tick();
    }

    tick() {
        for (const uid in this.trackedElements) {
            const el = document.body.querySelector(`[data-tooltip-uid="${uid}"]`);
            const tooltip = document.body.querySelector(`tool-tip[uid="${uid}"]`);
            if (el == null) {
                delete this.trackedElements[uid];
                if (tooltip && tooltip.isConnected) {
                    tooltip.remove();
                }
            } else if (tooltip != null) {
                let text = this.getTitle(el);
                if (text !== tooltip.innerHTML) {
                    tooltip.innerHTML = text;
                    this.placeTooltip(el, tooltip);
                }
            }
        }
        window.requestAnimationFrame(this.tick.bind(this));
    }

    placeTooltip(el, tooltip) {
        const elBounds = el.getBoundingClientRect();
        const tipBounds = tooltip.getBoundingClientRect();
        let tooltipLeft = elBounds.left + elBounds.width / 2 - tipBounds.width / 2;
        if (tooltipLeft + tipBounds.width > window.innerWidth - 4) {
            const diff = tooltipLeft + tipBounds.width - window.innerWidth + 4;
            tooltipLeft -= diff;
        } else if (tooltipLeft < 4) {
            tooltipLeft = 4;
        }
        let tooltipTop = elBounds.top + window.scrollY - (tipBounds.height + 3);

        tooltip.style.top = `${tooltipTop}px`;
        tooltip.style.left = `${tooltipLeft}px`;
    }
}

const tooltipper = new Tooltipper();

const toggleClass = function (_this, target, className) {
    _this = $(_this);

    if (target === 'self') {
        _this.toggleClass(className);
    } else if (target.includes('closest')) {
        target = target.replace('closest', '');
        _this.closest(target).toggleClass(className)
    } else {
        $(target).toggleClass(className);
    }
};

const addClass = function (_this, target, className) {
    _this = $(_this);

    if (target === 'self') {
        _this.addClass(className);
    } else if (target.includes('closest')) {
        target = target.replace('closest', '');
        _this.closest(target).addClass(className)
    } else {
        $(target).addClass(className);
    }
};

const removeClass = function (_this, target, className) {
    _this = $(_this);

    if (target === 'self') {
        _this.removeClass(className);
    } else if (target.includes('closest')) {
        target = target.replace('closest', '');
        _this.closest(target).removeClass(className)
    } else {
        $(target).removeClass(className);
    }
};

const storage_action_url = (baseUrl = null) => {
    baseUrl = baseUrl ?? $('link#storage_url').attr('href');

    return baseUrl + '/process.php';
};

const setCookie = (name, value, expire, path) => {
    document.cookie = name + "=" + value + ";expires=" + (new Date(expire).toUTCString()) + ";path=" + path;
};

const toast = function (message, type = 'success', ttl = 7000, position = 'top-left') {
    $('body').append('<span class="response-wrapper toast-' + position + ' ' + type + ' active">' + message + '</span>');
    setTimeout(function () {
        $('body > .response-wrapper').fadeOut();
        $('body > .response-wrapper').remove();
    }, ttl);
};

const slugNormalizer = function (slug) {
    return slug.toLowerCase()
        .replace(/[-,\,,|,?,*,&,%,(,),!,@,#,^,$,_,\s]{1,}/g, '-');
};

const toEnNumber = function (number) {
    if (number == undefined) {
        return '';
    }
    var str = $.trim(number.toString());
    if (str == "") {
        return "";
    }

    str = str.replace(/۰/g, 0);
    str = str.replace(/۱/g, 1);
    str = str.replace(/۲/g, 2);
    str = str.replace(/۳/g, 3);
    str = str.replace(/۴/g, 4);
    str = str.replace(/۵/g, 5);
    str = str.replace(/۶/g, 6);
    str = str.replace(/۷/g, 7);
    str = str.replace(/۸/g, 8);
    str = str.replace(/۹/g, 9);

    return str;
}

const toFaNumber = function (number) {
    if (number == undefined) {
        return '';
    }
    let str = $.trim(number.toString());
    if (str == "") {
        return "";
    }

    str = str.replace(/0/g, '۰');
    str = str.replace(/1/g, '۱');
    str = str.replace(/2/g, '۲');
    str = str.replace(/3/g, '۳');
    str = str.replace(/4/g, '۴');
    str = str.replace(/5/g, '۵');
    str = str.replace(/6/g, '۶');
    str = str.replace(/7/g, '۷');
    str = str.replace(/8/g, '۸');
    str = str.replace(/9/g, '۹');

    return str;
}

const updateOtpInput = function () {
    let otpInput = $('input[name=otp]');
    otpInput.val('');

    $('form input.jump-next-input').each(function (index, elm) {
        if (elm.value) {
            otpInput.val(otpInput.val() + elm.value)
        }
    })
}

const toNumberFormat = function (elm) {
    // Get the value.
    let input = elm.val();
    input = input.replace(/[\D\s\._\-]+/g, "");
    input = input ? parseInt(input, 10) : 'a';

    elm.val(function () {
        return (input === 'a') ? "" : input.toLocaleString('en-US');
    });
}

const setQueryParam = function (url, name, value) {
    urlObject = new URL(url);

    if (value == '') {
        urlObject.searchParams.delete(name);
    }else {
        urlObject.searchParams.set(name, value);
    }

    return urlObject.href;
}

function generateRandomString(length, justLowerCase = false) {
    let result = '';
    let characters;
    if (justLowerCase == true) {
        characters = 'abcdefghijklmnopqrstuvwxyz';
    } else {
        characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    }
    const charactersLength = characters.length;
    let counter = 0;
    while (counter < length) {
        result += characters.charAt(Math.floor(Math.random() * charactersLength));
        counter += 1;
    }
    return result;
}

function generateRandomNumber(min, max) { // min and max included
    return Math.floor(Math.random() * (max - min + 1) + min)
}

const dd = function (data) {
    console.log(data);
}

const Utils = {
    handleAjaxForm: function (formTag) {
        const ajaxForm = new AjaxForm(formTag);
        if (formTag.find('.just-validate-error-field').length > 0) {
            return false;
        }
        ajaxForm.beforeFilesUpload(function () {
            let closure = formTag.data('before-send');
            if (closure && window[closure]) {
                window[closure]({tag: formTag})
            }
            ajaxForm.form.find('button:not([type=button]),[type=submit]').addClass('spinner-left');
        });
        ajaxForm.onFailedFileUpload(function (error) {
            ajaxForm.form.find('button:not([type=button]),[type=submit]').removeClass('spinner-left');
            ajaxForm.form.find('input[type=file]').addClass('is-invalid');
            ajaxForm.form.find('.upload-progress').remove();
            if (JSON.parse(error.response).message) {
                toast(JSON.parse(error.response).message, 'danger')
            }
        });
        ajaxForm.afterFileUpload(function () {
            // after files upload
        });
        ajaxForm.onSuccess(function (response) {
            ajaxForm.form.find('button:not([type=button]),[type=submit]').removeClass('spinner-left');
            ajaxForm.form.find('.upload-progress').remove();
            if (response.message) {
                toast(response.message)
            }
            switch (ajaxForm.afterSuccessAction) {
                case 'closure' :
                    let fnName = formTag.data('fn');
                    if (fnName && window[fnName]) {
                        window[fnName](({"tag": formTag, "response": response.data}));
                    } else {
                        alert('تابع پاس داده شده معتبر نمی باشد.');
                    }
                    break;
                case 'hide-modal':
                    setTimeout(function () {
                        ajaxForm.form.closest('.modal').hide()
                    }, 1000)
                    break
                case 'hide-form':
                    ajaxForm.form.delay(1000).slideUp(500)
                    break
                case 'refresh':
                    let redirect_to = window.location.href,
                        customUrl = ajaxForm.form.find('input[name=backurl]').val();

                    if (Utils.isURL(customUrl)) {
                        redirect_to = customUrl
                    }
                    if (response.data && response.data.backUrl) {
                        redirect_to = response.data.backUrl
                    }
                    setTimeout(function () {
                        if (redirect_to.includes('#')) {
                            location.replace(redirect_to);
                            location.reload();
                        } else {
                            location.replace(redirect_to);
                        }
                    }, 700)
                    break
                case 'reset':
                    ajaxForm.form.trigger('reset');
                    ajaxForm.form.find('.ql-editor').html('');
                    break
                case 'replace':
                    Utils.closeAllModals();
                    $(formTag.data('target')).css('opacity', 1).html(response.data.html);
                    break;
                case 'append':
                    Utils.closeAllModals();
                    $(formTag.data('target')).css('opacity', 1).append(response.data.html);
                    break;
                case 'wizard':
                    formTag.closest('.wizard-item').hide().fadeOut();
                    let wizard = $(formTag.attr("data-wizard"));
                    wizard.trigger('reset');
                    wizard.hide().fadeIn().css('display', '-webkit-flex').css('display', 'flex');
                    wizard.find('[data-jsc=countdown]').text(parseInt(wizard.find('[data-jsc=countdown]').data('start')));
                    break;
            }
            if (ajaxForm.form.is('[data-echo]') && ajaxForm.form.attr('data-echo') === 1) {
                console.log(response)
            }
        });
        ajaxForm.onError(function (response) {
            ajaxForm.form.find('button:not([type=button]),[type=submit]').removeClass('spinner-left');
            ajaxForm.form.find('.upload-progress').remove();
            ajaxForm.reset();
            switch (ajaxForm.form.data('after-success')) {
                case 'wizard':
                    if (ajaxForm.form.data('stable') === true) {
                        break;
                    }
                    ajaxForm.form.closest('.wizard-item').hide().fadeOut();
                    let wizard = ajaxForm.form.attr("data-wizard");
                    $(wizard).hide().fadeIn().css('display', '-webkit-flex').css('display', 'flex');
                    break;
                case 'replace':
                    $(formTag.data('target')).css('opacity', 1);
                    break;
            }
            let fnName = ajaxForm.form.data('after-failed');
            if (fnName && window[fnName]) {
                window[fnName](({"tag": formTag, "response": response.responseJSON ?? null}));
            }
            if (response.responseJSON && formTag.data('without-toast') != true) {
                Utils.dumpErrors(response.responseJSON.message)
                if (ajaxForm.form.is('[data-echo]') && ajaxForm.form.attr('data-echo') === 1) {
                    console.log(response.responseJSON)
                }
            }
        })
        ajaxForm.submit();
    },
    handleAjaxRequest: function (tag) {
        let closure = tag.data('before-send');
        if (closure && window[closure]) {
            window[closure]({tag: tag})
        }

        const data = JSON.parse(tag.attr('data-ajax') ?? tag.attr('data-ajax_request')),
            route = data.route,
            method = tag.data('method') ?? 'post',
            action = tag.data('after-success');

        if (tag.data('jsc') == 'ajax-request-onChange' || tag.data('jsc') == 'ajax-request-onkeyup') {
            let name = tag.attr('name');
            data[name] = tag.val();
        }

        let target = tag.closest(tag.data('target'));
        if (target.length == 0) {
            target = tag.closest('form').find(tag.data('target'));
        }

        if (tag.data('confirm') === 1) {
            if (!confirm('آیا از انجام این مورد مطمئن هستید؟')) {
                return false;
            }
        }

        switch (action) {
            case 'replace':
            case 'append':
                if (target.length === 0) {
                    target = $(tag.data('target'));
                    if (target.length === 0) {
                        toast('سلکتور تنظیم شده ' + tag.data('target') + ' صحیح نمی باشد.', 'danger');
                        return false
                    }
                }
                break;
            case 'like':
                tag.find('.message').addClass("message-motion");
                tag.find('.bubble').addClass("bubble-motion");
                break;
        }

        if (tag.attr('data-stable') !== 'true') {
            tag.css('opacity', 0.5);
            tag.addClass('spinner-left');
        }

        if (!data._token) {
            data._token = Utils.getCsrfToken();
        }

        $.ajax({
            url: route,
            data: data,
            method: method,
            success: function (response) {
                tag.removeClass('spinner-left');
                if (response.message) {
                    toast(response.message)
                }
                tag.css('opacity', 1);
                switch (action) {
                    case 'closure' :
                        let fnName = tag.data('fn');
                        if (fnName && window[fnName]) {
                            window[fnName](({"tag": tag, "response": response.data}));
                        } else {
                            alert('تابع پاس داده شده معتبر نمی باشد.');
                        }
                        break;
                    case 'refresh':
                        let redirect_to = window.location.href;
                        if (tag.data('backurl')) {
                            redirect_to = tag.data('backurl');
                        }
                        if (response.data.backUrl) {
                            redirect_to = response.data.backUrl
                        }
                        setTimeout(function () {
                            location.replace(redirect_to);
                        }, 700);
                        break;
                    case 'replace':
                        target.html(response.data.html);
                        target.trigger('change');
                        if (target.hasClass('modal') && target.css('display') != 'flex') {
                            target.trigger('open-modal');
                        }
                        break;
                    case 'append':
                        target.append(response.data.html);
                        target.trigger('change');
                        break;
                    case 'like':
                        let likeCounter = tag.find('.count'),
                            likeCount = likeCounter.data('count');
                        if (tag.hasClass('active')) {
                            likeCounter.data('count', --likeCount);
                            likeCounter.text(likeCount);
                            tag.removeClass('active');
                        } else {
                            likeCounter.data('count', ++likeCount);
                            likeCounter.text(likeCount);
                            tag.addClass('active');
                        }
                        setTimeout(() => {
                            tag.find('.message').removeClass("message-motion");
                            tag.find('.bubble').removeClass("bubble-motion");
                            target.html(response.data.html);
                        }, 800);
                        break;
                    case 'bookmark':
                        if (tag.hasClass('si-bookmark-plus-r')) {
                            tag.removeClass('si-bookmark-plus-r').addClass('si-bookmark-plus')
                        } else {
                            tag.removeClass('si-bookmark-plus').addClass('si-bookmark-plus-r')
                        }
                        break;
                    case 'wizard':
                        tag.closest('.wizard-item').hide().fadeOut();
                        let wizard = $(tag.attr("data-wizard"));
                        wizard.trigger('reset');
                        wizard.hide().fadeIn().css('display', '-webkit-flex').css('display', 'flex');
                        wizard.find('[data-jsc=countdown]').text(parseInt(wizard.find('[data-jsc=countdown]').data('start')));
                        break;
                }
                if ($.isFunction('select2')) {
                    $('select.select2').select2({
                        placeholder: 'انتخاب کنید'
                    });
                }
            },
            error: function (response) {
                target.css('opacity', 1);
                tag.css('opacity', 1);
                switch (tag.data('after-success')) {
                    case 'wizard':
                        if (tag.data('stable') === true) {
                            break;
                        }
                        tag.closest('.wizard-item').hide().fadeOut();
                        let wizard = tag.attr("data-wizard");
                        $(wizard).hide().fadeIn().css('display', '-webkit-flex').css('display', 'flex');
                        break;
                }
                let fnName = tag.data('after-failed');
                if (fnName && window[fnName]) {
                    window[fnName](({"tag": tag, "response": response.responseJSON.data}));
                }
                if (response.responseJSON.data && response.responseJSON.data.backUrl != undefined) {
                    setTimeout(function () {
                        location.replace(response.responseJSON.data.backUrl);
                    }, 700);
                }
                if (data.action == 'replace') {
                    toast('خطایی در دریافت و رندر اطلاعات رخ داده است', 'danger');
                    return;
                }
                if (response.responseJSON) {
                    Utils.dumpErrors(response.responseJSON.message)
                }
                tag.removeClass('spinner-left');
            }
        })
    },
    isURL: function (url) {
        let pattern = new RegExp('^(https?:\\/\\/)?' + // protocol
            '((([a-z\\d]([a-z\\d-]*[a-z\\d])*)\\.)+[a-z]{2,}|' + // domain name
            '((\\d{1,3}\\.){3}\\d{1,3}))' + // OR ip (v4) address
            '(\\:\\d+)?(\\/[-a-z\\d%_.~+]*)*' + // port and path
            '(\\?[;&a-z\\d%_.~+=-]*)?' + // query string
            '(\\#[-a-z\\d_]*)?$', 'i'); // fragment locator

        return !!pattern.test(url);
    },
    dumpErrors: function (error) {
        if (error === undefined || error.message === null) {
            toast('مشکلی رخ داده است، لطفا مجددا تلاش کنید.', 'danger');
        } else if (error.constructor === "text".constructor) {
            toast(error, 'danger');
        } else if (error.constructor === ({}).constructor) {
            let messages = Object.keys(error).map((key) => [Number(key), error[key]]);
            messages.forEach(function (message) {
                Utils.dumpErrors(message);
            })
        } else if (error.constructor === [].constructor) {
            error.forEach(function (message) {
                toast(message, 'danger');
            })
        }
    },
    closeAllModals: function () {
        $("[data-jsc^=modal]").blur();
        $('.modal').css('display', 'none');
    },
    closeNotStableModals: function () {
        $("[data-jsc^=modal]").blur();
        $('.modal:not(.stable)').css('display', 'none');
    },
    closeAllFooters: function () {
        $('.list-row').removeClass('active');
        $('.list-row .footer').hide().removeClass('active');
        $(".list-row [data-jsc^=footer]").removeClass('active');
    },
    closeAllDropdown: function () {
        $('.dropdown').removeClass('show')
    },
    getCsrfToken: function () {
        return $('meta[name=_token]').attr('content');
    }
};

const GalleryUtils = {
    changeScreen: function (gallery, _this) {
        let screenImg = gallery.find('.media-gallery .screen img');

        screenImg.parent().addClass('spinner-center')
        screenImg.attr('src', _this.data('img'));
        gallery.find('.thumbnails .item').removeClass('active');
        _this.parent().addClass('active');
    },
    changedGalleryScreen: function (_this) {
        $(_this).parent().removeClass('spinner-center')
    }
};
