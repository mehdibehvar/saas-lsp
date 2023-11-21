export const storage_action_url = (baseUrl = null) => {
    baseUrl = baseUrl ?? $('link#storage_url').attr('href');

    return baseUrl + '/process.php';
};

export default class FileUploader {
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
