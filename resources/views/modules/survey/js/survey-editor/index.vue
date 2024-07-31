<template>
    <v-loading v-model:active="isLoading" :can-cancel="false" :is-full-page="true" :background-color="'#fff'"
               :color="'#2196f3'"/>
    <div class="line-separator mx-4 mb-0" style="border-bottom-color: var(--primary-30);">
        سوالات پرسشنامه
    </div>
    <span
        class="fs-15 fw-300 mx-4 mb-4 text-secondary-85">نوع سوال مورد نظر را از ستون سمت راست انتخاب کنید</span>
    <section class="parent flex-row">
        <section class="md h-fit sticky-top bg-transparent">
            <div class="content bg-transparent">
                <div class="row" style="--bs-gutter-x: 12px !important;gap: 12px 0 !important;">
                    <div class="col-12">
                        <button :disabled="isDisableWelcomePage"
                                :class="{'disable-cursor' : isDisableWelcomePage}"
                                @click="create('welcomePage')"
                                class="w-100 justify-content-start"
                                style="--border: white"
                                data-jsc="modal#form-add-text">
                            <i class="square me-neg-8 si-laptop-r" style="background: #f589af"></i>
                            صفحه خوش‌آمد گویی
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button @click="create('shortText')" class="w-100 justify-content-start"
                                style="--border: white">
                            <i class="square me-neg-8 si-chart-bar-r" style="background: #89f5e1"></i>
                            متنی پاسخ کوتاه
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button @click="create('longText')" class="w-100 justify-content-start"
                                style="--border: white">
                            <i class="square me-neg-8 si-chart-bar-r" style="background: #90f589"></i>
                            متنی پاسخ بلند
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button @click="create('multipleChoice')" class="w-100 justify-content-start"
                                style="--border: white">
                            <i class="square me-neg-8 si-list-unordered-2-r" style="background: #eef589"></i>
                            چند‌گزینه‌ای
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button @click="create('dropdownList')" class="w-100 justify-content-start"
                                style="--border: white">
                            <i class="square me-neg-8 si-email-r" style="background: #f589bf"></i>
                            لیست کشویی
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button @click="create('number')" class="w-100 justify-content-start"
                                style="--border: white">
                            <i class="square me-neg-8 si-hashtag-r" style="background: #8d89f5"></i>
                            عدد
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button @click="create('email')" class="w-100 justify-content-start" style="--border: white">
                            <i class="square me-neg-8 si-at-r" style="background: #89f5bf"></i>
                            ایمیل
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button @click="create('rating')" class="w-100 justify-content-start"
                                style="--border: white">
                            <i class="square me-neg-8 si-star-r" style="background: #f5e789"></i>
                            درجه‌بندی
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button @click="create('url')" class="w-100 justify-content-start" style="--border: white">
                            <i class="square me-neg-8 si-paperclip-r" style="background: #f5af89"></i>
                            لینک/وب‌سایت
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button @click="create('file')" class="w-100 justify-content-start" style="--border: white">
                            <i class="square me-neg-8 si-import-2-r" style="background: #f589af"></i>
                            آپلود فایل
                        </button>
                    </div>
                    <div class="col-6">
                        <button @click="create('page')" class="w-100 justify-content-start" style="--border: white"
                                data-jsc="modal#form-add-text">
                            <i class="square me-neg-8 si-laptop-r" style="background: #89b9f5"></i>صفحه
                        </button>
                    </div>
                    <div class="col-6">
                        <button @click="create('payment')" class="w-100 justify-content-start" style="--border: white">
                            <i class="square me-neg-8 si-credit-card-r" style="background: #89c8f5"></i>
                            پرداخت
                        </button>
                    </div>
                    <div class="col-12">
                        <button :disabled="canAddAnotherEndPage"
                                :class="{'disable-cursor' : canAddAnotherEndPage}"
                                @click="create('thanksPage')" class="w-100 justify-content-start"
                                style="--border: white">
                            <i class="square me-neg-8 si-laptop-r" style="background: #c1f589"></i>
                            صفحه تشکر
                        </button>
                    </div>
                    <div v-if="surveyType === 'smart_form'" class="col-lg-12">
                        <button @click="create('selectCandidate')" :disabled="canAddAnotherEndPage"
                                :class="{'disable-cursor' : canAddAnotherEndPage}"
                                class="w-100 justify-content-start"
                                style="--border: white">
                            <i class="square me-neg-8 si-star-r" style="background: #f589af"></i>
                            پیشنهاد کاندیدا
                        </button>
                    </div>
                    <div v-if="surveyType === 'quiz'" class="col-lg-12">
                        <button @click="create('quizResult')" :disabled="canAddAnotherEndPage"
                                :class="{'disable-cursor' : canAddAnotherEndPage}"
                                class="w-100 justify-content-start"
                                style="--border: white">
                            <i class="square me-neg-8 si-comments-2-r" style="background: #f589af"></i>
                            نتایج آزمون کاربر
                        </button>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div>
                <ConfirmDialog></ConfirmDialog>
                <draggable :list="items" item-key="id" filter=".ignore" handle=".handle" tag="div"
                           @start="onStartDrag" @end="onEndDrag"
                           :component-data="{ as: 'transition-group' }" @sort="sortItems">
                    <template #item="{element,index}">
                        <div class="list-row sm">
                            <div class="content hover-action">
                                <div class="scrollable">
                                    <button class="justify-content-start ms-4"
                                            :class="[item_details[element.type].draggableClass]"
                                            style="--border: white">
                                        <i class="square me-neg-8"
                                           :class="[item_details[element.type].icon]"
                                           :style="{'background': item_details[element.type].color}"></i>
                                        <span class="position-relative top-pos-2 me-1">{{ index + 1 }}</span>
                                    </button>
                                    <span class="title">{{ element.title }}</span>
                                </div>
                                <div class="ha-show row-icon btn-circle sm si-more-vert dropdown left"
                                     data-jsc="dropdown">
                                    <div class="menu">
                                        <a @click="edit(element,index,element.type)">ویرایش</a> <a
                                        @click="destroy(element,index)">حذف</a></div>
                                </div>
                            </div>
                        </div>
                    </template>
                </draggable>
            </div>
        </section>
    </section>
    <cp-short-text ref="shortText" @store-item="storeItem" @update-item="updateItem"/>
    <cp-long-text ref="longText" @store-item="storeItem" @update-item="updateItem"/>
    <cp-multiple-choice ref="multipleChoice" @store-item="storeItem" @update-item="updateItem"/>
    <cp-dropdown-list ref="dropdownList" @store-item="storeItem" @update-item="updateItem"/>
    <cp-number ref="number" @store-item="storeItem" @update-item="updateItem"/>
    <cp-email ref="email" @store-item="storeItem" @update-item="updateItem"/>
    <cp-url ref="url" @store-item="storeItem" @update-item="updateItem"/>
    <cp-rating ref="rating" @store-item="storeItem" @update-item="updateItem"/>
    <cp-file ref="file" @store-item="storeItem" @update-item="updateItem"/>
    <cp-page ref="page" :entityId="surveyId" @store-item="storeItem" @update-item="updateItem"/>
    <cp-welcome-page ref="welcomePage" @store-item="storeItem" @update-item="updateItem"/>
    <cp-thanks-page ref="thanksPage" @store-item="storeItem" @update-item="updateItem"/>
    <cp-select-candidate-page ref="selectCandidate" @store-item="storeItem" @update-item="updateItem"/>
    <cp-quiz-result-page ref="quizResult" @store-item="storeItem" @update-item="updateItem"/>
    <cp-payment ref="payment" @store-item="storeItem" @update-item="updateItem"/>
</template>

<script>
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';
import ConfirmDialog from 'primevue/confirmdialog';
import shortText from "./components/short-text.vue";
import longText from "./components/long-text.vue";
import multipleChoice from "./components/multiple-choice.vue";
import number from "./components/number.vue";
import email from "./components/email.vue";
import url from "./components/url.vue";
import dropdownList from "./components/dropdown-list.vue";
import rating from "./components/rating.vue";
import file from './components/file.vue';
import page from './components/page.vue';
import payment from './components/payment.vue';
import welcomePage from './components/welcome-page.vue';
import thanksPage from './components/thanks-page.vue';
import selectCandidate from './components/select-candidate.vue';
import quizResult from './components/quiz-result.vue';
import draggable from 'vuedraggable'


export default {
    props: {
        surveyId: Number,
        surveyType: String,
        surveyItemType: Object,
        candidates: Array,
    },
    components: {
        'cp-short-text': shortText,
        'cp-long-text': longText,
        'cp-multiple-choice': multipleChoice,
        'cp-dropdown-list': dropdownList,
        'cp-number': number,
        'cp-email': email,
        'cp-url': url,
        'cp-rating': rating,
        'cp-file': file,
        'cp-page': page,
        'cp-payment': payment,
        'cp-welcome-page': welcomePage,
        'cp-thanks-page': thanksPage,
        'cp-select-candidate-page': selectCandidate,
        'cp-quiz-result-page': quizResult,
        'v-loading': Loading,
        draggable,
        ConfirmDialog,
    },
    data() {
        return {
            isLoading: false,
            items: [],
            item_details: {
                '1': {
                    icon: 'si-chart-bar-r',
                    color: '#89f5e1',
                    ref: 'shortText',
                    draggableClass: 'handle',
                },
                '2': {
                    icon: 'si-chart-bar-r',
                    color: '#90f589',
                    ref: 'longText',
                    draggableClass: 'handle',
                },
                '3': {
                    icon: 'si-list-unordered-2-r',
                    color: '#eef589',
                    ref: 'multipleChoice',
                    draggableClass: 'handle',
                },
                '4': {
                    icon: 'si-email-r',
                    color: '#f589bf',
                    ref: 'dropdownList',
                    draggableClass: 'handle',
                },
                '5': {
                    icon: 'si-at-r',
                    color: '#89f5bf',
                    ref: 'email',
                    draggableClass: 'handle',
                },
                '6': {
                    icon: 'si-hashtag-r',
                    color: '#8d89f5',
                    ref: 'number',
                    draggableClass: 'handle',
                },
                '7': {
                    icon: 'si-star-r',
                    color: '#f5e789',
                    ref: 'rating',
                    draggableClass: 'handle',
                },
                '8': {
                    icon: 'si-paperclip-r',
                    color: '#f5af89',
                    ref: 'url',
                    draggableClass: 'handle',
                },
                '9': {
                    icon: 'si-import-2-r',
                    color: '#f589af',
                    ref: 'file',
                    draggableClass: 'handle',
                },
                '10': {
                    icon: 'si-credit-card-r',
                    color: '#89c8f5',
                    ref: 'payment',
                    draggableClass: 'handle',
                },
                '11': {
                    icon: 'si-laptop-r',
                    color: '#89b9f5',
                    ref: 'page',
                    draggableClass: 'handle',
                },
                '12': {
                    icon: 'si-laptop-r',
                    color: '#f589af',
                    ref: 'welcomePage',
                    draggableClass: 'ignore',
                },
                '13': {
                    icon: 'si-laptop-r',
                    color: '#c1f589',
                    ref: 'thanksPage',
                    draggableClass: 'ignore',
                },
                '14': {
                    icon: 'si-star-r',
                    color: '#f589af',
                    ref: 'selectCandidate',
                    draggableClass: 'ignore',
                },
                '15': {
                    icon: 'si-comments-2-r',
                    color: '#f589af',
                    ref: 'quizResult',
                    draggableClass: 'ignore',
                },
            }

        }
    },
    mounted() {
        let self = this;
        self.isLoading = true;
        axios.get(`/survey/item/${this.surveyId}/list`).then(res => {
            self.isLoading = false;
            let items = res.data.data.items;
            self.items.push(...items);
        }, res => {
            self.isLoading = false;
            this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
        });
    },
    methods: {
        create(refName) {
            this.$refs[refName].forceRender();
            this.$refs[refName].counterItems();
            this.$refs[refName].isShow = true;
        },
        closeModal(refName) {
            this.$refs[refName].isShow = false;
        },
        storeItem(fields, refName) {
            let self = this;
            self.isLoading = true;
            axios.post(`/survey/item/${this.surveyId}/add`, {...fields}).then(res => {
                self.isLoading = false;
                this.toast.success(res.data.message);
                fields.id = res.data.data.id;
                if (refName === 'welcomePage') {
                    self.items.unshift(fields);
                } else {
                    self.items.push(fields);
                }
                self.closeModal(refName);
            }, res => {
                self.isLoading = false;
                if (res.response.data.status === 422) {
                    let messages = res.response.data.message;
                    for (const index in messages) {
                        this.toast.error(messages[index][0]);
                    }
                } else {
                    this.toast.error('خطایی رخ داده است');
                }
            });
        },
        edit(item, index, type) {
            let refName = this.item_details[type].ref;
            this.$refs[refName].forceRender();
            this.$refs[refName].assignEditFields(item, index);
            this.$refs[refName].isShow = true;
        },
        updateItem(fields, listIndex, refName) {
            let self = this;
            self.isLoading = true;
            axios.post(`/survey/item/${this.surveyId}/update`, {...fields}).then(res => {
                self.isLoading = false;
                self.items[listIndex].title = fields.title;
                if (res.data.data.options !== undefined) {
                    fields.options = res.data.data.options;
                }
                this.toast.success(res.data.message);
                self.closeModal(refName);
            }, res => {
                self.isLoading = false;
                if (res.response.data.status === 422) {
                    let messages = res.response.data.message;
                    for (const index in messages) {
                        this.toast.error(messages[index][0]);
                    }
                } else {
                    this.toast.error('خطایی رخ داده است');
                }
            });
        },
        destroy(item, index) {
            let self = this;
            this.$confirm.require({
                message: 'آیا می خواهید این آیتم را حذف کنید ؟',
                header: 'حدف',
                icon: 'pi pi-exclamation-triangle',
                accept: () => {
                    self.isLoading = true;
                    axios.post(`/survey/item/${this.surveyId}/delete`, {
                        id: item.id
                    }).then(res => {
                        self.isLoading = false;
                        this.toast.success(res.data.message);
                        self.items.splice(index, 1);
                    }, res => {
                        self.isLoading = false;
                        this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
                    });
                },
            });
        },
        sortItems(evt) {
            let ids = this.items.map(item => item.id);
            axios.post(`/survey/item/${this.surveyId}/reorder`, {
                ids: ids
            }).then(res => {

            }, res => {
                this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
            });
        },
        onStartDrag(evt) {

        },
        onEndDrag(evt) {
            console.log(evt);
            evt.to.disabled = false;
        }
    },
    computed: {
        isDisableWelcomePage: function () {
            return this.items.findIndex(item => item.type == this.$props.surveyItemType['WelcomePage']) > -1;
        },
        isDisableThanksPage: function () {
            return this.items.findIndex(item => item.type == this.$props.surveyItemType['ThanksPage']) > -1;
        },
        isDisableSelectCandidatePage: function () {
            return this.items.findIndex(item => item.type == this.$props.surveyItemType['SelectCandidate']) > -1;
        },
        isDisableQuizResultPage: function () {
            return this.items.findIndex(item => item.type == this.$props.surveyItemType['QuizResult']) > -1;
        },
        canAddAnotherEndPage: function () {
            return this.isDisableThanksPage
                || this.isDisableSelectCandidatePage
                || this.isDisableQuizResultPage;
        }
    }
}
</script>

<style scoped>
.disable-cursor {
    cursor: not-allowed !important;
}
</style>
