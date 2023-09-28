<template>
    <Dialog v-model:visible="isShow" :breakpoints="{'960px': '75vw', '640px': '90vw'}" :style="{width: '100vw'}"
            :showHeader="false" :closable="false" class="vue-dialog-fix-padding modal-survey">
        <div class="card p-0">
            <div class="row flex-row px-0 mx-0">
                <div class="col-lg-4 px-0">
                    <div class="card survey-modal-sidebar pb-0">
                        <div class="header sticky-top bg-white">
                            <button class="justify-content-start ms-4">
                                <i class="square me-neg-8 si-list-unordered-2-r"
                                   style="background: rgb(238, 245, 137);"></i> <span
                                class="position-relative top-pos-2 me-1">{{ itemsCount + 1 }}</span>
                            </button>
                            چند گزینه ای
                            <i class="close si-cross-r" @click="isShow=false"></i>
                        </div>
                        <div class="card-form bg-secondary-3">
                            <div class="content">
                                <label class="fs-14 fw-700">سوال</label>
                                <input class="sm" v-model="fields.title" type="text">
                            </div>
                            <div class="content" v-if="$parent.$props.surveyType === 'quiz'">
                                <label class="fs-14 fw-700">نمره</label>
                                <input class="sm" v-model="fields.score" step="1" type="number">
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
                                <span class="title">گزینه ها</span>
                            </label>
                            <div class="content">
                                <template v-for="(option,index) in fields.options">
                                    <div class="input-group">
                                        <label class="min-w-fit">{{ index + 1 }}</label>
                                        <input type="text" v-model="option.title">
                                        <button class="si-plus-r" @click="addOptions(index)"></button>
                                        <button v-if="$parent.$props.surveyType === 'quiz'"
                                                @click="selectIsCorrectOption(index)"
                                                class="si-thumbs-up-r" :class="{'selected':option.is_correct}"></button>
                                        <button v-if="$parent.$props.surveyType === 'smart_form'"
                                                class="si-eye-r" @click="showCandidateOfOption(option)"></button>
                                        <button v-if="fields.options.length > 1" class="si-trash-2-r"
                                                @click="removeOptions(index)"></button>
                                    </div>
                                    <template
                                        v-if="$parent.$props.surveyType === 'smart_form'&& option.show_candidates">
                                        <label for="">کاندیدا</label>
                                        <div v-for="(candidate,index) in $parent.$props.candidates" class="input-group">
                                            <!--                                            <label class="min-w-fit">{{ candidate.title }}</label>
                                                                                        <input type="number" v-model="option.candidates_values[index].value">-->
                                            <label>
                                                <span class="title">{{ candidate.title }}</span>
                                                <input type="number" disabled
                                                       v-model.number="option.candidates_values[index].value" min="0"
                                                       max="10"
                                                       class="sm text-center pt-2"
                                                       style="width: 60px">
                                            </label>
                                            <div class="content">
                                                <input type="range"
                                                       v-model.number="option.candidates_values[index].value" min="0"
                                                       max="10">
                                            </div>
                                        </div>
                                    </template>
                                </template>
                            </div>
                        </div>
                        <div class="card-form">
                            <label>
                                <span class="title">پاسخ به سوال اجباری باشد</span>
                                <input v-model="fields.validation_rules.is_required" type="checkbox" class="switch">
                            </label>
                        </div>
                        <div class="header sticky-bottom bg-white mt-auto">
                            <button @click="isShow=false" class="btn-light-primary px-4 me-auto">انصراف</button>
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
                                <p class="t-text md text-center mt-neg-6 mb-2" v-html="fields.description"></p>
                                <div class="w-100">
                                    <template v-for="(option,index) in fields.options">
                                        <div class="card-checked simple mb-2">
                                            <div class="header">
                                            <span class="title"><button
                                                class="btn-circle btn-light-primary xs pt-1 m-0 ms-2">{{
                                                    index + 1
                                                }}</button>{{ option.title }}</span>
                                            </div>
                                            <input  class="hide" type="checkbox" :checked="option.is_correct"
                                                   name="b" value="1">
                                        </div>
                                    </template>
                                </div>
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
    mounted() {
    },
    methods: {
        initialState() {
            return {
                listIndex: null,
                actionForm: 'create',
                itemsCount: 0,
                isShow: false,
                fields: {
                    type: 3,
                    title: "",
                    description: "",
                    score: 0,
                    video: "",
                    options: [
                        {
                            title: '',
                            is_correct: false,
                            candidates_values: [],
                            image: '',
                        },
                        {
                            title: '',
                            is_correct: false,
                            candidates_values: [],
                            image: '',
                        }
                    ],
                    validation_rules: {
                        is_required: true,
                    },
                    payload: {
                        cta_btn_text: 'مرحله بعد'
                    },
                }
            }
        },
        store() {
            if (this.actionForm === 'create') {
                this.$emit('store-item', this.fields, 'multipleChoice');
            } else if (this.actionForm === 'edit') {
                this.$emit('update-item', this.fields, this.listIndex, 'multipleChoice');
            }
        },
        addOptions(index) {
            this.fields.options.splice(index + 1, 0, {
                title: '',
                is_correct: false,
                candidates_values: [],
                image: '',
            });
        },
        removeOptions(index) {
            if (this.fields.options.length > 1) {
                this.fields.options.splice(index, 1);
            }
        },
        showCandidateOfOption(option) {
            if (option.show_candidates === undefined) {
                option.show_candidates = true;
            } else {
                option.show_candidates = !option.show_candidates;
            }
            this.$parent.$props.candidates.forEach(function (candidate) {
                option.candidates_values.push({
                    id: candidate.id,
                    value: '',
                })
            });
        },
        selectIsCorrectOption(index) {
            this.fields.options.forEach(function (option) {
                option.is_correct = false;
            });
            this.fields.options[index].is_correct = true;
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
.selected {
    background-color: green;
    color: white;
}
</style>
