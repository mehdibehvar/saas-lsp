<template>
    <div class="modal" id="chapter-modal">
        <div class="card">
            <input type="hidden" name="type" value="1">
            <div class="header">
                <i class="icon si-plus-square"></i>
                افزودن بخش <span class="d-none d-sm-inline">(در برگیرنده جلسات)</span>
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
                type: 1,
            }
        }
    },
    methods: {
        show() {
            let modal = $('#chapter-modal');
            if (modal.hasClass('show')) {
                modal.removeClass('show');
            }
            modal.addClass('show');
            modal.show();
        },
        store() {
            let self = this;
            let modal = $('#chapter-modal');
            self.$parent.$data.isLoading = true;
            axios.post(`/api/v1/lms/product/${self.$parent.$props.productId}/chapter`, {...this.fields}).then(res => {
                self.$parent.$data.isLoading = false;
                let heading = self.$parent.$data.fields.headings.at(-1);
                if (heading.chapters === undefined) {
                    heading.chapters = [];
                }
                heading.chapters.push(res.data.data.product_item);
                modal.hide();
            }, res => {
                self.$parent.$data.isLoading = false;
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
