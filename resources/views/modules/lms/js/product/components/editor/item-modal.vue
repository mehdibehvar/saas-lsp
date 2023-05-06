<template>
    <div class="modal" id="item-modal">
        <div class="card ajax-form">
            <div class="header text-primary">
                <i class="icon si-plus-square"></i>
                <span class="truncate">
                ویرایش جلسه:
            <span class="text-secondary">{{ fields.title }}</span>
            </span>
                <i class="close si-cross-r"></i>
            </div>
            <div>
                <div class="input">
                    <input type="text" name="title" v-model="fields.title">
                    <label>عنوان آیتم</label>
                </div>
                <div class="editor-box">
                    <QuillEditor v-if="showEditor" theme="snow" v-model:content="fields.description"
                                 contentType="html"/>
                </div>
                <label>
                    <input :true-value="1" :false-value="0" type="checkbox" class="switch" v-model="fields.is_demo">
                    نمایش به صورت دمو و رایگان
                </label>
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
        return this.initialState();
    },
    methods: {
        initialState() {
            return {
                showEditor: false,
                actionForm: 'create',
                headingIndex: 0,
                chapterIndex: 0,
                itemIndex: 0,
                fields: {
                    title: '',
                    description: '',
                    is_demo: 0,
                }
            }
        },
        store() {
            let self = this;
            let modal = $('#item-modal');
            let parentData = self.$parent.$data;
            parentData.isLoading = true;
            axios.put(`/api/v1/lms/product-item/${self.fields.id}/update`, {...this.fields}, {
                headers: {
                    'Authorization': `Bearer ${parentData.authToken}`
                }
            }).then((res) => {
                let productItem = res.data.data.product_item;
                parentData.isLoading = false;
                parentData
                    .fields
                    .headings[self.headingIndex]
                    .chapters[self.chapterIndex]
                    .items[self.itemIndex] = productItem;
                modal.hide();
            }, res => {
                parentData.isLoading = false;
                if (res.response.status === 422) {
                    let messages = res.response.data.data;
                    for (const index in messages) {
                        this.toast.error(messages[index][0]);
                    }
                } else {
                    this.toast.error('خطایی رخ داده است');
                }
            })
        },
        show() {
            let modal = $('#item-modal');
            if (modal.hasClass('show')) {
                modal.removeClass('show');
            }
            modal.addClass('show');
            modal.show();
        },
        async forceRender() {
            Object.assign(this.$data, this.initialState());
            await this.$nextTick();
            this.showEditor = true;
        },
        assignEditFields(fields, headingIndex, chapterIndex, itemIndex) {
            this.show();
            this.actionForm = 'edit';
            Object.assign(this.$data.fields, fields);
            this.headingIndex = headingIndex;
            this.chapterIndex = chapterIndex;
            this.itemIndex = itemIndex;
        }
    }
}
</script>

<style scoped>

</style>
