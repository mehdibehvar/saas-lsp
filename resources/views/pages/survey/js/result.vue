<template>
    <v-loading v-model:active="isLoading" :can-cancel="false" :opacity="1" :is-full-page="true"
               :background-color="'#fff'"
               :color="'#2196f3'"/>
    <div v-if="showType ==='survey'" class="survey-screen">
        <div class="content-parent">
            <div class="content active" v-if="resultType === 'smart_form'">
                <div class="header mb-2">
                    <span class="title">{{ smart_form.item?.payload?.description_text }}</span>
                    <p class="paragraph">{{ smart_form.item?.payload?.question_text }}</p>
                </div>
                <template v-for="(candidate,i) in smart_form.candidate_scores">
                    <div class="card-checked simple mb-1">
                        <div class="header">
                                            <span style="font-size : 20px;" class="title"><button
                                                class="btn-circle btn-light-primary xs pt-1 m-0 ms-2">{{
                                                    i + 1
                                                }}</button>{{ candidate.title }}</span>
                        </div>
                        <input :disabled="smart_form.user_selected"
                               :checked="smart_form.user_selected && isSelectedCandidate(candidate)" class="hide"
                               type="radio"
                               v-model="selectedCandidate"
                               name="candidate" :value="candidate.id">
                    </div>
                </template>
                <button
                    @click="submitCandidate" v-if="!smart_form.user_selected"
                    class="btn-primary">ثبت و ارسال نهایی
                </button>
            </div>
            <div class="content active" v-if="resultType === 'quiz'">
                <div class="header mb-2">
                    <span class="title">{{ quiz.item?.payload?.description_text }}</span>
                </div>
                <div>
                    <span><b>حداکثر نمره : </b>{{ ~~quiz.max_score }}</span>
                    <br>
                    <span><b>نمره شما : </b>{{ ~~quiz.score }}</span>
                    <br>
                    <span><b>نتیجه : </b><span v-if="quiz.is_passed" class="text-success">قبولی</span><span
                        v-else class="text-danger">مردود</span></span>
                    <br>
                    <span v-if="!quiz.auto_correct"><b>پیام تصحیح کننده : </b>{{ quiz.notes }}</span>
                </div>
                <template v-for="(answer,answerIndex) in quiz.answers">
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
                                }} از {{ ~~answer.score }}) نمره</span>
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
                        <div v-else>
                            {{ answer.value }}
                        </div>
                    </div>
                </template>
            </div>
            <div class="footer justify-content-center justify-content-md-start">
                <!--Footer Message-->
                <a href="#" class="btn transparent p-0 sm me-auto d-none d-md-flex">
                    <img src="" alt="">
                    ساخته‌شده توسط پرسشنامه سون‌لرن
                </a>
                <!--Footer Message-->
            </div>
        </div>
    </div>
    <div v-else-if="showType ==='finish'" class="survey-screen">
        <div class="content-parent">
            <div class="content align-items-center text-center active">
                <div class="header">
                    <span class="title">ممنونم، پرسشنامه شما با موفقیت ذخیره شد </span>
                    <p class="paragraph">این پرسشنامه توسط سامانه آزمون ساز سون لرن ساخته شد</p>
                </div>
            </div>
        </div>
    </div>
    <div v-else-if="showType ==='empty-quiz'" class="survey-screen">
        <div class="content-parent">
            <div class="content align-items-center text-center active">
                <div class="header">
                    <span class="title">باتشکر از شما در مشارکت در آزمون</span>
                    <p class="paragraph">پس از بررسی و تصحیح آزمون نتیجه به شما اعلام خواهد شد</p>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import {defineComponent} from 'vue'
import Loading from "vue-loading-overlay";
import 'vue-loading-overlay/dist/vue-loading.css';

export default defineComponent({
    name: "result",
    components: {
        'v-loading': Loading,
    },
    props: {
        surveySlug: String,
    },
    data() {
        return {
            resultType: 'smart-form',
            showType: 'survey',
            selectedCandidate: [],
            isLoading: false,
            answersheet_id: null,
            smart_form: {
                item: '',
                candidateScores: [],
                user_selected: false,
                selected_candidates: [],
            },
            quiz: {
                item: '',
                answers: [],
                max_score: '',
                score: '',
                is_passed: '',
                is_it_corrected: false,
                auto_correct: false,
                notes: '',
            }
        }
    },
    mounted() {
        let self = this;
        let surveySlug = this.$props.surveySlug;
        self.isLoading = true;
        axios.get(`/form/${surveySlug}/result?`).then(res => {
            let data = res.data.data;
            self.resultType = data.type;
            self.answersheet_id = data.answersheet_id;
            self.$data[self.resultType] = data.result;
            if (self.resultType === 'quiz' && !self.quiz.is_it_corrected) {
                self.showType = 'empty-quiz';
            }
            self.isLoading = false;
        }, res => {
            self.isLoading = false;
            this.toast.error(res.response.data.message ?? 'خطایی رخ داده است');
        });
    },
    methods: {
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
        isSelectedCandidate(candidate) {
            return this.smart_form.selected_candidates.findIndex(c => c == candidate.id) > -1;
        }
    }
})
</script>
<style lang="css">
.result-quiz:checked {
    background-color: var(--input-theme-focus) !important;
    border-color: var(--input-theme-focus) !important;
}
</style>
