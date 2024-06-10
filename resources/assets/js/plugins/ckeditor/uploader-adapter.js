import { request } from "../../app/utilities/httpClient/httpClient";

class CKEditorUploadAdapter {
    constructor(loader, options) {
        // The file loader instance to use during the upload.
        this.loader = loader;
        this.options = options;
    }

    // Starts the upload process.
    upload() {
        return this.loader.file.then(
            (file) =>
                new Promise(async (resolve, reject) => {
                    const response = await this.uploadFile(file).then(
                        null,
                        function () {
                            reject("فایل آپلود نشد!");
                        }
                    );

                    await this.storeAttachment({
                        file: response.data.data,
                        title: file.name,
                        entity_type: this.options.entity_type,
                        entity_id: this.options.entity_id,
                    }).then(null, function () {
                        reject("اطلاعات فایل ذخیره نشد!");
                    });

                    resolve({ default: response.data.data.url });
                })
        );
    }

    async uploadFile(file) {
        return new Promise((resolve, reject) => {
            const loader = this.loader;
            let formData = new FormData();
            formData.append("file", file);
            formData.append("api_key", this.options.uploaderApiKey);
            formData.append("entity_type", this.options.entity_type);
            formData.append("entity_id", this.options.entity_id);
            const url = this.options.uploaderUrl + "/process.php";
            request("POST", url, formData, {
                headers: {
                    "Content-Type": false,
                    crossDomain: true,
                    processData: false,
                    // "Access-Control-Allow-Origin": "*",
                    "Access-Control-Allow-Credentials": false,
                },
                onUploadProgress: (evt) => {
                    if (evt.event.lengthComputable) {
                        loader.uploadTotal = evt.total;
                        loader.uploaded = evt.loaded;
                    }
                }
            })
                .then((response) => {
                    const responseData = response.data;
                    if (!responseData || responseData.error) {
                        reject(
                            responseData && responseData.error
                                ? responseData.error.message
                                : "آپلود انجام نشد!"
                        );
                    } else {
                        resolve(responseData);
                    }
                })
                .catch((error) => {
                    reject(
                        error.response &&
                            error.response.data &&
                            error.response.data.error
                            ? error.response.data.error.message
                            : "آپلود انجام نشد!"
                    );
                });
        });
    }

    async storeAttachment(data) {
        try {
            const response = await request(
                "POST",
                this.options.storeAttachmentUrl,
                data
            );

            return "اطلاعات فایل با موفقیت در دیتابیس ذخیره شد.";
        } catch (error) {
            return error &&
                error.response &&
                error.response.data &&
                error.response.data.error
                ? error.response.data.error.message
                : "اطلاعات فایل در دیتابیس ذخیره نشد!";
        }
    }
    // Aborts the upload process.
    abort() {
        if (this.xhr) {
            this.xhr.abort();
        }
    }
}

export function CKEditorUploadAdapterPlugin(editor) {
    editor.plugins.get("FileRepository").createUploadAdapter = (loader) => {
        let options = editor.config.get("fileUploadAdapter");

        // Configure the URL to the upload script in your back-end here!
        return new CKEditorUploadAdapter(loader, options);
    };
}
