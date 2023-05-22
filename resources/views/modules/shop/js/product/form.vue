<template>
    <section>
        <v-loading v-model:active="isLoading" :can-cancel="false" :is-full-page="true" :background-color="'#fff'"
                   :color="'#000'"/>
        <div class="header p-0 card-info sticky-header d-flex justify-content-between">
            <div class="item active">
                <i class="icon si-box"></i>
                <div class="text">
                    <span v-if="actionForm==='create'" class="title">افزودن محصول</span>
                    <span v-else class="title">ویرایش محصول</span>
                </div>
            </div>
            <div class="ml-2">
                <button @click="save()" class="btn-primary w-100">ذخیره و ارسال</button>
            </div>
        </div>
        <div class="content padding">
            <div class="row justify-content-center">
                <div class="col-lg-10 padding-y">
                    <div class="row align-items-center">
                        <div class="col-6">
                            <template v-if="actionForm === 'update'">
                                <div class="input-group">
                                    <label>دسته بندی</label>
                                    <AutoComplete option-label="name_fa" v-model="fields.category"
                                                  :suggestions="categories"
                                                  @item-select="selectCategory"
                                                  @complete="searchCategory"/>
                                </div>
                            </template>
                            <template v-else>
                                <span> دسته بندی : {{ fields.category.name_fa }}</span>
                            </template>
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
                                <input type="text" v-model="fields.slug" class="ltr" name="slug">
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
                        <template v-if="attributes.length">
                            <div v-for="(attribute,index) in attributes" class="col-12">
                                <div class="d-flex align-items-center gap-4">
                                    <div>
                                        <span>{{ attribute.name_fa }}</span>
                                    </div>
                                    <div>
                                        <div class="input-group" style="width:250px">
                                            <Dropdown dir="rtl" optionValue="id"
                                                      :options="attribute.values"
                                                      v-model="fields.attributes[attribute.id]"
                                                      optionLabel="value_fa"
                                                      showClear
                                                      class="w-100"/>
                                        </div>
                                    </div>
                                    <!--                                    <div>
                                                                            <button type="button" v-if="!isSelectedAttribute(attribute.id)"
                                                                                    @click="selectAttribute(attribute.id)"
                                                                                    class="btn-warning w-100">انتخاب
                                                                            </button>
                                                                            <button type="button" v-else @click="deleteAttribute(attribute.id)"
                                                                                    class="btn-danger w-100">حذف
                                                                            </button>
                                                                        </div>-->
                                </div>
                            </div>
                        </template>
                        <div class="col-12 mt-5">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span><b>گالری تصاویر محصول</b></span>
                                </div>
                                <div class="d-flex gap-2">
                                    <input type="file" accept="image/*" class="d-none" name="file" id="file-input">
                                    <label class="btn-outline-primary w-100" for="file-input" id="file-label">
                                        <i class="si-plus-r"></i> انتخاب فایل
                                    </label>
                                    <button @click="uploadImage()" class="btn-primary w-100">آپلود تصویر جدید
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <div class="progress">
                                        <div class="progress-bar" style="--bg:var(--primary)"
                                             :style="{width:uploadPercent + '%'}" v-if="uploadPercent>0">
                                            % {{ uploadPercent }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div v-for="image in fields.images" class="col-lg-3">
                                    <img src="https://fakeimg.pl/300x300" alt="" class="w-100 h-100">
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mt-5">
                            <div class="d-flex align-items-center gap-3">
                                <div>
                                    <span><b>محصولات پیشنهادی</b></span>
                                </div>
                                <div>
                                    <AutoComplete placeholder="جستجو در بین محصولات" option-label="title_fa"
                                                  v-model="selectedRecommendProduct" :suggestions="recommendProducts"
                                                  @complete="searchRecommendProduct"/>
                                </div>
                                <div>
                                    <button @click="addRecommendProduct" class="btn-outline-primary w-100">
                                        <i class="si si-plus-r"></i>
                                        افزودن
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div v-for="(product,index) in fields.recommended_products" class="list-row sm grid">
                                <div class="d-flex justify-content-between align-items-center px-2">
                                    <div><img src="https://fakeimg.pl/50x50" alt=""></div>
                                    <div class="d-flex gap-2 ">
                                        <span>{{ product.title_fa }} </span>
                                        |
                                        <span>{{ product.category?.name_fa }}</span>
                                    </div>
                                    <div><span>2.500.000 تومان</span></div>
                                    <div>
                                        <button class="btn" @click="deleteRecommendProduct(index)"><i
                                            class="si si-trash-r"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 mt-4 me-auto">
                            <button @click="save()" class="btn-primary w-100">ذخیره و ارسال</button>
                        </div>
                    </div>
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
        storageApiKey: String,
        productId: Number,
    },
    data() {
        return {
            authToken: '',
            isLoading: false,
            categories: [],
            attributes: [],
            brands: [],
            recommendProducts: [],
            selectedRecommendProduct: null,
            uploadPercent: 0,
            // form values
            values: [],
            fields: {
                title_fa: '',
                title_en: '',
                brand: '',
                category: '',
                slug: '',
                short_description: '',
                long_description: '',
                status: '',
                attributes: [],
                images: [],
                recommended_products: [],
            }
        }
    },
    mounted() {
        let self = this;
        self.authToken = this.$cookies.get('token');
        if (this.$props.actionForm === 'update') {
            self.isLoading = true;
            axios.get(`/shop/product/${this.$props.productId}/edit`).then(res => {
                self.isLoading = false;
                self.fields = res.data.data.product;
                self.attributes = res.data.data.attributes;
            }, res => {
                self.isLoading = false;
            });
        } else {
            self.isLoading = true;
            let searchParams = new URLSearchParams(window.location.search);
            let categoryId = searchParams.get('category_id');
            axios.get(`/shop/product/add?category_id=${categoryId}`).then(res => {
                self.isLoading = false;
                self.fields.category = res.data.data.category;
                self.attributes = res.data.data.attributes;
            }, res => {
                self.isLoading = false;
            });
        }
    },
    methods: {
        save() {
            let self = this;
            self.isLoading = true;
            // updating...
            if (this.$props.actionForm === 'update') {
                self.fields.product_id = this.$props.productId;
            }
            axios.post(`/shop/product/save`, {...self.fields}).then((res) => {
                this.toast.success(res.data.message)
                self.isLoading = false;
                window.location.href = '/shop/product/list'
            }).catch((res) => {
                // this.toast.error(res.response.data.message ?? __('general.messages.errors.error_occurred'))
                this.isLoading = false;
                if (res.response.status === 422) {
                    let messages = res.response.data.message;
                    console.log(messages);
                    for (const index in messages) {
                        this.toast.error(messages[index][0]);
                    }
                } else {
                    this.toast.error('خطایی رخ داده است');
                }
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
        searchRecommendProduct(event) {
            let self = this;
            axios.get(`/shop/product/list?s=${event.query}&category_id=${this.fields.category.id}`, {
                headers: {
                    'Authorization': `Bearer ${self.authToken}`
                }
            }).then(res => {
                self.recommendProducts = res.data.data.products.data;
            }, res => {
            });
        },
        addRecommendProduct() {
            this.fields.recommended_products.push(this.selectedRecommendProduct);
            this.selectedRecommendProduct = null;
        },
        deleteRecommendProduct(index) {
            this.fields.recommended_products.splice(index, 1);
        },
        selectCategory() {
            let self = this;
            self.isLoading = true;
            axios.get(`/core/attribute/list?entity=shop_product&category_id=${self.fields.category.id}`, {
                headers: {
                    'Authorization': `Bearer ${self.authToken}`
                }
            }).then(res => {
                self.isLoading = false;
                self.attributes = res.data.data.attributes.data;
            }, res => {
                self.isLoading = false;
            });
        },
        isSelectedAttribute(attributeId) {
            let self = this;
            if (self.values[attributeId] === undefined) {
                return false;
            }
            return self.fields.attributes.findIndex((element, index) => {
                return element.attribute_id == attributeId;
            }) > -1;
        },
        selectAttribute(attributeId) {
            let self = this;
            if (self.values[attributeId] === undefined) {
                this.toast.error('لطفا مقدار ويژگی را انتخاب کنید');
                return;
            }
            self.fields.attributes.push({
                attribute_id: attributeId,
                value_id: self.values[attributeId],
            });

        },
        deleteAttribute(attributeId) {
            let self = this;
            let index = self.fields.attributes.findIndex((element, index) => {
                return element.attribute_id == attributeId;
            });
            if (index > -1) {
                self.fields.attributes.splice(index, 1);
            }
        },
        uploadImage() {
            let self = this;
            const onUploadProgress = (progressEvent) => {
                const {loaded, total} = progressEvent;
                let percent = Math.floor((loaded * 100) / total);
                if (percent <= 100) {
                    self.uploadPercent = percent;
                }
            };
            const file = document.getElementById("file-input").files[0];
            const formData = new FormData();
            const storage_action_url = (baseUrl = null) => {
                baseUrl = baseUrl ?? $('link#storage_url').attr('href');
                return baseUrl + '/process.php';
            };
            formData.append("file", file);
            formData.append("api_key", this.$props.storageApiKey);
            axios.post(storage_action_url(), formData, {
                transformRequest: (data, headers) => {
                    delete headers.common['X-Requested-With'];
                    return data;
                },
                headers: {
                    "Content-Type": "multipart/form-data",
                },
                onUploadProgress,
            }).then(res => {
                self.uploadPercent = 0;
                /*axios.post(`/api/v1/lms/product-item/${self.fields.id}/attachments`, {
                    title: self.attachment.title,
                    type: self.attachment.type,
                    file: JSON.stringify(res.data.data.data),
                }, {
                    headers: {
                        'Authorization': `Bearer ${parentData.authToken}`
                    }
                }).then(res => {
                    self.uploadPercent = 0;
                    this.toast.success(res.data.message);
                    self.attachment.title = "";
                    file.value = null;
                    self.attachments.push(res.data.data.attachment);
                }, res => {
                    self.uploadPercent = 0;

                });*/
                self.fields.images.push(res.data.data.data);
            });
        }
    }
}
</script>

<style>
.input-group span.p-dropdown-label.p-inputtext {
    margin-top: -9px !important;
}

.p-dropdown .p-dropdown-clear-icon {
    right: unset !important;
    left: 3rem !important;
}
</style>
