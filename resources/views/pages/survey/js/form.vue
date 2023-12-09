<template>
    <v-loading v-model:active="isLoading" :can-cancel="false" :opacity="1" :is-full-page="true"
               :background-color="'#fff'"
               :color="'#2196f3'"/>
    <div v-if="showType === 'survey'" class="survey-screen" id="page">
        <div class="content-parent">
            <template v-for="(item,index) in fields.items">
                <div class="content"
                     :class="{
                    'active' : currentIndex === index,
                    'passed' : currentIndex !==index,
                    'align-items-center': isNotInputtable(item),
                     'text-center': isNotInputtable(item),
                    }">
                    <!--Video-->
                    <video v-if="item.video !== null" width="600" controls>
                        <source :src="item.video" type="video/mp4">
                    </video>
                    <!--Video-->
                    <!--Header-->
                    <template v-if="isNotResultPage(item)">
                        <div class="header">
                            <span class="title">
                                {{ item.title }}
                            </span>
                            <p class="paragraph" v-html="item.description"></p>
                        </div>
                    </template>
                    <!--Header-->
                    <!--TextFields-->
                    <div v-if="isHasTextInput(item)" class="input b-0 w-fit">
                        <input type="text" v-model="answers[index].value">
                    </div>
                    <!--TextFields-->
                    <!--LongText-->
                    <div v-else-if="item.type === surveyItemType['LongText']" class="input textarea b-0">
                        <textarea name="" v-model="answers[index].value"></textarea>
                    </div>
                    <!--LongText-->
                    <!--MultipleChoice-->
                    <div v-else-if="item.type === surveyItemType['MultipleChoice']">
                        <template v-for="(option,i) in item.options">
                            <div class="card-checked simple mb-2 bg-white">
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
                        <select name="" id="" class="b-0" v-model="answers[index].value">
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
                    <!--Upload-->
                    <div v-else-if="item.type === surveyItemType['Payment']">
                        <span><b>قیمت : </b><span>{{ number_format(item.payload.price) }} تومان</span></span>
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
                    <!--SelectCandidate-->
                    <!--The component for displaying the results of the surveys and the selection of the relevant candidate-->
                    <div v-else-if="item.type === surveyItemType['SelectCandidate']">
                        <div v-if="isHasDelayResult" class="header">
                            <span class="title">{{ item.title }}</span>
                            <p class="paragraph">{{ item.description }}</p>
                        </div>
                        <template v-else>
                            <div class="header mb-2">
                                <span class="title">{{ item.payload?.description_text }}</span>
                                <p class="paragraph">{{ item.payload?.question_text }}</p>
                            </div>
                            <template v-for="(candidate,i) in candidateScores">
                                <div class="card-checked simple mb-1">
                                    <div class="header">
                                            <span style="font-size : 20px;" class="title"><button
                                                class="btn-circle btn-light-primary xs pt-1 m-0 ms-2">{{
                                                    i + 1
                                                }}</button>{{ candidate.title }}</span>
                                    </div>
                                    <input class="hide" type="radio" v-model="selectedCandidate"
                                           name="candidate" :value="candidate.id">
                                </div>
                            </template>
                        </template>
                    </div>
                    <!--SelectCandidate-->
                    <!--QuizResult-->
                    <!--The component for displaying the results of the surveys and the selection of the relevant candidate-->
                    <div v-else-if="item.type === surveyItemType['QuizResult']">
                        <div v-if="isHasDelayResult" class="header">
                            <span class="title">{{ item.title }}</span>
                            <p class="paragraph">{{ item.description }}</p>
                        </div>
                        <template v-else>
                            <div class="header mb-2">
                                <span class="title">{{ item.payload?.description_text }}</span>
                            </div>
                            <div>
                                <span><b>حداکثر نمره : </b>{{ quizResult.max_score }}</span>
                                <br>
                                <span><b>نمره شما : </b>{{ quizResult.score }}</span>
                                <br>
                                <span><b>نتیجه : </b><span v-if="quizResult.is_passed" class="text-success">قبولی</span><span
                                    v-else class="text-danger">مردود</span></span>
                            </div>
                            <template v-for="(answer,answerIndex) in quizResult.answers">
                                <div class="card-checked simple mb-1">
                                    <div class="header">
                                            <span style="font-size : 20px;" class="title">{{
                                                    answerIndex + 1
                                                }} - {{ answer.title }}</span>

                                        <span v-if="answer.corrective_score">({{
                                                ~~answer.corrective_score
                                            }} از {{ ~~answer.score }}) نمره</span>
                                        <span v-else-if="answer.is_correct">({{
                                                ~~answer.score
                                            }} از {{ ~~answer.score }}) نمره</span>
                                        <span v-else>({{
                                                "0"
                                            }} از {{~~answer.score}}) نمره</span>
                                    </div>
                                    <div v-if="answer.options.length" class="paragraph">
                                        <template v-for="(option,optionIndex) in answer.options">
                                            <label :class="{'text-success':answer.correct_option_id === option.id}">
                                                <input class="result-quiz" type="radio" disabled
                                                       :checked="option.id == answer.value">
                                                {{ optionIndex + 1 }} - {{ option.title }}
                                                <span v-if="answer.correct_option_id === option.id"> - گزینه صحیح</span>
                                            </label>
                                            <br>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </template>
                    </div>
                    <!--QuizResult-->
                    <!--End Inputs-->
                    <!--Buttons-->
                    <template v-if="isPaymentPage(item)">
                        <button v-if="!item.is_paid" @click="payment(item,index)"
                                :class="{'spinner-right':isLoadingBtn}"
                                class="btn-primary">{{ item.payload.gateway_btn_text }}
                        </button>
                        <button v-else
                                @click="nextItem(index)"
                                :class="{'spinner-right':isLoadingBtn}"
                                class="btn-primary">{{ item.payload.cta_btn_text }}
                        </button>
                    </template>
                    <template v-else-if="isHasSelectCandidatePage">
                        <div v-if="isLatestPage && isHasDelayResult"></div>
                        <button v-else-if="isLatestPage && !isHasDelayResult"
                                @click="submitCandidate"
                                :class="{'spinner-right':isLoadingBtn}"
                                class="btn-primary">ثبت و ارسال نهایی
                        </button>
                        <button v-else-if="isOneLeftToLastPage"
                                @click="submit('candidate')"
                                :class="{'spinner-right':isLoadingBtn}"
                                class="btn-success mb-neg-9">پایان و ذخیره
                        </button>
                        <button v-else
                                @click="nextItem(index)"
                                :class="{'spinner-right':isLoadingBtn}"
                                class="btn-primary">{{ item.payload.cta_btn_text }}
                        </button>
                    </template>
                    <template v-else-if="isHasQuizResultPage">
                        <div v-if="(isLatestPage && isHasDelayResult) || (isLatestPage && !isHasDelayResult)"></div>
                        <button v-else-if="isOneLeftToLastPage"
                                @click="submit('quiz')"
                                :class="{'spinner-right':isLoadingBtn}"
                                class="btn-success mb-neg-9">پایان و ذخیره
                        </button>
                        <button v-else
                                @click="nextItem(index)"
                                :class="{'spinner-right':isLoadingBtn}"
                                class="btn-primary">{{ item.payload.cta_btn_text }}
                        </button>
                    </template>
                    <template v-else-if="isHasThanksPage">
                        <div v-if="isLatestPage"></div>
                        <button v-else-if="isOneLeftToLastPage"
                                @click="submit()"
                                :class="{'spinner-right':isLoadingBtn}"
                                class="btn-success mb-neg-9">پایان و ذخیره
                        </button>
                        <button
                            @click="nextItem(index)"
                            :class="{'spinner-right':isLoadingBtn}"
                            class="btn-primary">{{ item.payload.cta_btn_text }}
                        </button>
                    </template>
                    <template v-else>
                        <button v-if="!isLatestPage"
                                @click="nextItem(index)"
                                :class="{'spinner-right':isLoadingBtn}"
                                class="btn-primary">
                            {{ item.payload.cta_btn_text }}
                        </button>
                        <button v-else
                                @click="submit()"
                                :class="{'spinner-right':isLoadingBtn}"
                                class="btn-success mb-neg-9">پایان و ذخیره
                        </button>
                    </template>
                    <!--Buttons-->
                </div>
            </template>
        </div>
        <!--Footer-->
        <div class="footer justify-content-center justify-content-md-start">
            <!--Controls Items-->
            <button v-if="!isLatestPage" @click="nextItem(currentIndex)"
                    class="btn-circle sm btn-light-primary si-chevron-up-r"></button>
            <button v-if="!isFirstPage" @click="previousItem()"
                    class="btn-circle sm btn-light-primary si-chevron-down-r"></button>
            <span class="number">
                            <span>{{ currentPage }}</span> از <span>{{ fields?.items?.length }}</span> مرحله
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
        <!--Footer-->
    </div>
    <div v-else-if="showType ==='finish'" class="survey-screen">
        <div class="content-parent">
            <div class="content active">
                <div class="header">
                    <span class="title">ممنونم، پرسشنامه شما با موفقیت ذخیره شد </span>
                    <p class="paragraph">این پرسشنامه توسط سامانه آزمون ساز سون لرن ساخته شد</p>
                </div>
            </div>
        </div>
    </div>
    <div v-else-if="showType ==='empty-quiz'" class="survey-screen">
        <div class="content-parent">
            <div class="content active">
                <div class="header">
                    <span class="title">باتشکر از شما در مشارکت در آزمون</span>
                    <p class="paragraph">پس از بررسی و تصحیح آزمون نتیجه به شما اعلام خواهد شد</p>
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
import Accordion from 'primevue/accordion';
import AccordionTab from 'primevue/accordiontab';
import {number_format} from "../../../../assets/js/helpers";

export default {
    props: {
        surveySlug: String,
        surveyItemType: Object,
    },
    components: {
        'v-loading': Loading,
        StarRating,
        FileUpload,
        Accordion,
        AccordionTab,
    },
    data() {
        return {
            // loading handler
            isLoading: false,
            isLoadingBtn: false,
            // page handler
            currentIndex: 0,
            showType: 'survey',
            // error handler
            errorMessages: "",
            hasErrors: false,
            // Just for survey result
            selectedCandidate: [],
            candidateScores: [],
            // Just for quiz result
            quizResult: {
                answers: [],
                max_score: '',
                score: '',
                is_passed: '',
            },
            // response items(questions)
            fields: {
                items: [],
            },
            // user answer result
            answers: [],
            answersheet_id: null,
        }
    },
    mounted() {
        let self = this;
        let surveySlug = this.$props.surveySlug;
        self.isLoading = true;
        axios.get(`/form/${surveySlug}/?`).then(res => {
            self.fields = res.data.data;
            // To change the format of the object that comes from the response so that we can set our v-model easily.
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
            // To set the answer for a user who left the test halfway
            // Answers that have value are filtered and set
            let answersheet = res.data.answersheet;
            if (answersheet !== null) {
                self.setAnswers(answersheet.answers);
                self.answersheet_id = answersheet.id;
                self.currentIndex = answersheet.current_page - 1;
            }
            self.isLoading = false;
        }, res => {
            self.isLoading = false;
            this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
        });
    },
    methods: {
        number_format,
        previousItem() {
            let self = this;
            self.currentIndex--;
        },
        nextItem(index) {
            let self = this;
            let surveySlug = this.$props.surveySlug;
            if (index + 1 === self.fields.items.length) return;
            if (this.validate(index)) {
                self.isLoadingBtn = true;
                setTimeout(function () {
                    self.currentIndex = index + 1;
                    self.isLoadingBtn = false;
                }, 500);
                axios.post(`/form/${surveySlug}/next`, {
                    current_page: self.currentPage,
                    answers: self.filteredAnswers,
                }).then(res => {
                    self.answersheet_id = res.data.data.answersheet_id;
                }, res => {
                    this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
                });
            }
        },
        nextItemWithoutRequest(index){
            let self =this;
            self.isLoadingBtn = true;
            setTimeout(function () {
                self.currentIndex = index + 1;
                self.isLoadingBtn = false;
            }, 500);
        },
        submit(type) {
            let self = this;
            let surveySlug = this.$props.surveySlug;
            let showCandidatePage = false;
            let showResultQuizPage = false;
            let data = {
                answersheet_id: self.answersheet_id,
                answers: self.filteredAnswers,
                current_page: self.currentPage,
            };
            if (type === 'candidate') {
                data['return_candidate_score'] = true;
                showCandidatePage = true;
            } else if (type === 'quiz') {
                data['return_quiz_score'] = true;
                showResultQuizPage = true;
            }
            self.isLoading = true;
            axios.post(`/form/${surveySlug}/update`, data).then(res => {
                self.isLoading = false;
                if (self.isHasThanksPage) {
                    self.nextItemWithoutRequest(self.currentIndex);
                } else if (showCandidatePage) {
                    self.candidateScores = res.data.data.candidate_scores;
                    self.nextItemWithoutRequest(self.currentIndex);
                } else if (showResultQuizPage) {
                    if (res.data.data.quiz_result.auto_correct) {
                        self.quizResult = res.data.data.quiz_result;
                        self.nextItemWithoutRequest(self.currentIndex);
                    } else {
                        self.showType = 'empty-quiz';
                    }
                } else {
                    self.showType = 'finish';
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
        submitCandidate() {
            let self = this;
            self.isLoading = true;
            axios.post(`/form/${self.answersheet_id}/candidate`, {
                selected_candidate: self.selectedCandidate,
            }).then(res => {
                self.isLoading = false;
                self.showType = 'finish';
            }, res => {
                self.isLoading = false;
                this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
            });
        },
        validate(index) {
            let self = this;
            self.hasErrors = false;
            self.errorMessages = "";
            let item = self.answers[index];
            if (item !== undefined && item.validation_rules !== undefined) {
                let validationRules = item.validation_rules;
                if ((validationRules.is_required !== undefined &&
                        validationRules.is_required &&
                        item.value.length === 0) ||
                    (validationRules.is_required !== undefined &&
                        validationRules.is_required &&
                        item.value.length === null)) {
                    self.errorMessages = "لطفا فرم را کامل کنید";
                    this.showError();
                    return false;
                } else if (item.type === self.surveyItemType['Payment'] && !this.isPaidItem(item)) {
                    self.errorMessages = "لطفا گزینه انتقال به درگاه را کلیک کنید";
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
        },
        payment(item, index) {
            let form = document.createElement("form");
            form.method = 'POST';
            form.action = '/salesflow/payment/direct/request';
            function addInputField(name, value) {
                let input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value;
                form.appendChild(input);
            }
            // Add the provided parameters to the form
            addInputField('entity_id', item.id);
            addInputField('entity_type', "survey_items");
            addInputField('backUrl', window.location.href);
            addInputField('_token', document.querySelector('meta[name="_token"]').content);

            // Append the form to the container
            let container = document.getElementById('page');
            container.appendChild(form);

            // Submit the form
            form.submit();
        },
        setAnswers(answers) {
            let self = this;
            let answersWithValues = answers.filter(answer => answer.value !== null || answer.value !== "");
            answersWithValues.forEach(answer => {
                let index = self.answers.findIndex(a => a.id === answer.id);
                if (index > -1) {
                    self.answers[index].value = answer.value;
                }
            });
        },
        // To check whether item is a text input or not
        isNotInputtable(item) {
            return item.type === this.surveyItemType['WelcomePage']
                || item.type === this.surveyItemType['ThanksPage']
                || item.type === this.surveyItemType['CandidatePage'];
        },
        // To check if item is a text input or not
        isHasTextInput(item) {
            return item.type === this.surveyItemType['ShortText']
                || item.type === this.surveyItemType['Email']
                || item.type === this.surveyItemType['Number']
                || item.type === this.surveyItemType['Url']
        },
        // To check that item is not equal to the result pages
        isNotResultPage(item) {
            return item.type !== this.surveyItemType['SelectCandidate']
                && item.type !== this.surveyItemType['QuizResult'];
        },
        isPaymentPage(item) {
            return item.type === this.surveyItemType['Payment'];
        },
        isPaidItem(item) {
            let currentIndex = this.fields.items.findIndex(i => i.id === item.id);
            return this.fields.items[currentIndex].is_paid;
        }
    },
    watch: {},
    computed: {
        progressBarPercent: function () {
            return (((this.currentPage) / this.fields?.items?.length) * 100) + '%';
        },
        isHasThanksPage: function () {
            return parseInt(this.fields.items[this.fields.items.length - 1].type) === parseInt(this.$props.surveyItemType['ThanksPage']);
        },
        isHasSelectCandidatePage: function () {
            return parseInt(this.fields.items[this.fields.items.length - 1].type) === parseInt(this.$props.surveyItemType['SelectCandidate']);
        },
        isHasQuizResultPage: function () {
            return parseInt(this.fields.items[this.fields.items.length - 1].type) === parseInt(this.$props.surveyItemType['QuizResult']);
        },
        isHasDelayResult: function () {
            return parseInt(this.fields.result_display_delay) > 0;
        },
        isLatestPage() {
            return this.currentPage === this.fields.items.length;
        },
        isOneLeftToLastPage() {
            return this.currentPage === this.fields.items.length - 1;
        },
        isFirstPage() {
            return this.currentIndex === 0;
        },
        currentPage() {
            return this.currentIndex + 1;
        },
        filteredAnswers() {
            return this.answers.filter(item =>
                item.type !== this.surveyItemType['Page'] ||
                item.type !== this.surveyItemType['WelcomePage'] ||
                item.type !== this.surveyItemType['ThanksPage'] ||
                item.type !== this.surveyItemType['Payment'] ||
                item.type !== this.surveyItemType['SelectCandidate']);
        },
    }
}
</script>
<style lang="css">
.result-quiz:checked {
    background-color: var(--input-theme-focus) !important;
    border-color: var(--input-theme-focus) !important;
}
</style>
