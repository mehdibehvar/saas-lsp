<template>
    <section>
        <v-loading v-model:active="isLoading" :can-cancel="false" :is-full-page="true" :background-color="'#fff'"
                   :color="'#1a77f3'"/>
        <div class="header px-1 card-info sticky-header d-flex justify-content-between">
            <div class="item active">
                <i class="icon si-box"></i>
                <div class="text">
                    <span v-if="actionForm==='create'" class="title">افزودن محصول</span>
                    <span v-else class="title">ویرایش محصول</span>
                </div>
            </div>
            <div class="mx-4">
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
                            <ckeditor :editor="editor" v-model="fields.short_description" height="100" ></ckeditor>
                        </div>
                        <div class="col-12">
                            <label>توضیحات کامل محصول</label>
                            <ckeditor :editor="editor" v-model="fields.long_description" ></ckeditor>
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
                                </div>
                            </div>
                        </template>
                        <div class="col-12 mt-5">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <span><b>قیمت ها</b></span>
                                    <div class="d-flex gap-2">
                                        <template v-for="(attribute,index) in effectiveAttributes">
                                            <button @click="selectAttributeVariant(index)"
                                                    class="w-100"
                                                    :class="selectedAttributeVariantIndex === index ? 'btn-success':'btn-warning'">
                                                انتخاب {{ attribute.name_fa }}
                                            </button>
                                        </template>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button @click="createVariant" class="btn-primary w-100">افزودن قیمت جدید
                                    </button>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <div v-for="(variant,index) in fields.variants" class="list-row sm grid ">
                                    <div class="d-flex justify-content-between align-items-center px-2 py-1">
                                        <div class="d-flex align-items-center justify-items-center gap-2">
                                            <div style="width:20px;height:20px;border-radius:50%"
                                                 :style="{backgroundColor:variant.value.color_code}"></div>
                                            <span>{{ variant.value.value_fa }}</span>
                                        </div>
                                        <div class="d-flex gap-2 ">
                                            <span> قیمت اصلی : {{ number_format(variant.price) }} تومان</span>
                                            |
                                            <span>قیمت با تخفیف : {{
                                                    number_format(variant.price_percent)
                                                }} تومان</span>
                                        </div>
                                        <div class="d-flex justify-items-center gap-2">
                                            <button class="btn" @click="editVariant(variant,index)"><i
                                                class="si si-edit-r"></i></button>
                                            <button class="btn" @click="deleteVariant(index)"><i
                                                class="si si-trash-r"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
                                <div v-for="(image,index) in fields.gallery_images" class="col-lg-3">
                                    <img :src="storage_action_url() + '/s/'+image.attachment.url" alt=""
                                         class="w-100 h-100">
                                    <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                        <button @click="deleteImage(index)" class="btn"><i class="si si-trash"></i>
                                        </button>
                                        <button @click="selectPrimaryImage(index)" class="btn"
                                                :class="{'btn-primary': image.is_main}"><i
                                            class="si si-target"></i></button>
                                    </div>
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
    <cp-variant-modal ref="variant-modal"/>
</template>

<script>
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';
import Dropdown from 'primevue/dropdown';
import AutoComplete from "primevue/autocomplete";
import variantModal from "./components/variant-modal.vue";
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';

export default {
    components: {
        Dropdown,
        AutoComplete,
        'cp-variant-modal': variantModal,
        'v-loading': Loading,
    },
    props: {
        actionForm: String,
        statuses: Array,
        storageApiKey: String,
        productId: Number,
    },
    data() {
        return {
            editor: ClassicEditor,
            authToken: '',
            isLoading: false,
            categories: [],
            attributes: [],
            effectiveAttributes: [],
            brands: [],
            recommendProducts: [],
            selectedRecommendProduct: null,
            selectedAttributeVariantIndex: undefined,
            uploadPercent: 0,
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
                gallery_images: [],
                recommended_products: [],
                variants: [],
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
                self.effectiveAttributes = res.data.data.effective_attributes;
                self.setSelectedAttributeVariantIndex();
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
                self.effectiveAttributes = res.data.data.effective_attributes;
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
                if (this.$props.actionForm === 'create') {
                    window.location.href = '/shop/product/list'
                }
            }).catch((res) => {
                this.isLoading = false;
                this.toast.error(res.response.data.message ?? __('general.messages.errors.error_occurred'))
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
            let nti = '';
            self.fields.recommended_products.forEach((item) => {
                nti += `nti[]=${item.id}&`;
            })
            axios.get(`/shop/product/list?s=${event.query}&category_id=${this.fields.category.id}&${nti}`, {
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
            let uploadUrl = self.storage_action_url() + '/process.php';
            formData.append("file", file);
            formData.append("api_key", this.$props.storageApiKey);
            axios.post(uploadUrl, formData, {
                transformRequest: (data, headers) => {
                    delete headers.common['X-Requested-With'];
                    return data;
                },
                headers: {
                    "Content-Type": "multipart/form-data",
                },
                onUploadProgress,
            }).then(res => {
                axios.post('/shop/product/images', {
                    file: res.data.data.data
                }).then(res => {
                    self.uploadPercent = 0;
                    self.fields.gallery_images.push(res.data.data);
                }, res => {
                    self.uploadPercent = 0;
                });
            });
        },
        selectPrimaryImage(index) {
            this.fields.gallery_images.forEach(image => {
                image.is_main = false;
            });
            this.fields.gallery_images[index].is_main = true;
        },
        deleteImage(index) {
            this.fields.gallery_images.splice(index, 1);
        },
        deleteVariant(index) {
            this.fields.variants.splice(index, 1);
        },
        selectAttributeVariant(index) {
            if (this.selectedAttributeVariantIndex !== index) {
                this.fields.variants = [];
            }
            this.selectedAttributeVariantIndex = index;
        },
        setSelectedAttributeVariantIndex() {
            let self = this;
            if (self.fields.variants.length > 0) {
                let currentAttributeId = self.fields.variants[0].attribute_id;
                console.log(currentAttributeId, self.effectiveAttributes.findIndex(attribute => attribute.id === currentAttributeId));
                self.selectedAttributeVariantIndex = self.effectiveAttributes.findIndex(attribute => attribute.id === currentAttributeId);
            }
        },
        createVariant() {
            if (this.selectedAttributeVariantIndex === undefined) {
                this.toast.warning('لطفا ویژگی مورد نظر را انتخاب کنید');
                return;
            }
            let attributeValues = this.effectiveAttributes[this.selectedAttributeVariantIndex]['values'];
            let attributeId = this.effectiveAttributes[this.selectedAttributeVariantIndex]['id'];
            this.$refs['variant-modal'].forceRender();
            this.$refs['variant-modal'].show(attributeValues, attributeId);
        },
        editVariant(variant, index) {
            this.$refs['variant-modal'].forceRender();
            this.$refs['variant-modal'].assignEditFields(variant, index);
        },
        storage_action_url() {
            return $('link#storage_url').attr('href');
        },
        number_format(number, decimals, dec_point, thousands_sep) {
            // Strip all characters but numerical ones.
            number = (number + '').replace(/[^0-9+\-Ee.]/g, '');
            var n = !isFinite(+number) ? 0 : +number,
                prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
                sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
                dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
                s = '',
                toFixedFix = function (n, prec) {
                    var k = Math.pow(10, prec);
                    return '' + Math.round(n * k) / k;
                };
            // Fix for IE parseFloat(0.55).toFixed(0) = 0;
            s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
            if (s[0].length > 3) {
                s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
            }
            if ((s[1] || '').length < prec) {
                s[1] = s[1] || '';
                s[1] += new Array(prec - s[1].length + 1).join('0');
            }
            return s.join(dec);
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

.ck-content { height:200px; }

</style>
