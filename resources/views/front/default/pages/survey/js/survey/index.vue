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
                        <input type="text" v-model="form[index]">
                    </div>
                    <div v-if="item.type === surveyItemType['LongText']" class="input">
                        <div class="input textarea" style="height: 200px">
                            <textarea name="" v-model="form[index]"></textarea>
                        </div>
                    </div>
                    <!--Inputs-->
                    <button v-if="currentIndex + 1 !== fields.items.length" @click="nextItem(index,item)" class="btn-primary">{{ item.payload.cta_btn_text}}</button>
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
    <div v-if="false" class="toast-top-right danger active">
        <i class="si-alert-circle-r"></i>
        وارد کردن نام اجباری می‌باشد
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
        }, res => {
            toast.error(res.response.data.message ?? 'خطایی رخ داده است');
        });
    },
    methods: {
        previousItem() {
            let self = this;
            self.currentIndex--;
        },
        nextItem(index, item = null) {
            let self = this;
            if (index + 1 === self.fields.items.length) return;
            self.currentIndex = index + 1;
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
