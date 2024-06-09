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
                    <GeneralUploader
                    :hasFooterInfo="true"
                     :accept="types[attachment.type].accept"
                    clearMedia="0"
                    :attachTitle="attachment.title" 
                     :displayCheck="false"
                     :hasUploadBtn="true"
                    entityType="lms_products"
                    :entityId="fields.id.toString()"></GeneralUploader>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import GeneralUploader from '../../../../../../components/vue/GeneralUploader.vue';


export default {
    components: {
     GeneralUploader
  },
  props: {
    id: {
      type: String,
      required: true,
    },
  },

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
                attachment: {
                    title: 'ویدیو اصلی برای ',
                    type: 'main_video',
                },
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

        async forceRender() {
            Object.assign(this.$data, this.initialState());
        },
        assignEditFields(fields) {
            this.show();
            Object.assign(this.$data.fields, fields);
            console.log(this.$data.fields);
            // this.getAttachments();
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
        changeAttachmentType(type) {
            this.attachment.title = this.types[type].placeholder + this.fields.title
        },

    },

}

</script>

