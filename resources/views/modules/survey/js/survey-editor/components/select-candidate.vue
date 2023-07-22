<template>
    <Dialog v-model:visible="isShow" :breakpoints="{'960px': '75vw', '640px': '90vw'}"
            :style="{width: '100vw'}" :showHeader="false" :closable="false" class="vue-dialog-fix-padding modal-survey">
        <div class="card p-0">
            <div class="row flex-row px-0 mx-0">
                <div class="col-lg-4 px-0">
                    <div class="card survey-modal-sidebar pb-0">
                        <div class="header sticky-top bg-white">
                            <button class="justify-content-start ms-4">
                                <i class="square me-neg-8 si-star-r" style="background: #f589af"></i>
                            </button>
                            پیشنهاد کاندیدا
                            <i class="close si-cross-r" @click="isShow=false"></i>
                        </div>
                        <div class="card-form bg-secondary-3">
                            <div class="content">
                                <label class="fs-14 fw-700">عنوان</label>
                                <input class="sm" v-model="fields.title" type="text">
                            </div>
                            <div class="content">
                                <label class="fs-14 fw-700">توضیحات</label>
                                <textarea style="height: 120px;resize: none" v-model="fields.description"
                                          class="sm w-100"
                                          cols="10"
                                          rows="10"></textarea>
                            </div>
                            <div class="content">
                                <label class="fs-14 fw-700">متن دکمه</label>
                                <input class="sm" v-model="fields.payload.cta_btn_text" type="text">
                            </div>
                            <div class="content">
                                <label class="fs-14 fw-700">متن بالای صفحه نتایج</label>
                                <textarea style="height: 120px;resize: none" v-model="fields.payload.description_text"
                                          class="sm w-100"
                                          cols="10"
                                          rows="10"></textarea>
                            </div>
                            <div class="content">
                                <label class="fs-14 fw-700">متن سوال انتخاب کاربر</label>
                                <input class="sm" v-model="fields.payload.question_text" type="text">
                            </div>
                        </div>
                        <div class="header sticky-bottom bg-white mt-auto">
                            <button @click="isShow=false" class="btn-primary-light px-4 me-auto">انصراف</button>
                            <button @click="store()" class="btn-primary px-4">ذخیره</button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 bg-primary-7 px-0">
                    <div class="row justify-content-center survey-modal-content">
                        <div class="col-lg-7">
                            <div class="survey-modal-content-forms">
                                        <span class="t-title lg">
                                            <span> {{ fields.title }} </span>
                                        </span>
                                <p class="t-text md text-center mt-neg-6 mb-2" v-html="fields.description"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Dialog>
</template>

<script>
import {QuillEditor} from '@vueup/vue-quill'
import '@vueup/vue-quill/dist/vue-quill.snow.css';
import Dialog from "primevue/dialog";
import Button from "primevue/button";

export default {
    components: {
        QuillEditor,
        'Dialog': Dialog,
        'Button': Button,
    },
    data() {
        return this.initialState();
    },
    methods: {
        initialState() {
            return {
                listIndex: null,
                actionForm: 'create',
                itemsCount: 0,
                isShow: false,
                fields: {
                    type: 14,
                    title: "",
                    description: "",
                    validation_rules: {
                        is_required: false,
                    },
                    payload: {
                        description_text: '',
                        question_text: '',
                        cta_btn_text: 'پایان',
                    },
                }
            }
        },
        async store() {
            if (this.actionForm === 'create') {
                this.$emit('store-item', this.fields, 'selectCandidate');
            } else if (this.actionForm === 'edit') {
                this.$emit('update-item', this.fields, this.listIndex, 'selectCandidate');
            }
        },
        counterItems() {
            this.itemsCount = this.$parent.$data.items.length;
        },
        forceRender() {
            Object.assign(this.$data, this.initialState());
        },
        assignEditFields(fields, itemsCount) {
            this.itemsCount = itemsCount;
            this.listIndex = itemsCount;
            this.actionForm = 'edit';
            Object.assign(this.$data.fields, fields);
        }
    }
}
</script>

<style scoped>

</style>
