<template>
    <div class="line-separator mx-4 mb-0" style="border-bottom-color: var(--primary-30);">
        سوالات پرسشنامه
    </div>
    <span
        class="fs-15 fw-300 mx-4 mb-4 text-secondary-85">نوع سوال مورد نظر را از ستون سمت راست انتخاب کنید</span>
    <section class="parent flex-row">
        <section class="md h-fit sticky-top bg-transparent">
            <div class="content bg-transparent">
                <div class="row" style="--bs-gutter-x: 12px !important;gap: 12px 0 !important;">
                    <div class="col-lg-6">
                        <button @click="showModal('shortText')" class="w-100 justify-content-start"
                                style="--border: white">
                            <i class="square me-neg-8 si-chart-bar-r" style="background: #89f5e1"></i>
                            متنی پاسخ کوتاه
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button class="w-100 justify-content-start" style="--border: white">
                            <i class="square me-neg-8 si-chart-bar-r" style="background: #90f589"></i>
                            متنی پاسخ بلند
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button class="w-100 justify-content-start" style="--border: white">
                            <i class="square me-neg-8 si-list-unordered-2-r" style="background: #eef589"></i>
                            چند‌گزینه‌ای
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button class="w-100 justify-content-start" style="--border: white">
                            <i class="square me-neg-8 si-email-r" style="background: #f589bf"></i>
                            لیست کشویی
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button class="w-100 justify-content-start" style="--border: white">
                            <i class="square me-neg-8 si-hashtag-r" style="background: #8d89f5"></i>
                            عدد
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button class="w-100 justify-content-start" style="--border: white">
                            <i class="square me-neg-8 si-at-r" style="background: #89f5bf"></i>
                            ایمیل
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button class="w-100 justify-content-start" style="--border: white">
                            <i class="square me-neg-8 si-star-r" style="background: #f5e789"></i>
                            درجه‌بندی
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button class="w-100 justify-content-start" style="--border: white">
                            <i class="square me-neg-8 si-paperclip-r" style="background: #f5af89"></i>
                            لینک/وب‌سایت
                        </button>
                    </div>
                    <div class="col-lg-6">
                        <button class="w-100 justify-content-start" style="--border: white">
                            <i class="square me-neg-8 si-import-2-r" style="background: #f589af"></i>
                            آپلود فایل
                        </button>
                    </div>
                    <div class="col-6">
                        <button class="w-100 justify-content-start" style="--border: white">
                            <i class="square me-neg-8 si-credit-card-r" style="background: #89c8f5"></i>
                            پرداخت
                        </button>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div>
                <template v-for="(item,index) in items">
                    <div class="list-row sm">
                        <div class="content hover-action">
                            <div class="scrollable">
                                <button class="justify-content-start ms-4" style="--border: white">
                                    <i class="square me-neg-8 si-align-right-2-r" style="background: #e789f5"></i>
                                    <span class="position-relative top-pos-2 me-1">{{ index + 1 }}</span>
                                </button>
                                <span class="title">{{ item.title }}</span>
                            </div>
                            <div class="ha-show row-icon btn-circle sm si-more-vert dropdown left"
                                 data-jsc="dropdown">
                                <div class="menu">
                                    <a href="/">تکرار</a>
                                    <a data-jsc="modal#delete-question">حذف</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </section>
    </section>
    <short-text ref="shortText"/>
</template>

<script>
import shortText from "./components/short-text.vue";

export default {
    components: {
        'short-text': shortText,
    },
    data() {
        return this.initialState();
    },
    methods: {
        initialState() {
            return {
                key: 0,
                show: true,
                items: [],
            }
        },
        showModal(name) {
            this.$refs[name].forceRender();
            this.$refs[name].counterItems();
            this.$refs[name].isShow = true;
        },
    }
}
</script>

<style scoped>

</style>
