<template>
    <div class="modal" id="heading-modal">
        <div class="card">
            <input type="hidden" name="type" value="8">
            <div class="header">
                <i class="icon si-plus-square"></i>
                افزودن سرتیتر <span class="d-none d-sm-inline">(جداکننده بخش ها)</span>
                <i class="close si-cross-r"></i>
            </div>
            <div>
                <div class="input">
                    <input type="text" v-model="fields.title" name="title">
                    <label>عنوان را وارد کنید</label>
                </div>
                <div class="editor-box">
                    <QuillEditor theme="snow" v-model:content="fields.description" contentType="html"/>
                </div>
            </div>
            <div class="footer">
                <button @click="store()" class="btn-primary px-5 me-auto">ذخیره</button>
            </div>
        </div>
    </div>
</template>

<script>
import {QuillEditor} from '@vueup/vue-quill'
import '@vueup/vue-quill/dist/vue-quill.snow.css';

export default {
    components: {
        QuillEditor,
    },
    data() {
        return {
            fields: {
                title: '',
                description: '',
                type: 8,
            }
        }
    },
    methods: {
        show() {
            let modal = $('#heading-modal');
            if (modal.hasClass('show')) {
                modal.removeClass('show');
            }
            modal.addClass('show');
            modal.show();
        },
        store() {
            let self = this;
            let modal = $('#heading-modal');
            self.$parent.$data.isLoading = true;
            axios.post(`/api/v1/lms/product/${self.$parent.$props.productId}/chapter`, {...this.fields}).then(res => {
                self.$parent.$data.isLoading = false;
                self.$parent.$data.fields.headings.push(res.data.data.product_item);
                modal.hide();
            }, res => {
                self.$parent.$data.isLoading = false;
                console.log(res.response);
                if (res.response.status === 422) {
                    let messages = res.response.data.data;
                    for (const index in messages) {
                        toast.error(messages[index][0]);
                    }
                } else {
                    toast.error('خطایی رخ داده است');
                }
            })
        }
    }
}
</script>

<style scoped>

</style>
