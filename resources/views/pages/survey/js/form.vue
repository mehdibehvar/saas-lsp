<template>
    <v-loading v-model:active="isLoading" :can-cancel="false" opacity="1" :is-full-page="true"
               :background-color="'#fff'"
               :color="'#2196f3'"/>
    <div v-if="showType === 'questions'" class="survey-screen">
        <div class="content-parent">
            <template v-for="(item,index) in fields.items">
                <div class="content"
                     :class="{
                    'active' : currentIndex === index,
                    'passed' : currentIndex !==index,
                    'align-items-center': item.type === surveyItemType['WelcomePage'] || item.type === surveyItemType['ThanksPage'],
                     'text-center': item.type === surveyItemType['WelcomePage'] || item.type === surveyItemType['ThanksPage'],
                    }">
                    <video v-if="item.video !== null" width="600" controls>
                        <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                    </video>
                    <div class="header">
                    <span class="title">
                        {{ item.title }}
                        </span>
                        <p class="paragraph" v-html="item.description"></p>
                    </div>
                    <!--Start Inputs-->
                    <!--TextFields-->
                    <div v-if="
item.type === surveyItemType['ShortText']
|| item.type === surveyItemType['Email']
|| item.type === surveyItemType['Number']
|| item.type === surveyItemType['Url']" class="input">
                        <input type="text" v-model="answers[index].value">
                    </div>
                    <!--TextFields-->
                    <!--LongText-->
                    <div v-else-if="item.type === surveyItemType['LongText']" class="input">
                        <div class="input textarea" style="height: 200px">
                            <textarea name="" v-model="answers[index].value"></textarea>
                        </div>
                    </div>
                    <!--LongText-->
                    <!--MultipleChoice-->
                    <div v-else-if="item.type === surveyItemType['MultipleChoice']">
                        <template v-for="(option,i) in item.options">
                            <div class="card-checked simple mb-2">
                                <div class="header">
                                            <span class="title"><button
                                                class="btn-circle btn-light-primary xs pt-1 m-0 ms-2">{{
                                                    i + 1
                                                }}</button>{{ option.title }}</span>
                                </div>
                                <input class="hide" type="radio" v-model="answers[index].value"
                                       :name="'item_'+item.id" :value="option.id">
                            </div>
                        </template>
                    </div>
                    <!--MultipleChoice-->
                    <!--DropdownList-->
                    <div v-else-if="item.type === surveyItemType['DropdownList']">
                        <select name="" id="" v-model="answers[index].value">
                            <option value="" disabled selected hidden>پاسخ خود را انتخاب کنید ...</option>
                            <template v-for="(option,index) in item.options">
                                <option :value="option.id">{{ option.title }}</option>
                            </template>
                        </select>
                    </div>
                    <!--DropdownList-->
                    <!--Upload-->
                    <div v-else-if="item.type === surveyItemType['File']">
                        <FileUpload name="file" url="/app/core/file-manager/add"
                                    :multiple="false" accept="image/*"
                                    @before-upload="beforeUpload"
                                    @upload="onUpload($event,index)"
                                    chooseLabel="انتخاب"
                                    uploadLabel="آپلود"
                                    cancelLabel="لغو"
                                    :maxFileSize="1000000">
                            <template #empty>
                                <p>لطفا فایل خود را اینجا رها کنید</p>
                            </template>
                        </FileUpload>
                    </div>
                    <!--Upload-->
                    <!--Rating-->
                    <div v-else-if="item.type === surveyItemType['Rating']">
                        <star-rating
                            v-model:rating="answers[index].value"
                            class="mt-3 mb-3"
                            v-bind:max-rating="item.payload.number_of_stars"
                            :show-rating="false"
                            dir="ltr"
                            :key="answers[index].value"
                            star-size="30"
                            active-color="#F3951A"
                            border-color="#888888"
                            inactive-color="white"
                            active-border-color="#F3951A"
                            :rounded-corners="true"
                            border-width="4"
                        ></star-rating>
                    </div>
                    <!--Rating-->
                    <!--End Inputs-->
                    <template v-if="isHasThanksPage">
                        <div v-if="currentIndex+1 === fields.items.length"></div>
                        <button v-else-if="currentIndex + 1 === fields.items.length-1"
                                @click="submit()"
                                class="btn-primary">پایان و ذخیره
                        </button>
                        <button v-else-if="currentIndex + 1 !== fields.items.length"
                                @click="nextItem(index)"
                                class="btn-primary">{{ item.payload.cta_btn_text }}
                        </button>
                    </template>
                    <template v-else>
                        <button v-if="currentIndex + 1 !== fields.items.length" @click="nextItem(index)"
                                class="btn-primary">{{ item.payload.cta_btn_text }}
                        </button>
                        <button v-else @click="submit()" class="btn-primary">پایان و ذخیره</button>
                    </template>

                </div>
            </template>
        </div>


        <div class="footer justify-content-center justify-content-md-start">
            <!--Controls Items-->
            <button v-if="currentIndex+1 !== fields?.items?.length" @click="nextItem(currentIndex)"
                    class="btn-circle sm btn-light-primary si-chevron-up-r"></button>
            <button v-if="currentIndex !== 0" @click="previousItem()"
                    class="btn-circle sm btn-light-primary si-chevron-down-r"></button>
            <span class="number">
                            <span>{{ currentIndex + 1 }}</span> از <span>{{ fields?.items?.length }}</span> پرسش
            </span>
            <!--Controls Items-->
            <!--Footer Message-->
            <a href="#" class="btn transparent p-0 sm me-auto d-none d-md-flex">
                <img src="" alt="">
                ساخته‌شده توسط پرسشنامه سون‌لرن
            </a>
            <!--Footer Message-->
            <!--ProgressBar-->
            <div class="progress-survey" :style="{width: progressBarPercent}"></div>
            <!--ProgressBar-->
        </div>
    </div>
    <div v-else-if="showType === 'candidates'" class="survey-screen">
        <div class="content-parent">
            <div class="content align-items-center text-center active">
                <div class="header">
                    <span class="title">ممنونم، پرسشنامه شما با موفقیت ذخیره شد </span>
                    <p class="paragraph">این پرسشنامه توسط سامانه آزمون ساز سون لرن ساخته شد</p>
                </div>
            </div>
        </div>
    </div>
    <div v-else class="survey-screen">
        <div class="content-parent">
            <div class="content align-items-center text-center active">
                <div class="header">
                    <span class="title">لطفا کاندیدای مورد علاقه خودتون رو انتخاب کنید</span>
                    <template v-for="(candidate,i) in fields.candidates">
                        <div class="card-checked simple mb-2">
                            <div class="header">
                                            <span class="title"><button
                                                class="btn-circle btn-light-primary xs pt-1 m-0 ms-2">{{
                                                    i + 1
                                                }}</button>{{ candidate.title }}</span>
                            </div>
                            <input class="hide" type="radio" v-model="selectedCandidates"
                                   :name="'candidate_'+candidate.id" :value="candidate.id">
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
    <!--ErrorBox-->
    <div v-if="hasErrors" class="toast-top-right danger active">
        <i class="si-alert-circle-r"></i>
        {{ errorMessages }}
    </div>
    <!--ErrorBox-->
</template>

<script>
import Loading from "vue-loading-overlay";
import 'vue-loading-overlay/dist/vue-loading.css';
import StarRating from 'vue-star-rating'
import FileUpload from 'primevue/fileupload';

export default {
    props: {
        surveySlug: Number,
        surveyItemType: Object,
    },
    components: {
        'v-loading': Loading,
        StarRating,
        FileUpload,
    },
    data() {
        return {
            isLoading: false,
            showType: 'questions',
            isHasThanksPage: false,
            currentIndex: 0,
            errorMessages: "",
            hasErrors: false,
            fields: {
                items: [],
                candidates: [],
            },
            answers: [],
            selectedCandidates: [],
            answersheet_id: null,
        }
    },
    mounted() {
        let self = this;
        let surveySlug = this.$props.surveySlug;
        self.isLoading = true;
        axios.get(`/form/${surveySlug}/?`).then(res => {
            self.isLoading = false;
            self.fields = res.data.data;
            Object.entries(self.fields.items).map(([key, val], index) => {
                self.answers[index] = {
                    id: val.id,
                    title: val.title,
                    type: val.type,
                    score: val.score,
                    value: '',
                    options: val.options,
                    validation_rules: val.validation_rules,
                }
            });
            self.isHasThanksPage = self.fields.items[self.fields.items.length - 1].type == this.$props.surveyItemType['ThanksPage'];
        }, res => {
            self.isLoading = false;
            this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
        });
    },
    methods: {
        previousItem() {
            let self = this;
            self.currentIndex--;
        },
        nextItem(index) {
            let self = this;
            let surveySlug = this.$props.surveySlug;
            if (index + 1 === self.fields.items.length) return;
            let item = self.fields.items[index];
            if (this.validate(index)) {
                self.currentIndex = index + 1;
                axios.post(`/form/${surveySlug}/next`, {}).then(res => {
                    self.answersheet_id = res.data.data.answersheet_id;
                }, res => {
                    this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
                });
            }
        },
        submit() {
            let self = this;
            let surveySlug = this.$props.surveySlug;
            let result = self.answers.filter(item =>
                item.type !== self.surveyItemType['Page'] ||
                item.type !== self.surveyItemType['WelcomePage'] ||
                item.type !== self.surveyItemType['ThanksPage']
            );
            self.isLoading = true;
            axios.post(`/form/${surveySlug}/update`, {
                answersheet_id: self.answersheet_id,
                answers: result
            }).then(res => {
                self.isLoading = false;
                //this.toast.success(res.data.message);
                if (self.isHasThanksPage) {
                    self.nextItem(self.currentIndex);
                } else {
                    self.isShowSurveyBox = false;
                }
            }, res => {
                self.isLoading = false;
                if (res.response.data.status === 422) {
                    let messages = res.response.data.message;
                    for (const index in messages) {
                        this.toast.error(messages[index][0]);
                    }
                } else {
                    this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
                }
            });
        },
        validate(index) {
            let self = this;
            self.hasErrors = false;
            self.errorMessages = "";
            let item = self.answers[index];
            if (item !== undefined && item.validation_rules !== undefined) {
                let validationRules = item.validation_rules;
                if (validationRules.is_required !== undefined &&
                    validationRules.is_required &&
                    item.value.length === 0) {
                    self.errorMessages = "لطفا فرم را کامل کنید";
                    this.showError();
                    return false;
                } else if (item.type === self.surveyItemType['Email'] && !validateEmail(item.value)) {
                    self.errorMessages = "فرمت ایمیل وارد شده اشتباه است";
                    this.showError();
                    return false;
                } else if (item.type === self.surveyItemType['Url'] && !validateURL(item.value)) {
                    self.errorMessages = "فرمت لینک وارد شده اشتباه است";
                    this.showError();
                    return false;
                } else if (item.type === self.surveyItemType['Number'] && !validateNumber(item.value)) {
                    self.errorMessages = "مقدار وارد شده حتما باید عددی باشد";
                    this.showError();
                    return false;
                }
                if (validationRules.max !== undefined) {
                    if (item.type === self.surveyItemType['Number']) {
                        if (parseInt(item.value) > validationRules.max) {
                            self.errorMessages = `مقدار وارد شده باید بیشتر از ${validationRules.max} باشد`;
                            this.showError();
                            return false;
                        }
                    } else if (item.value.length > validationRules.max) {
                        self.errorMessages = `مقدار وارد شده باید حداکثر ${validationRules.max} حرف داشته باشد`;
                        this.showError();
                        return false;
                    }
                }
                if (validationRules.min !== undefined) {
                    if (item.type === self.surveyItemType['Number']) {
                        if (parseInt(item.value) < validationRules.min) {
                            self.errorMessages = `مقدار وارد شده باید کمتر از ${validationRules.min} باشد`;
                            this.showError();
                            return false;
                        }
                    } else if (item.value.length < validationRules.min) {
                        self.errorMessages = `مقدار وارد شده باید حداقل ${validationRules.min} حرف داشته باشد`;
                        this.showError();
                        return false;
                    }
                }
            }
            return true;
        },
        showError() {
            let self = this;
            self.hasErrors = true;
            setTimeout(function () {
                self.hasErrors = false;
            }, 3000);
        },
        beforeUpload(event) {
            event.formData.append('title', 'survey-attachment');
            event.formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        },
        onUpload(event, index) {
            console.log(event, index);
        }
    },
    computed: {
        progressBarPercent: function () {
            return (((this.currentIndex + 1) / this.fields?.items?.length) * 100) + '%';
        }
    }
}
</script>

<style scoped>

</style>
