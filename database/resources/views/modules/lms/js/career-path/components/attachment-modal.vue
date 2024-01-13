<template>
    <div class="modal stable" id="attachment-modal">
        <div class="card" id="item_attachments_frm">
            <div class="header text-success">
                <i class="icon si-paperclip-r"></i>
                <span class="truncate">
                پیوست
            </span>
                <i class="close si-cross-r"></i>
            </div>
            <div>
                <div class="col-lg-12">
                    <label for="">کاربر مورد نظر</label>
                    <AutoComplete
                        dir="rtl"
                        option-label="display_name"
                        v-model="fields.user"
                        :suggestions="users"
                        @complete="searchUsers"
                        class="w-100"/>
                </div>
                <div v-if="fields.type === 'voice'" class="row">
                    <div class="col-md-12 col-sm-4 col-6">
                        <input type="file" class="d-none" name="file" id="career-path-input">
                        <label class="btn w-100" for="career-path-input" id="file-label">
                            <i class="si-plus-r"></i> انتخاب فایل
                        </label>
                    </div>
                    <div class="col-md-12" v-if="uploadPercent>0">
                        <div class="progress me-auto w-100">
                            <div class="progress-bar" style="--bg:var(--primary)"
                                 :style="{width:uploadPercent + '%'}"></div>
                        </div>
                    </div>
                </div>
                <div v-else class="row">
                    <div class="col-12">
                        <div class="input">
                            <input type="text" v-model="fields.content">
                            <label>متن</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 col-sm-4 col-6">
                        <button @click="upload()" class="btn-success w-100">
                            <i class="si-export-r"></i> ذخیره
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import AutoComplete from "primevue/autocomplete";

export default {
    components: {
        AutoComplete
    },
    data() {
        return this.initialState();
    },
    methods: {
        initialState() {
            return {
                uploadPercent: 0,
                users: [],
                fields: {
                    user: null,
                    type: 'text',
                    content: '',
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
        hide() {
            let modal = $('#attachment-modal');
            if (modal.hasClass('show')) {
                modal.removeClass('show');
            }
            modal.hide();
        },
        async upload() {
            const onUploadProgress = (progressEvent) => {
                const {loaded, total} = progressEvent;
                let percent = Math.floor((loaded * 100) / total);
                if (percent <= 100) {
                    console.log(`${loaded} bytes of ${total} bytes. ${percent}%`);
                    this.uploadPercent = percent;
                }
            };
            let self = this;
            let parentData = this.$parent.$data;
            parentData.isLoading = true;
            let content = null;
            if (self.fields.type === 'voice') {
                const file = document.getElementById("career-path-input").files[0];
                const formData = new FormData();
                formData.append("file", file);
                formData.append("api_key", this.$parent.$props.storageApiKey);
                try {
                    const storage_action_url = (baseUrl = null) => {
                        baseUrl = baseUrl ?? $('link#storage_url').attr('href');

                        return baseUrl + '/process.php';
                    };
                    const res = await axios.post(storage_action_url(), formData, {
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
                    });
                    self.uploadPercent = 0;
                    content = JSON.stringify(res.data.data.data);
                } catch (err) {
                    self.uploadPercent = 0;
                    this.toast.error(err);
                }
            } else {
                content = self.fields.content;
            }

            axios.post(`/api/v1/lms/career-path/${this.$parent.$props.careerPathId}/add-attachment`, {
                content: content,
                type: self.fields.type,
                user_id: self.fields.user.id
            }, {
                headers: {
                    'Authorization': `Bearer ${parentData.authToken}`
                },
            }).then(res => {
                parentData.isLoading = false;
                this.toast.success(res.data.message);
                parentData.fields.notes = res.data.data.notes;
                self.hide();
            }, res => {
                parentData.isLoading = false;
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
        async forceRender(type) {
            Object.assign(this.$data, this.initialState());
            this.$data.fields.type = type;
        },
        searchUsers(event) {
            let self = this;
            let query = event.query;
            let parentData = this.$parent.$data;
            axios.get(`/api/v1/users?s=${query}`, {
                headers: {
                    'Authorization': `Bearer ${parentData.authToken}`
                }
            }).then(res => {
                self.users = res.data.data.data;
            }, res => {
                this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
            });
        }
    }
}
</script>

<style>
.p-autocomplete-panel.p-component {
    z-index: 10000000000000000000000000000000001 !important;
}
</style>
