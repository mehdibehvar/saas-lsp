<template>
    <v-loading v-model:active="isLoading" :can-cancel="false" opacity="1" :is-full-page="true"
               :background-color="'#fff'"
               :color="'#2196f3'"/>
    <div class="survey-screen">
        <div class="content-parent">
            <template v-for="(item,index) in fields.items">
                <div class="content"
                     :class="{
                    'active' : currentIndex === index,
                    'passed' : currentIndex !==index,
                    'align-items-center': item.type === surveyItemType['Page'],
                     'text-center': item.type === surveyItemType['Page'],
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
                    <!--Inputs-->
                    <div v-if="
item.type === surveyItemType['ShortText']
|| item.type === surveyItemType['Email']
|| item.type === surveyItemType['Number']
|| item.type === surveyItemType['Url']
" class="input">
                        <input type="text" v-model="form[index].value">
                    </div>
                    <div v-else-if="item.type === surveyItemType['LongText']" class="input">
                        <div class="input textarea" style="height: 200px">
                            <textarea name="" v-model="form[index].value"></textarea>
                        </div>
                    </div>
                    <!--Inputs-->
                    <button v-if="currentIndex + 1 !== fields.items.length" @click="nextItem(index)"
                            class="btn-primary">{{ item.payload.cta_btn_text }}
                    </button>
                    <button v-else class="btn-primary">پایان و ذخیره</button>
                </div>
            </template>
            <!--                        <div class="content passed">
                                        <div class="header">
                                            <span class="title sm"><span class="text-primary">* </span>۲- میزان رضایتت از شرایط فعلی کاریت رو از ۱ تا ۱۰ چند ارزیابی می کنی؟</span>
                                            <p class="paragraph">لطفا میزان رضایت واقعی را کاملا صادقانه وارد نمایید</p>
                                        </div>
                                        <div class="star-rating">
                                            <input type="radio" id="star10" name="rate" value="10"/>
                                            <label for="star10" title="text">۱۰</label>
                                            <input type="radio" id="star9" name="rate" value="9"/>
                                            <label for="star9" title="text">۹</label>
                                            <input type="radio" id="star8" name="rate" value="8"/>
                                            <label for="star8" title="text">۸</label>
                                            <input type="radio" id="star7" name="rate" value="7"/>
                                            <label for="star7" title="text">۷</label>
                                            <input type="radio" id="star6" name="rate" value="6"/>
                                            <label for="star6" title="text">۶</label>
                                            <input type="radio" id="star5" name="rate" value="5"/>
                                            <label for="star5" title="text">۵</label>
                                            <input type="radio" id="star4" name="rate" value="4"/>
                                            <label for="star4" title="text">۴</label>
                                            <input type="radio" id="star3" name="rate" value="3"/>
                                            <label for="star3" title="text">۳</label>
                                            <input type="radio" id="star2" name="rate" value="2"/>
                                            <label for="star2" title="text">۲</label>
                                            <input type="radio" id="star1" name="rate" value="1"/>
                                            <label for="star1" title="text">۱</label>
                                        </div>
                                        <button class="btn-primary">تایید</button>
                                    </div>
                                  -->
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
                <img src="/front/default/img/logo-icon.svg" alt="">
                ساخته‌شده توسط پرسشنامه سون‌لرن
            </a>
            <!--Footer Message-->
            <!--ProgressBar-->
            <div class="progress-survey" :style="{width: progressBarPercent}"></div>
            <!--ProgressBar-->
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

export default {
    props: {
        surveySlug: Number,
        surveyItemType: Object,
    },
    components: {
        'v-loading': Loading,
    },
    data() {
        return {
            isLoading: false,
            currentIndex: 0,
            errorMessages: "",
            hasErrors: false,
            fields: {
                items: [],
            },
            form: [],
        }
    },
    mounted() {
        let self = this;
        let surveySlug = this.$props.surveySlug;
        self.isLoading = true;
        axios.get(`/frontend/survey/${surveySlug}/?`).then(res => {
            self.isLoading = false;
            self.fields = res.data.data;
            Object.entries(self.fields.items).map(([key, val], index) => {
                self.form[index] = {
                    id: val.id,
                    type: val.type,
                    value: '',
                    validation_rules: val.validation_rules,
                }
            });
        }, res => {
            toast.error(res.response.data.message ?? 'خطایی رخ داده است');
        });
    },
    methods: {
        previousItem() {
            let self = this;
            self.currentIndex--;
        },
        nextItem(index) {
            let self = this;
            if (index + 1 === self.fields.items.length) return;
            let item = self.fields.items[index];
            if (this.validate(index)) {
                self.currentIndex = index + 1;
            }
        },
        validate(index) {
            let self = this;
            self.hasErrors = false;
            self.errorMessages = "";
            let item = self.form[index];
            console.log(item);
            if (item !== undefined && item.validation_rules !== undefined) {
                let validationRules = item.validation_rules;
                console.log(validationRules.is_required !== undefined, validationRules.is_required, item.length);
                if (validationRules.is_required !== undefined &&
                    validationRules.is_required &&
                    item.value.length === 0) {
                    self.errorMessages = "لطفا فرم را کامل کنید";
                    this.showError();
                    return false;
                } else if (item.type === self.surveyItemType['Email'] && !this.validateEmail(item.value)) {
                    self.errorMessages = "فرمت ایمیل وارد شده اشتباه است";
                    this.showError();
                    return false;
                } else if (item.type === self.surveyItemType['Url'] && !this.validateURL(item.value)) {
                    self.errorMessages = "فرمت لینک وارد شده اشتباه است";
                    this.showError();
                    return false;
                } else if (item.type === self.surveyItemType['Number'] && !this.validateNumber(item.value)) {
                    self.errorMessages = "مقدار وارد شده حتما باید عددی باشد";
                    this.showError();
                    return false;
                } else if (validationRules.min !== undefined &&
                    item.value.length < validationRules.min) {
                    self.errorMessages = `مقدار وارد شده باید حداقل ${validationRules.min} حرف داشته باشد`;
                    this.showError();
                    return false;
                } else if (validationRules.max !== undefined &&
                    item.value.length > validationRules.max) {
                    self.errorMessages = `مقدار وارد شده باید حداکثر ${validationRules.max} حرف داشته باشد`;
                    this.showError();
                    return false;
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
        validateEmail(email) {
            return String(email)
                .toLowerCase()
                .match(
                    /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/
                );
        },
        validateNumber(string) {
            return !/\D/.test(string);
        },
        validateURL(string) {
            let url;
            try {
                url = new URL(string);
            } catch (_) {
                return false;
            }
            return url.protocol === "http:" || url.protocol === "https:";
        },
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
