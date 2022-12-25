const $ = window.jQuery || window.$
const UPLOAD_URL = 'http://uploader.localhost/';

$(document).ready(function ($) {
    $(document).on('click', '[data-ajax]', function (e) {
        e.preventDefault();

        const tag = $(this),
            data = JSON.parse(tag.attr('data-ajax')),
            target = $('#' + data.target_id);


        if (data.confirm === 1) {
            if (!confirm('آیا از انجام این مورد مطمئن هستید؟')) {
                return false;
            }
        }

        if (data.action === 'replace') {
            if (target.length === 0) {
                alert('آیدی تگ مقصد را برای آپدیت محتوا به درستی وارد کنید.\nآیدی ' + data.target_id + 'وجود ندارد.')
                return false
            }
            target.css('opacity', 0.5)
        } else {
            Toast.fire({
                title: 'در حال ارسال ...',
                timer: 7000
            })
            tag.css('opacity', 0.5)
        }


        $.ajax({
            url: data.route,
            data: data,
            method: 'post',
            success: function (response) {
                if (data.action === 'replace') {
                    target.css('opacity', 1).html(response);
                    return;
                }
                Toast.fire({
                    icon: (response.success) ? 'success' : 'error',
                    title: response.message,
                    timerProgressBar: false
                })
                if (tag.is('[data-refresh]') && response.success) {
                    setTimeout(function () {
                        location.reload()
                    }, 700)
                }
                tag.css('opacity', 1)
            },
            error: function (response) {
                target.css('opacity', 1);
                tag.css('opacity', 1);
                if (data.action == 'replace') {
                    Toast.fire({
                        icon: 'error',
                        title: 'خطایی در دریافت و رندر اطلاعات رخ داده است',
                        timerProgressBar: false
                    });
                    return;
                }
                Toast.fire({
                    icon: 'error',
                    title: response.responseJSON.message,
                    timerProgressBar: false
                });
            }
        })
    });

    $(document).on('submit', 'form.ajax-form', function (e) {
        e.preventDefault();
        const formTag = $(this);
        const ajaxForm = new AjaxForm(formTag);
        if (formTag.find('.just-validate-error-field').length > 0) {
            return false;
        }
        ajaxForm.beforeFilesUpload(function () {
            ajaxForm.form.find('button[type=submit]').addClass('spinner-left');
            console.log('before files upload');
        });
        ajaxForm.onFailedFileUpload(function (error) {
            let response = JSON.parse(error.response),
                msg = error.name + ' به دلیل ' + '" ' + response.message + ' "' + ' آپلود نشد.';
            ajaxForm.responseWrapper.addClass('text-danger').html(msg)
        });
        ajaxForm.afterFileUpload(function () {
            console.log('after files upload');
        });
        ajaxForm.onSuccess(function (response) {
            ajaxForm.form.find('button[type=submit]').removeClass('spinner-left');
            ajaxForm.responseWrapper.addClass('text-success').html(response.message)
            switch (ajaxForm.afterSuccessAction) {
                case 'hide-modal':
                    setTimeout(function () {
                        ajaxForm.form.closest('.modal').modal('hide')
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
                    setTimeout(function () {
                        location.replace(redirect_to);
                    }, 700)
                    break
                case 'reset':
                    ajaxForm.form.trigger('reset');
                    ajaxForm.form.find('.ql-editor').html('');
                    break
            }
            if (ajaxForm.form.is('[data-echo]') && ajaxForm.form.attr('data-echo') === 1) {
                ajaxForm.responseWrapper.html("<pre style='direction:ltr;text-align:left;unicode-bidi: embed;'>" + JSON.stringify(response) + '</pre>');
            }
        });
        ajaxForm.submit();

    });

    $(document).on('click', '.copy-text', function (e) {
        e.preventDefault();
        try {
            let _this = $(this),
                value = _this.attr('data-value'),
                tempInput = document.createElement("input");

            tempInput.value = value;
            document.body.querySelector('.dash-screen').append(tempInput);
            tempInput.select();
            document.execCommand("copy");
            tempInput.remove();
            _this.addClass("text-success");
            setTimeout(function () {
                _this.removeClass("text-success");
            }, 1000)
        } catch (e) {
        }
    });
});

class AjaxForm {
    constructor(form) {
        this.form = form;
        this.responseWrapper = form.find('.ajax-response');
        this.afterSuccessAction = form.attr('data-after-success');
        this.beforeFilesUploadHandler = null;
        this.afterFilesUploadHandler = null;
        this.onSuccessHandler = null;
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
        this.responseWrapper
            .removeClass('text-success')
            .removeClass('text-danger')
            .html('');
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
        $.ajax({
            url: _this.form.attr('action'),
            method: _this.form.attr('method'),
            data: formPayload,
            processData: false,
            contentType: false,
            success: this.onSuccessHandler,
            error: function (response) {
                _this.form.find('button[type=submit]').removeClass('spinner-left');
                _this.responseWrapper.reset();
                _this.responseWrapper.addClass('text-danger');
                Utils.dumpErrors(_this.responseWrapper, response.responseJSON.message)

                if (_this.form.is('[data-echo]') && _this.form.attr('data-echo') === 1) {
                    _this.responseWrapper.html("<pre style='direction:ltr;text-align:left;unicode-bidi: embed;'>" + JSON.stringify(response.responseJSON) + '</pre>');
                }
            },
        })
    }

    onSuccess(callback) {
        this.onSuccessHandler = callback;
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
        this.uploader.upload(UPLOAD_URL, file, this.form);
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

const Utils = {
    isURL: function (url) {
        let pattern = new RegExp('^(https?:\\/\\/)?' + // protocol
            '((([a-z\\d]([a-z\\d-]*[a-z\\d])*)\\.)+[a-z]{2,}|' + // domain name
            '((\\d{1,3}\\.){3}\\d{1,3}))' + // OR ip (v4) address
            '(\\:\\d+)?(\\/[-a-z\\d%_.~+]*)*' + // port and path
            '(\\?[;&a-z\\d%_.~+=-]*)?' + // query string
            '(\\#[-a-z\\d_]*)?$', 'i'); // fragment locator

        return !!pattern.test(url);
    },
    dumpErrors: function (responseWrapper, error) {
        if (error === undefined || error.message === null) {
            responseWrapper.html('مشکلی رخ داده است، لطفا مجددا تلاش کنید.');
        }
        else if (error.constructor === "text".constructor) {
            responseWrapper.html(error);
        }
        else if (error.constructor === ({}).constructor) {
            let messages = Object.keys(error).map((key) => [Number(key), error[key]]);
            messages.forEach(function (message) {
                Utils.dumpErrors(responseWrapper, message);
            })
        }
        else if (error.constructor === [].constructor) {
            error.forEach(function (message) {
                Utils.dumpErrors(responseWrapper, message);
            })
        }
    }
};

$('.sidebar-toggle').click(function () {
    $('body').toggleClass('sidebar-expanded');
});

const navbar_search = $('.navbar-search');
const navbar_search_input = $('.navbar-search input');
$(navbar_search_input).focus(function () {
    navbar_search.addClass('focus');
});


$('.dropdown').click(function () {
    $(this).toggleClass('show');
});

$('.accordions .accordion .label').click(function () {
    $(this).closest('.accordion').toggleClass('expanded');
    $('.accordions .accordion').not($(this).closest('.accordion')).removeClass('expanded');
});
$('.search-box .search-btn').click(function () {
    $(this).closest('.search-box').addClass('active');
    $(this).closest('.search-box').find('input').focus();
});
$('.search-box .close-btn').click(function () {
    $(this).closest('.search-box').removeClass('active');
});
$('.filter-btn').click(function () {
    $('.filter-content').toggleClass('d-none');
});
$('.drawer-section-btn').click(function () {
    $('.drawer-section').toggleClass('active');
});

$('.input input,.input textarea').focus(function () {
    $(this).closest('.input').addClass('focus');
}).focusout(function () {
    if ($(this).val() == '') {
        $(this).closest('.input').removeClass('focus');
        $(this).closest('.input').removeClass('not_empty');
    }
});
$(document).ready(function () {
    $('.input input,.input textarea').each(function () {
        if ($(this).val() != '') {
            $(this).closest('.input').addClass('not_empty');
        }
    });

});

$('.collapse-btn').click(function () {
    $(this).closest('.collapse').toggleClass('collapsed');
});
