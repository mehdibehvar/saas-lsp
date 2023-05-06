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
                    <QuillEditor v-if="showEditor" theme="snow" v-model:content="fields.description"
                                 contentType="html"/>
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
        return this.initialState();
    },
    methods: {
        initialState() {
            return {
                actionForm: 'create',
                showEditor: false,
                headingIndex: 0,
                chapterIndex: 0,
                fields: {
                    title: '',
                    description: null,
                    type: 1,
                }
            }
        },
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
            let parentData = self.$parent.$data;
            parentData.isLoading = true;
            if (this.actionForm === 'edit') {
                axios.put(`/api/v1/lms/product-item/${self.fields.id}/update`, {...this.fields}, {
                    headers: {
                        'Authorization': `Bearer ${parentData.authToken}`
                    }
                }).then((res) => {
                    let productItem = res.data.data.product_item;
                    parentData.isLoading = false;
                    parentData.fields.headings[self.headingIndex].chapters[self.chapterIndex].title = productItem.title;
                    parentData.fields.headings[self.headingIndex].chapters[self.chapterIndex].description = productItem.description;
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
                return;
            }


            axios.post(`/api/v1/lms/product/${self.$parent.$props.productId}/chapter`, {...this.fields}, {
                headers: {
                    'Authorization': `Bearer ${parentData.authToken}`
                }
            }).then(res => {
                parentData.isLoading = false;
                let heading = parentData.fields.headings.at(-1);
                if (heading.chapters === undefined) {
                    heading.chapters = [];
                }
                heading.chapters.push(res.data.data.product_item);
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
        async forceRender() {
            Object.assign(this.$data, this.initialState());
            await this.$nextTick();
            this.showEditor = true;
        },
        assignEditFields(fields, headingIndex, chapterIndex) {
            this.show();
            this.actionForm = 'edit';
            Object.assign(this.$data.fields, fields);
            this.headingIndex = headingIndex;
            this.chapterIndex = chapterIndex;
        }
    }
}
</script>

<style scoped>

</style>
