<template>
    <div class="modal stable" id="attachment-modal">
        <div class="card" id="item_attachments_frm">
            <div class="header text-success">
                <i class="icon si-paperclip-r"></i>
                <span class="truncate">
                پیوست ها:
            <span class="text-secondary">{{ fields.title }}</span>
            </span>
                <i class="close si-cross-r"></i>
            </div>
            <div>
                <div class="row">
                    <div class="col-12">
                        <template v-for="(upload_type,key,index) in this.$parent.$data.fields.upload_types">
                            <label class="ms-3" onclick="$('#ati').val('')">
                                <input type="radio" name="file_type" :value="upload_type" v-model="attachment.type">
                                {{ key }}
                            </label>
                        </template>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-sm-4">
                        <div class="input">
                            <input type="text" name="title" id="ati" v-model="attachment.title" autocomplete="off">
                            <label>عنوان پیوست</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-4 col-6">
                        <input type="file" class="d-none" name="file" id="file-input">
                        <label class="btn w-100" for="file-input" id="file-label">
                            <i class="si-plus-r"></i> انتخاب فایل
                        </label>
                    </div>
                    <div class="col-md-3 col-sm-4 col-6">
                        <button @click="upload()" class="btn-success w-100" id="upload-attachment-file">
                            <i class="si-export-r"></i> شروع آپلود
                        </button>
                    </div>
                    <div class="col-md-12" v-if="uploadPercent>0">
                        <div class="progress me-auto w-100">
                            <div class="progress-bar" style="--bg:var(--primary)"
                                 :style="{width:uploadPercent + '%'}"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer flex-column align-items-start px-0 pt-2 pt-sm-4">
                <span class="px-4">فایل های الصاق شده:</span>
                <table class="flex-align-item-center sm">
                    <tbody>
                    <template v-for="(attach,index) in attachments">
                        <tr class="text-secondary-70">
                            <td class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <span style="margin-right:10px;">{{ attach.title }}</span>
                                </div>
                                <div>
                                    <i @click="removeAttachment(attach,index)" class="btn-circle sm si-trash-2"></i>
                                </div>
                            </td>
                        </tr>
                    </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return this.initialState();
    },
    methods: {
        initialState() {
            return {
                productItemId: null,
                uploadPercent: 0,
                attachment: {
                    title: '',
                    type: 1,
                },
                attachments: [],
                fields: {
                    id: 0,
                    title: '',
                }
            }
        },
        show() {
            let modal = $('#attachment-modal');
            if (modal.hasClass('show')) {
                modal.removeClass('show');
            }
            modal.addClass('show');
            modal.show();
        },
        upload() {
            const onUploadProgress = (progressEvent) => {
                const {loaded, total} = progressEvent;
                let percent = Math.floor((loaded * 100) / total);
                if (percent <= 100) {
                    console.log(`${loaded} bytes of ${total} bytes. ${percent}%`);
                    this.uploadPercent = percent;
                }
            };
            let self = this;
            if (self.attachment.title.length === 0) {
                this.toast.error("لطفا عنوان پیوست را وارد کنید");
                return false;
            }
            let parentData = self.$parent.$data;
            const file = document.getElementById("file-input").files[0];
            const storageUrl = $('link#storage_url').attr('href');
            const formData = new FormData();
            formData.append("file", file);
            formData.append("api_key", parentData.fields.storage_api_key);
            new Promise((resolve, reject) => {
                $.ajax({
                    url: storageUrl,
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
            }).then(res => {
                axios.post(`/api/v1/lms/product-item/${self.fields.id}/attachments`, {
                    title: self.attachment.title,
                    type: self.attachment.type,
                    file: JSON.stringify(res.data.data),
                }, {
                    headers: {
                        'Authorization': `Bearer ${parentData.authToken}`
                    }
                }).then(res => {
                    self.uploadPercent = 0;
                    this.toast.success(res.data.message);
                    self.attachment.title = "";
                    file.value = null;
                    self.attachments.push(res.data.data.attachment);
                }, res => {
                    self.uploadPercent = 0;
                    if (res.response.status === 422) {
                        let messages = res.response.data.data;
                        for (const index in messages) {
                            this.toast.error(messages[index][0]);
                        }
                    } else {
                        this.toast.error('خطایی رخ داده است');
                    }
                });
            }, res => {
                self.uploadPercent = 0;
                if (res.response.status === 422) {
                    let messages = res.response.data.data;
                    for (const index in messages) {
                        this.toast.error(messages[index][0]);
                    }
                } else {
                    this.toast.error('خطایی رخ داده است');
                }
            });
        },
        async forceRender() {
            Object.assign(this.$data, this.initialState());
        },
        assignEditFields(fields) {
            this.show();
            Object.assign(this.$data.fields, fields);
            this.getAttachments();
        },
        getAttachments() {
            let self = this;
            let parentData = self.$parent.$data;
            parentData.isLoading = true;
            axios.get(`/api/v1/lms/product-item/${self.fields.id}/attachments`, {
                headers: {
                    'Authorization': `Bearer ${parentData.authToken}`
                }
            }).then((res) => {
                parentData.isLoading = false;
                self.attachments = res.data.data;
            }, res => {
                parentData.isLoading = false;
                this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
            })
        },
        removeAttachment(attachment, index) {
            let self = this;
            this.$confirm.require({
                message: 'آیا می خواهید حذف کنید ؟',
                header: 'حدف',
                icon: 'pi pi-exclamation-triangle',
                accept: () => {
                    let parentData = self.$parent.$data;
                    parentData.isLoading = true;
                    axios.delete(`/api/v1/lms/product-item/${self.fields.id}/attachments`, {
                        data: {
                            attachment_id: attachment.id
                        },
                        headers: {
                            'Authorization': `Bearer ${parentData.authToken}`
                        }
                    }).then((res) => {
                        parentData.isLoading = false;
                        self.attachments.splice(index, 1);
                    }, res => {
                        parentData.isLoading = false;
                        this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
                    })
                },
            });
        }
    }
}
</script>

<style scoped>

</style>
