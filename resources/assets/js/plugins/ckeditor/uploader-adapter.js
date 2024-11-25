import {request} from "../../app/utilities/httpClient/httpClient";
import {uploadApi} from "../../app/utilities/apiPath";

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

                    resolve({default: response?.result.url});
                })
        );
    }

    async uploadFile(file) {
        return new Promise((resolve, reject) => {
            const loader = this.loader;
            let formData = new FormData();
            formData.append("file", file);
            formData.append("collection_name", "ckeditor")
            let url;

            if (this.options.entity_type) {
                url = uploadApi(
                    'core.media.api.admin.v3.media.store',
                    {entityType: this.options.entity_type, entityId: this.options.entity_id}
                );
                formData.append("clear_media", 0)
            } else if (this.options.unique_id) {
                url = uploadApi('core.media.api.admin.v3.media.fake_store');
                formData.append("unique_id", this.options.unique_id);
            } else {
                throw Error("form data is invalid");
            }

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

    abort() {
        if (this.xhr) {
            this.xhr.abort();
        }
    }
}

export function CKEditorUploadAdapterPlugin(editor, options) {
    editor.plugins.get("FileRepository").createUploadAdapter = (loader) => {
        // Configure the URL to the upload script in your back-end here!
        return new CKEditorUploadAdapter(loader, options);
    };
}
export function vueCKEditorUploadAdapterPlugin(editor) {
    editor.plugins.get("FileRepository").createUploadAdapter = (loader) => {
        // Configure the URL to the upload script in your back-end here!
        return new CKEditorUploadAdapter(loader,editor.config.get("fileUploadAdapter"));
    };
}