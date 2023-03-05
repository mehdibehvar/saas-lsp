<template>
    <Dialog v-model:visible="isShow" :breakpoints="{'960px': '75vw', '640px': '90vw'}" :style="{width: '100vw'}" :showHeader="false" :closable="false" class="vue-dialog-fix-padding modal-survey">
        <div class="card p-0">
            <div class="row flex-row px-0 mx-0">
                <div class="col-lg-4 px-0">
                    <div class="card survey-modal-sidebar pb-0">
                        <div class="header sticky-top bg-white">
                            <button class="justify-content-start ms-4">
                                <i class="square me-neg-8 si-chart-bar-r" style="background: rgb(144, 245, 137);"></i>
                                <span class="position-relative top-pos-2 me-1">{{ itemsCount + 1 }}</span>
                            </button>
                            متنی با پاسخ بلند
                            <i class="close si-cross-r"  @click="isShow=false"></i>
                        </div>
                        <div class="card-form bg-secondary-3">
                            <div class="content">
                                <label class="fs-14 fw-700">سوال</label>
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
                                <label class="fs-14 fw-700">آدرس ویدیو</label>
                                <input class="sm" v-model="fields.video" type="text" dir="ltr" placeholder="URL">
                            </div>
                        </div>
                        <div class="card-form">
                            <label>
                                <span class="title">محدودیت تعداد حروف پاسخ</span>
                            </label>
                            <div class="content">
                                <div class="input-group max-w-fit">
                                    <label class="min-w-fit">حداقل</label>
                                    <input v-model="fields.validation_rules.min" type="number" class="ltr">
                                </div>
                                <div class="input-group max-w-fit">
                                    <label class="min-w-fit">حداکثر</label>
                                    <input v-model="fields.validation_rules.max" type="number" class="ltr">
                                </div>
                            </div>
                        </div>
                        <div class="card-form">
                            <label>
                                <span class="title">پاسخ به سوال اجباری باشد</span>
                                <input v-model="fields.validation_rules.is_required" type="checkbox" class="switch">
                            </label>
                        </div>
                        <div class="header sticky-bottom bg-white mt-auto">
                            <button @click="isShow=false" class="btn-primary-light px-4 me-auto">انصراف</button>
                            <button @click="store()" class="btn-primary px-4">ذخیره</button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 bg-primary-7 px-0">
                    <div class="row justify-content-center survey-modal-content">
                        <div class="col-lg-5">
                            <div class="survey-modal-content-forms">
                                        <span class="t-title lg">
                                            <span>{{ itemsCount + 1 }} - {{ fields.title }} </span>
                                        </span>
                                <textarea style="height: 140px;resize: none" disabled
                                          class="sm w-100 mt-2"
                                          cols="10"
                                          rows="10"></textarea>
                                <p class="t-text md text-center mt-neg-6 mb-2">{{ fields.description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Dialog>
</template>

<script>
import Dialog from "primevue/dialog";
import Button from "primevue/button";

export default {
    components: {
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
                    type: 2,
                    title: "",
                    description: "",
                    video: "",
                    validation_rules: {
                        is_required: true,
                        min: '1',
                        max: '20000',
                    },
                    payload: {
                        cta_btn_text: 'مرحله بعد'
                    },
                }
            }
        },
        async store() {
            if (this.actionForm === 'create') {
                this.$emit('store-item', this.fields, 'longText');
            } else if (this.actionForm === 'edit') {
                this.$emit('update-item', this.fields, this.listIndex, 'longText');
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
