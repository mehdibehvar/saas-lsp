<template>
    <v-loading v-model:active="isLoading" :can-cancel="false" opacity="1" :is-full-page="true"
               :background-color="'#fff'"
               :color="'#2196f3'"/>
    <div class="survey-screen">
        <div class="content-parent">
            <div class="content active align-items-center text-center ">
                <div class="header">
                    <span class="title">سلام همکار عزیز
                            <br>
                            از اینکه با دقت کامل این فرم رو پر می کنی ممنونیم
                        </span>
                    <p class="paragraph">اطلاعات دریافت شده در این فرم برای بهبود وضعیت کاری شما و همینطور بهبود چیدمان
                        و فرایند ها در سازمان استفاده میشه.</p>
                </div>
                <button class="btn-primary">شروع کنیم</button>
            </div>
            <div class="content passed">
                <div class="header">
                    <span class="title sm"><span class="text-primary">* </span>۱- شماه موبایلت که همین الان فعاله و همیشه جواب میدی رو وارد کن:</span>
                </div>
                <div class="input">
                    <input type="text">
                    <label>مثلا ۰۹۱۲۴۷۵۸۶۹۷</label>
                </div>
                <button class="btn-primary">تایید</button>
            </div>
            <div class="content passed">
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
            <div class="content passed">
                <div class="header">
                    <span class="title sm"><span class="text-primary">* </span>۳- لطفا در مورد بیشترین چیزهایی که در شرایط کاری فعلی اذیتت می کنه و عامل ناراحتی و یا نارضایتیت هست برامون بگو:</span>
                    <p class="paragraph">مشکل و یا نقدی اگر هست و به گوش ما نرسه طبیعتا متوجه اش نمی شیم که برای رفعش
                        اقدام و یا مذاکره کنیم. پس حتما این سوال رو دقیق و صادقانه پاسخ بده</p>
                    <small class="subtitle">می‌توانید با SHIFT+ENTER به خط بعد بروید.</small>
                </div>
                <div class="input textarea" style="height: 200px">
                    <textarea name=""></textarea>
                    <label>محل درج پاسخ ...</label>
                </div>
                <button class="btn-primary">تایید</button>
            </div>
        </div>
        <div class="footer justify-content-center justify-content-md-start">
            <button class="btn-circle sm btn-light-primary si-chevron-up-r"></button>
            <button class="btn-circle sm btn-light-primary si-chevron-down-r"></button>
            <span class="number">
                            <span>{{ currentIndex + 1 }}</span> از <span>{{ fields?.items?.length }}</span> سوال رو پاسخ دادی
            </span>
            <a href="#" class="btn transparent p-0 sm me-auto d-none d-md-flex">
                <img src="/front/default/img/logo-icon.svg" alt="">
                ساخته‌شده توسط پرسشنامه سون‌لرن
            </a>
            <div class="progress-survey" style="width: 50%"></div>
        </div>
    </div>
    <div v-if="false" class="toast-top-right danger active">
        <i class="si-alert-circle-r"></i>
        وارد کردن نام اجباری می‌باشد
    </div>
</template>

<script>
import Loading from "vue-loading-overlay";
import 'vue-loading-overlay/dist/vue-loading.css';

export default {
    props: {
        surveySlug: Number,
    },
    components: {
        'v-loading': Loading,
    },
    data() {
        return {
            isLoading: false,
            currentIndex: 0,
            fields: {
                items: [],
            }
        }
    },
    mounted() {
        let self = this;
        let surveySlug = this.$props.surveySlug;
        self.isLoading = true;
        axios.get(`/frontend/survey/${surveySlug}`).then(res => {
            self.isLoading = false;
            self.fields = res.data.data;
        }, res => {
            toast.error(res.response.data.message ?? 'خطایی رخ داده است');
        });
    },
    methods: {}
}
</script>

<style scoped>

</style>
