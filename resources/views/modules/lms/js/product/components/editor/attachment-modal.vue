<template>
    <div class="modal stable" id="attachment-modal">
        <div class="card" id="item_attachments_frm">
            <div class="header text-primary">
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
                                <input @input="changeAttachmentType(upload_type)" type="radio" name="file_type"
                                       :value="upload_type"
                                       v-model="attachment.type">
                                {{ key }}
                            </label>
                        </template>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-sm-4">
                        <div class="input-group">
                            <label>عنوان پیوست</label>
                            <input type="text"
                                   name="title" id="ati" v-model="attachment.title" autocomplete="off">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-4 col-6">
                        <input type="file" class="d-none" name="file" id="file-input"
                               :accept="types[attachment.type].accept">
                        <label class="btn w-100" for="file-input" id="file-label">
                            <i class="si-plus-r"></i> انتخاب فایل
                        </label>
                    </div>
                    <div class="col-md-3 col-sm-4 col-6">
                        <button @click="upload()" class="btn-success w-100" id="upload-attachment-file">
                            <i class="si-export-r"></i> شروع آپلود
                        </button>
                    </div>
                    <div class="col-md-12">
                        <div class="progress">
                            <div class="progress-bar" style="--bg:var(--primary)"
                                 :style="{width:uploadPercent + '%'}" v-if="uploadPercent>0">
                                % {{ uploadPercent }}
                            </div>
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
                                    <i :class="types[attach.type].icon"></i>
                                    <span style="margin-right:10px;font-weight:bold;">{{ attach.title }}</span>
                                    <span v-if="attach.duration !== null" class="me-3">زمان : {{
                                            convertTime(attach.duration)
                                        }}
                                    </span>
                                    <span v-if="attach.size !== null" class="me-4 rtl">حجم :
                                        <span class="ltr d-inline-flex">{{ convertSize(attach.size) }}</span>
                                    </span>
                                </div>
                                <div>
                                    <a :href="attach.full_url" target="_blank"><i class="btn-circle sm si-eye"></i></a>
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
                types: {
                    'main_video': {
                        'icon': 'si-play-circle',
                        'placeholder': 'ویدیو اصلی برای ',
                        'accept': "video/mp4,video/x-m4v,video/*",
                    },
                    'voice': {
                        'icon': 'si-mic-r',
                        'placeholder': 'فایل صوتی برای ',
                        'accept': 'audio/*',
                    },
                    'attachment': {
                        'icon': 'si-paperclip-2-r',
                        'placeholder': 'پیوست برای ',
                        'accept': '',
                    },
                    'answer': {
                        'icon': 'si-paperclip-2-r',
                        'placeholder': 'پیوست پاسخ برای ',
                        'accept': '',
                    },
                    'thumbnail': {
                        'icon': 'si-image-2-r',
                        'placeholder': 'تصویر شاخص برای ',
                        'accept': 'image/*',
                    },
                    'audio': {
                        'icon': 'si-paperclip-2-r',
                        'placeholder': 'فایل صوتی برای ',
                        'accept': '',
                    },
                    'video': {
                        'icon': 'si-play-circle',
                        'placeholder': 'پیوست برای ',
                        'accept': '',
                    },
                    'image': {
                        'icon': 'si-image-2-r',
                        'placeholder': 'تصویر برای ',
                        'accept': '',
                    },
                },
                productItemId: null,
                uploadPercent: 0,
                attachment: {
                    title: '',
                    type: 'main_video',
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
            const formData = new FormData();
            const storage_action_url = (baseUrl = null) => {
                baseUrl = baseUrl ?? $('link#storage_url').attr('href');

                return baseUrl + '/process.php';
            };
            formData.append("file", file);
            formData.append("api_key", parentData.fields.storage_api_key);
            axios.post(storage_action_url(), formData, {
                transformRequest: (data, headers) => {
                    if (headers.common != undefined) {
                        delete headers.common['X-Requested-With'];
                    } else {
                        delete headers['X-Requested-With']
                    }

                    return data;
                },
                headers: {
                    "Content-Type": "multipart/form-data",
                },
                onUploadProgress,
            }).then(res => {
                axios.post(`/api/v1/lms/product-item/${self.fields.id}/attachments`, {
                    title: self.attachment.title,
                    type: self.attachment.type,
                    file: JSON.stringify(res.data.data.data),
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
                console.log(res)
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
            this.changeAttachmentType('main_video');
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
                message: 'آیا از حذف این پیوست مطمئنید ؟‌',
                header: 'تاییدیه حذف',
                acceptLabel: 'بلی',
                rejectLabel: 'نه',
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
        },
        changeAttachmentType(type) {
            this.attachment.title = this.types[type].placeholder + this.fields.title
        },
        convertTime(duration) {
            let sec_num = parseInt(duration, 10); // don't forget the second param
            let hours = Math.floor(sec_num / 3600);
            let minutes = Math.floor((sec_num - (hours * 3600)) / 60);
            let seconds = sec_num - (hours * 3600) - (minutes * 60);

            if (hours < 10) {
                hours = "0" + hours;
            }
            if (minutes < 10) {
                minutes = "0" + minutes;
            }
            if (seconds < 10) {
                seconds = "0" + seconds;
            }
            return hours + ':' + minutes + ':' + seconds;
        },
        convertSize(bytes, decimals = 2) {
            if (!+bytes) return '0 Bytes'
            const k = 1024
            const dm = decimals < 0 ? 0 : decimals
            const sizes = ['B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB']
            const i = Math.floor(Math.log(bytes) / Math.log(k))
            return `${parseFloat((bytes / Math.pow(k, i)).toFixed(dm))} ${sizes[i]}`
        }

    }
}
</script>

<style scoped>

</style>
