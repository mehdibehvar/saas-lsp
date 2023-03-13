<template>
    <section>
        <div class="header p-0 card-info sticky-header">
            <div class="item active">
                <i class="icon si-box"></i>
                <div class="text">
                    <span class="title">افزودن مسیر شغلی</span>
                </div>
            </div>
        </div>
        <v-loading v-model:active="isLoading" :can-cancel="false" :is-full-page="true" :background-color="'#fff'"
                   :color="'#000'"/>
        <form @submit.prevent="save()" class="content padding ajax-form" method="post" action="">
            <div class="row justify-content-center">
                <div class="col-lg-10 padding-y">
                    <div class="row align-items-center">
                        <div class="col-xl-4 col-md-6">
                            <div class="input-group">
                                <label>نام فارسی</label>
                                <input type="text" name="name_fa" v-model="fields.name_fa" required>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="input-group ltr">
                                <label>English name</label>
                                <input type="text" name="name_en" v-model="fields.name_en" required>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="input-group ltr">
                                <label>Slug</label>
                                <input type="text" name="slug" v-model="fields.slug" required>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="input-group">
                                <label>مدت زمان پیشنهادی</label>
                                <input type="text" name="days_to_complete" placeholder="تعداد روز"
                                       v-model="fields.days_to_complete">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" class="btn-primary px-5 w-100 w-sm-fit float-start">ذخیره
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</template>

<script>
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';
import Number from "../../../survey/js/survey-editor/components/number.vue";

export default {
    components: {
        'v-loading': Loading,
    },
    props: {
        actionForm: String,
        careerPathId: Number,
    },
    data() {
        return {
            isLoading: false,
            fields: {
                name_fa: "",
                name_en: "",
                slug: "",
                days_to_complete: "",
            }
        }
    },
    mounted() {
        let self = this;
        if (this.$props.actionForm === 'update') {
            self.isLoading = true;
            axios.get(`/api/v1/lms/career-path/${this.$props.careerPathId}/`).then(res => {
                self.isLoading = false;
                self.fields = res.data.data;
            }, res => {
                self.isLoading = false;
                toast.error(res.response.data.message ?? 'خطایی رخ داده است');
            });
        }
    },
    methods: {
        save() {
            let self = this;
            self.isLoading = true;
            // updating...
            if (this.$props.actionForm === 'update') {
                self.fields.career_path_id = this.$props.careerPathId;
            }
            // saving ...
            axios.post('/api/v1/lms/career-path/save-info', {...this.fields}).then((res) => {
                toast.success(res.data.message)
                self.isLoading = false;
                window.location.href = '/lms/career-path/list';
            }).catch((res) => {
                self.isLoading = false;
                if (res.response.status === 422) {
                    let messages = res.response.data.data;
                    console.log(messages);
                    for (const index in messages) {
                        toast.error(messages[index][0]);
                    }
                } else {
                    toast.error('خطایی رخ داده است');
                }
            })
        }
    }
}
</script>

<style scoped>

</style>
