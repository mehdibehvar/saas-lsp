import {Utils} from './utils.js';
import Attachment from './attachment.js';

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
        const matchedFiles = this.form.find('input[type="file"]:not([upload="false"])');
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

$(function () {
    // Form ajax
    $(document).on('submit', '[data-jsc=ajax-form], [data-jsc=ajax-form-onChange]', function (e) {
        e.preventDefault();
        let form = $(this);
        if (form.data('after-success') === 'replace' && form.attr('data-stable') !== 'true') {
            $(form.data('target')).css('opacity', .4);
        }
        let ajaxForm = new AjaxForm(form);
        Utils.handleAjaxForm(ajaxForm);
    });

    $(document).on('change', '[data-jsc=ajax-form-onChange]', function (e) {
        e.preventDefault();
        $(this).trigger('submit')
    });
});
