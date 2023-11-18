import ClassicEditor from '@ckeditor/ckeditor5-build-classic';

class CKEditorUploadAdapter {
    constructor(loader, options) {
        // The file loader instance to use during the upload.
        this.loader = loader;
        this.options = options;
    }

    // Starts the upload process.
    upload() {
        return this.loader.file
            .then(file => new Promise(async (resolve, reject) => {
                const response = await this.uploadFile(file).then(null, function () {
                    reject('فایل آپلود نشد!')
                });

                await this.storeAttachment({
                    file: response.data.data,
                    title: file.name,
                    entity_type: this.options.entity_type,
                    entity_id: this.options.entity_id,
                }).then(null, function () {
                    reject('اطلاعات فایل ذخیره نشد!')
                });

                resolve({ default: response.data.data.url });
            }));
    }

    async uploadFile(file) {
        return new Promise((resolve, reject) => {
            const loader = this.loader;
            let formData = new FormData();
            formData.append('file', file);
            formData.append('api_key', this.options.uploaderApiKey)

            $.ajax({
                url: this.options.uploaderUrl + '/process.php',
                headers: {},
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                crossDomain: true,
                beforeSend: function (xhr) {
                    xhr.withCredentials = true
                },
                xhr: function () {
                    const xhr = new window.XMLHttpRequest()
                    xhr.addEventListener('load', () => {
                        const response = JSON.parse(xhr.response);
                        if (!response || response.error) {
                            return reject(response && response.error ? response.error.message : 'آپلود انجام نشد!');
                        }
                        resolve(response);
                    });

                    if (xhr.upload) {
                        xhr.upload.addEventListener('progress', evt => {
                            if (evt.lengthComputable) {
                                loader.uploadTotal = evt.total;
                                loader.uploaded = evt.loaded;
                            }
                        });
                    }

                    return xhr
                }
            });
        });
    }

    async storeAttachment(data) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: this.options.storeAttachmentUrl,
                headers: {
                    Authorization: 'Bearer ' + this.options.bearer_token,
                },
                type: 'POST',
                data: data,
                success: function (response) {
                    resolve('اطلاعات فایل با موفقیت در دیتابیس ذخیره شد.')
                },
                error: function (response) {
                    reject(response && response.error ? response.error.message : 'اطلاعات فایل در دیتابیس دخیره نشد!');
                }
            });
        });
    }

    // Aborts the upload process.
    abort() {
        if (this.xhr) {
            this.xhr.abort();
        }
    }
}

function CKEditorUploadAdapterPlugin(editor) {
    editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
        let options = editor.config.get('fileUploadAdapter');

        // Configure the URL to the upload script in your back-end here!
        return new CKEditorUploadAdapter(loader, options);
    };
}

export const initCkeditor = (uploaderUrl, uploaderApiKey, attachmentStoreUrl, BearerToken) => {
    document.querySelectorAll('.editor').forEach(function (elm) {
        ClassicEditor
            .create(elm, {
                extraPlugins: [CKEditorUploadAdapterPlugin],
                image: {
                    upload: {
                        types: ['jpeg', 'png', 'jpg', 'gif', 'webp', 'svg'],
                    }
                },
                video: {
                    upload: {
                        // TODO: check video mimetypes.
                        types: ['mp4'],
                    }
                },
                fileUploadAdapter: {
                    uploaderUrl: uploaderUrl,
                    uploaderApiKey: uploaderApiKey,
                    storeAttachmentUrl: attachmentStoreUrl,
                    bearer_token: BearerToken,
                    entity_type: $(elm).data('et'),
                    entity_id: $(elm).data('ei'),
                },
                alignment: {
                    options: [
                        { name: 'left', className: 'ltr' },
                        { name: 'right', className: 'rtl' },
                        { name: 'center', className: 'text-center' },
                        { name: 'justify', className: 'text-justify' },
                    ]
                },
            })
            .then(editor => {
                window.editor = editor;
            })
            .catch(error => {
                console.error(error.stack);
            });
    });
};


    if (document.getElementById('initCkeditor_script')) {
        const initItems = JSON.parse(document.getElementById('initCkeditor_script')
            .dataset.json);

        initCkeditor(initItems.item1, initItems.item2, initItems.item3, initItems.item4);
    }
