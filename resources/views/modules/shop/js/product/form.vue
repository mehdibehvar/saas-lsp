<template>
    <section>
        <v-loading v-model:active="isLoading" :can-cancel="false" :is-full-page="true" :background-color="'#fff'"
                   :color="'#000'"/>
        <div class="header p-0 card-info sticky-header">
            <div class="item active">
                <i class="icon si-box"></i>
                <div class="text">
                    <span v-if="actionForm==='create'" class="title">افزودن محصول</span>
                    <span v-else class="title">ویرایش محصول</span>
                </div>
            </div>
        </div>
        <div class="content padding">
            <div class="row justify-content-center">
                <div class="col-lg-10 padding-y">
                    <form class="row align-items-center">
                        <div class="col-6">
                            <div class="input-group">
                                <label>دسته بندی</label>
                                <AutoComplete option-label="name_fa" v-model="fields.category"
                                              :suggestions="categories"
                                              @item-select="selectCategory"
                                              @complete="searchCategory"/>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="input-group">
                                <label>وضعیت محصول</label>
                                <Dropdown v-model="fields.status" :options="statuses" option-label="label"
                                          option-value="value"
                                />
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="input-group">
                                <label>عنوان فارسی</label>
                                <input type="text" v-model="fields.title_fa">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="input-group ltr">
                                <label>English Title</label>
                                <input type="text" v-model="fields.title_en" class="ltr">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="input-group">
                                <label>برند</label>
                                <AutoComplete option-label="name_fa" v-model="fields.brand" :suggestions="brands"
                                              @complete="searchBrand"/>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="input-group ltr">
                                <label>Slug</label>
                                <input type="text" v-model="fields.slug" class="ltr">
                            </div>
                        </div>
                        <div class="col-12">
                            <label>توضیحات کوتاه محصول</label>
                            <QuillEditor theme="snow" v-model:content="fields.short_description" contentType="html"/>
                        </div>
                        <div class="col-12">
                            <label>توضیحات کامل محصول</label>
                            <QuillEditor theme="snow" v-model:content="fields.long_description" contentType="html"/>
                        </div>
                        <div class="col-12 mt-2">
                            <span><b>ویژگی های محصول</b></span>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-4">
                                <div>
                                    <span>عنوان ویژگی</span>
                                </div>
                                <div>
                                    <div class="input-group w-100">
                                        <Dropdown v-model="selectedCity" :options="cities" optionLabel="name"
                                                  class="w-100"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mt-5">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span><b>گالری تصاویر محصول</b></span>
                                </div>
                                <div>
                                    <button @click.prevent="save()" class="btn-primary w-100">ذخیره و ارسال</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 mt-4 me-auto">
                            <button @click.prevent="save()" class="btn-primary w-100">ذخیره و ارسال</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
import {QuillEditor} from '@vueup/vue-quill'
import '@vueup/vue-quill/dist/vue-quill.snow.css';
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';
import Dropdown from 'primevue/dropdown';
import AutoComplete from "primevue/autocomplete";

export default {
    components: {
        QuillEditor,
        'v-loading': Loading,
        Dropdown,
        AutoComplete,
    },
    props: {
        actionForm: String,
        statuses: Array,
    },
    data() {
        return {
            authToken: '',
            isLoading: false,
            categories: [],
            brands: [],
            cities: [
                {name: 'New York', code: 'NY'},
                {name: 'Rome', code: 'RM'},
                {name: 'London', code: 'LDN'},
                {name: 'Istanbul', code: 'IST'},
                {name: 'Paris', code: 'PRS'}
            ],
            fields: {
                title_fa: '',
                title_en: '',
                brand: '',
                category: '',
                slug: '',
                short_description: '',
                long_description: '',
                status: '',
            }
        }
    },
    mounted() {
        let self = this;
        self.authToken = this.$cookies.get('token');
        if (this.$props.actionForm === 'update') {

        } else {

        }
    },
    methods: {
        save() {
            this.isLoading = true;
            // updating...
            if (this.$props.actionForm === 'update' && this.$props.candidate) {
                axios.post(`/survey/candidate/${this.fields.id}/update`, {...this.fields}).then((res) => {
                    // this.toast.success(res.data.message)
                    this.isLoading = false;
                    window.location.href = '/survey/candidate/list'
                }).catch((res) => {
                    //this._handleValidationErrors(res);
                    // this.toast.error(res.response.data.message ?? __('general.messages.errors.error_occurred'))
                    this.isLoading = false;
                })

                return;
            }
            // inserting...
            axios.post('/survey/candidate/create', {...this.fields}).then((res) => {
                //this.toast.success(res.data.message)
                this.isLoading = false;
                window.location.href = '/survey/candidate/list'
            }).catch((res) => {
                //this._handleValidationErrors(res);
                //this.toast.error(res.response.data.message ?? __('general.messages.errors.error_occurred'))
                this.isLoading = false;
            })
        },
        searchCategory(event) {
            let self = this;
            axios.get(`/core/term/list?type=category&module=shop&s=${event.query}`, {
                headers: {
                    'Authorization': `Bearer ${self.authToken}`
                }
            }).then(res => {
                self.categories = res.data.data.terms.data;
            }, res => {
            });
        },
        searchBrand(event) {
            let self = this;
            axios.get(`/organization/list?s=${event.query}`, {
                headers: {
                    'Authorization': `Bearer ${self.authToken}`
                }
            }).then(res => {
                self.brands = res.data.data.organizations.data;
            }, res => {
            });
        },
        selectCategory() {
            axios.get(`/core/term/list?type=category&module=shop&s=${event.query}`, {
                headers: {
                    'Authorization': `Bearer ${self.authToken}`
                }
            }).then(res => {
                self.categories = res.data.data.terms.data;
            }, res => {
            });
        }
    }
}
</script>

<style>
.input-group span.p-dropdown-label.p-inputtext {
    margin-top: -9px !important;
}
</style>
