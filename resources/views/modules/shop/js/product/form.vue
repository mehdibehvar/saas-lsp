<script setup>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import Dropdown from "primevue/dropdown";
import Checkbox from 'primevue/checkbox';
import AutoComplete from "primevue/autocomplete";
import VariantModal from "./components/VariantModal.vue";
import AddPrice from "./components/AddPrice.vue";
import SuggestedProducts from "./components/SuggestedProducts.vue";
import ConfirmDialog from "primevue/confirmdialog";
import {useConfirm} from "primevue/useconfirm";
import ImageGallery from "./components/ImageGallery.vue";
import Cookies from "js-cookie";
import {ref, onMounted, defineComponent} from "vue";
import axios from "axios";
import VueCkeditor from "../../../../components/vue/common/VueCkeditor.vue";

defineComponent({
    components: {
        Dropdown,
        Loading,
        AutoComplete,
        ConfirmDialog,
        Checkbox,
        VariantModal,
        ImageGallery,
        SuggestedProducts,
        AddPrice,
        VueCkeditor

    },
});
const props = defineProps({
    actionForm: String,
    statuses: Array,
    productId: Number,
    uniqueId:String,
});
const confirm = useConfirm();
const authToken = ref("");
const categoryId = ref(null);
const isLoading = ref(false);
const categories = ref([]);
const attributes = ref([]);
const additives = ref([]);
const effectiveAttribute = ref({});
const brands = ref([]);
const uploadPercent = ref(0);
const fields = ref({
    title_fa: "",
    title_en: "",
    brand: "",
    category: "",
    slug: "",
    category_id: '',
    short_description: "",
    long_description: {
        full: ""
    },
    status: "",
    attributes: [],
    gallery_images: [],
    recommended_products: [],
    variants: [],
    additives: [],
});

const variantModalRef = ref(null);

onMounted(async () => {
    authToken.value = Cookies.get("token");;
    if (props.actionForm === "update") {
        isLoading.value = true;
        fields.value = await getProduct();
        attributes.value = await getAttributes(fields.value.category_id, false, 'attribute');
        effectiveAttribute.value = (await getAttributes(fields.value.category_id, true, 'attribute'))[0];
        additives.value = await getAttributes(fields.value.category_id, false, 'additive');
        isLoading.value = false;
    } else {
        isLoading.value = true;
        const searchParams = new URLSearchParams(window.location.search);
        categoryId.value = searchParams.get("category_id");
        await getCategory();
        attributes.value = await getAttributes(categoryId.value, false, 'attribute');
        effectiveAttribute.value = (await getAttributes(categoryId.value, true, 'attribute'))[0];
        additives.value = await getAttributes(categoryId.value, false, 'additive');
        fields.value.status = props.statuses[0].value;
        isLoading.value = false;
    }
});
const save = () => {
    isLoading.value = true;
    if (props.actionForm === "update") {
        fields.value.product_id = props.productId;
    }
    axios
        .post(route('shop.product.save'), {...fields.value})
        .then((res) => {
            toast(res.data.message, "success");
            isLoading.value = false;
            if (props.actionForm === "create") {
                window.location.href = safe_route('shop.product.list');
            }
        })
        .catch((error) => {
            isLoading.value = false;
            if (error.response?.status === 422) {
                toast(error.response.data.message, "danger");
            } else {
                toast("خطایی رخ داده است", "danger");
            }
        });
};
const searchCategory = async (event) => {
    try {
        const res = await axios.get(route('core.term.api.admin.v3.term.index', {
            search: 'type:category;module:shop;title_fa:' + event.query,
        }));
        categories.value = res.data.result;
    } catch (error) {
        console.log(error);
    }
};
const selectCategory = async () => {
    try {
        isLoading.value = true;
        const res = await axios.get(route('core.attribute.list', {
            entity: 'shop_product',
            category_id: fields.value.category.id
        }));
        attributes.value = res.data.data.attributes.data;
    } catch (error) {
        console.error(error);
    } finally {
        isLoading.value = false;
    }
};
const searchBrand = (event) => {
    axios
        .get(route('core.brand.list', {
            s: event.query
        }))
        .then((res) => {
            brands.value = res.data.data.brands.data;
        })
        .catch((error) => {
            console.error(error);
        });
};
const getCategory = async () => {
    try {
        const res = await axios.get(route('core.term.api.admin.v3.term.show', {id: categoryId.value}));
        fields.value.category = res.data.result;
    } catch (error) {
        console.log(error);
    }
}
const getAttributes = async (categoryId, isEffectiveInPrice, template) => {
    try {
        const res = await axios.get(route('core.attribute.api.admin.v3.attribute.all', {
            term_id: categoryId,
            is_effective_in_price: isEffectiveInPrice,
            template: template
        }));
        return res.data.result;
    } catch (error) {
        console.log(error);
    }
}
const getProduct = async () => {
    try {
        const res = await axios.get(route('shop.api.admin.v3.product.show', {
            id: props.productId,
        }));
        let product = res.data.result;
        let attributes = product.attributes = res.data.result.attributes.map(function (attribute) {
            return {
                'attribute_id': attribute.id,
                'value_id': attribute.value.id
            }
        });
        let additives = product.additives = res.data.result.additives.map(function (attribute) {
            return {
                'attribute_id': attribute.id,
            }
        });
        let additiveValues = [];
        let values = [];
        attributes.forEach(function (attribute) {
            values[attribute['attribute_id']] = attribute['value_id'];
        });
        additives.forEach(function (additive) {
            additiveValues[additive['attribute_id']] = [additive['attribute_id']];
        });
        product.attributes = Object.entries(values)
            .filter(([key, value]) => value !== undefined)
            .reduce((obj, [key, value]) => {
                obj[key] = value;
                return obj;
            }, {});
        ;
        product.additives = Object.entries(additiveValues)
            .filter(([key, value]) => value !== undefined)
            .reduce((obj, [key, value]) => {
                obj[key] = value;
                return obj;
            }, {});
        return product;
    } catch (error) {
        console.log(error);
    }
}

const handleAddRecProduct = (selectedRecommendProduct) => {
    if (!selectedRecommendProduct.value) {
        return;
    } else {
        fields.value.recommended_products.push(selectedRecommendProduct.value);
        selectedRecommendProduct.value = null;
    }
};

const handleDeleteRecommendProduct = (index) => {
    fields.value.recommended_products.splice(index, 1);
};

const handleUploadImage = async () => {
    const onUploadProgress = (progressEvent) => {
        const {loaded, total} = progressEvent;
        let percent = Math.floor((loaded * 100) / total);
        if (percent <= 100) {
            uploadPercent.value = percent;
        }
    };

    const file = document.getElementById("file-input").files[0];
    const formData = new FormData();
    formData.append("file", file);
    formData.append("api_key", window.storage_api_key);
    try {
        const uploadUrl = $("link#storage_url").attr("href") + "/process.php";
        const res = await axios.post(uploadUrl, formData, {
            transformRequest: (data, headers) => {
                if (headers.common != undefined) {
                    delete headers.common["X-Requested-With"];
                } else {
                    delete headers["X-Requested-With"];
                }

                return data;
            },
            headers: {
                "Content-Type": "multipart/form-data",
            },
            onUploadProgress,
        });

        const imageRes = await axios.post(route('shop.product.images'), {
            file: res.data.data.data
        });
        uploadPercent.value = 0;
        fields.value.gallery_images.push(imageRes.data.data);
    } catch (error) {
        uploadPercent.value = 0;
        let message = error.response.data.data.message;
        toast(message ? message : "خطایی رخ داده است", "danger");
    }
};

const handleSelectPrimaryImage = (index) => {
    fields.value.gallery_images.forEach((image) => {
        image.is_main = false;
    });
    fields.value.gallery_images[index].is_main = true;
};

const handleDeleteImage = (index) => {
    const confirmOptions = {
        message: "آیا از حذف این تصویر مطمئنید ؟",
        header: "تاییدیه حذف",
        acceptLabel: "بلی",
        rejectLabel: "نه",
        accept: () => {
            fields.value.gallery_images.splice(index, 1);
        },
    };

    confirm.require(confirmOptions);
};

const handleDeleteVariant = (index) => {
    const confirmOptions = {
        message: `آیا از حذف این قیمت بر اساس ${effectiveAttribute.value.name_fa} مطمئنید ؟`,
        header: "تاییدیه حذف",
        acceptLabel: "بلی",
        rejectLabel: "نه",
        accept: () => {
            fields.value.variants.splice(index, 1);
        },
    };

    confirm.require(confirmOptions);
};
const handleEditVariant = (variant, index) => {
    const attribute = effectiveAttribute.value;
    variantModalRef.value.forceRender();
    variantModalRef.value.assignEditFields(variant, index, attribute);
};
const handleCreateVariant = () => {
    const attribute = effectiveAttribute.value;
    variantModalRef.value.forceRender();
    variantModalRef.value.show(attribute);
};


const handleVariantStored = (variantData) => {
    fields.value.variants.push(variantData);
};
const handleVariantUpdate = ({index, data}) => {
    fields.value.variants[index] = data;
};
// update long description
const updateDescription = (newDescription) => {
  fields.value.long_description.full = newDescription;
};
//update short description
const updateShortDescription = (newDescription) => {
  fields.value.short_description = newDescription;
};
</script>

<template>
    <div class="dash-content">
        <ConfirmDialog/>
        <Loading
            v-model:active="isLoading"
            :can-cancel="false"
            :is-full-page="true"
            :backgroundColor="'primary-50'"
            :color="'#1a77f3'"
        />
        <div class="dash-content p-stable d-flex flex-column flex-xl-row">
            <section class="parent min-h-fit">
                <div class="header p-0 card-info responsive-md">
                    <div class="item active">
                        <i class="icon si-box"></i>
                        <div class="text">
                            <span v-if="actionForm === 'create'" class="title"
                            >افزودن محصول</span
                            >
                            <span v-else class="title">ویرایش محصول</span>
                        </div>
                    </div>
                    <div class="item py-0 me-auto padding-s">
                        <button @click="save()" class="btn-success btn sm">
                            <i class="si-diskette d-none d-sm-flex"></i>
                            ذخیره و ارسال
                        </button>
                    </div>
                </div>
                <div class="content padding">
                    <div class="row justify-content-center">
                        <div class="col-12 col-lg-10 padding-y">
                            <div class="row align-items-center">
                                <div class="col-12 col-sm-6">
                                    <div class="input-group">
                                        <label>عنوان فارسی</label>
                                        <input
                                            type="text"
                                            v-model="fields.title_fa"
                                        />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <div class="input-group ltr">
                                        <label>English Title</label>
                                        <input
                                            type="text"
                                            v-model="fields.title_en"
                                            class="ltr"
                                        />
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <AutoComplete
                                        option-label="name_fa"
                                        v-model="fields.brand"
                                        :suggestions="brands"
                                        @complete="searchBrand"
                                        placeholder="جستجوی برند..."
                                    />
                                </div>
                                <div class="col-12 col-sm-6">
                                    <div class="input-group ltr">
                                        <label>Slug</label>
                                        <input
                                            type="text"
                                            v-model="fields.slug"
                                            class="ltr"
                                            name="slug"
                                        />
                                    </div>
                                </div>
                                <div class="col-12 vue-text-editor">
                                    <label class="my-2 fw-700"
                                    >توضیحات کوتاه محصول</label
                                    >
                                    <VueCkeditor editor-type="mini" v-if="productId" 
                                     :entity-id="JSON.stringify(productId)"
                                      entity-type="shop_products" 
                                      :description="fields.short_description" 
                                     @update:description="updateShortDescription"
                                     placeholder="توضیحات کوتاه قلاب را وارد کنید"
                                      ></VueCkeditor>
                                    <VueCkeditor editor-type="mini" v-else :unique-id="uniqueId"
                                     :description="fields.short_description" 
                                      @update:description="updateShortDescription"
                                     placeholder="توضیحات کوتاه قلاب را وارد کنید"
                                      ></VueCkeditor>
                                </div>
                                <div class="col-12 vue-full-editor">
                                    <label class="my-2 fw-700"
                                    >توضیحات کامل محصول</label
                                    >
                                    <VueCkeditor v-if="productId"  :entity-id="JSON.stringify(productId)" entity-type="shop_products" :description="fields.long_description.full" @update:description="updateDescription" ></VueCkeditor>
                                    <VueCkeditor v-else :unique-id="uniqueId" :description="fields.long_description.full" @update:description="updateDescription" ></VueCkeditor>
                                </div>
                                <AddPrice
                                    :categoryId="categoryId"
                                    :variants="fields.variants"
                                    :effectiveAttribute="effectiveAttribute"
                                    @deleteVariant="handleDeleteVariant"
                                    @editVariant="handleEditVariant"
                                    @createVariant="handleCreateVariant"
                                />
                                <ImageGallery
                                    :galleryImage="fields.gallery_images"
                                    :uploadPercent="uploadPercent"
                                    @selectPrimaryImage="
                                        handleSelectPrimaryImage
                                    "
                                    @deleteImage="handleDeleteImage"
                                    @uploadImage="handleUploadImage"
                                />
                                <SuggestedProducts
                                    @addRecommendProduct="handleAddRecProduct"
                                    @deleteRecommendProduct="
                                                                        handleDeleteRecommendProduct
                                                                    "
                                    :categoryId="fields.category.id"
                                    :recProducts="fields.recommended_products"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="parent radius sm min-h-fit full--xl">
                <section class="simple ps-2 py-2 gap-4">
                    <div v-if="actionForm === 'update'" class="">
                        <label class="title flex-shrink-0">دسته بندی</label>
                        <AutoComplete
                            option-label="name_fa"
                            v-model="fields.category"
                            :suggestions="categories"
                            @item-select="selectCategory"
                            @complete="searchCategory"
                            placeholder="جستجو..."
                        />
                    </div>
                    <label class="title flex-shrink-0" v-else>
                        دسته بندی : {{ fields.category.name_fa }}</label
                    >
                </section>
                <section class="collapse">
                    <div class="header">
                        <span class="title">وضعیت محصول:</span>
                        <span
                            class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"
                        ></span>
                    </div>
                    <div
                        class="content collapse-content padding-x padding-bottom"
                    >
                        <div class="row">
                            <div class="col-12">
                                <Dropdown
                                    v-model="fields.status"
                                    :options="statuses"
                                    optionLabel="label"
                                    optionValue="value"
                                    class="w-100 p-2"
                                    placeholder="وضعیت را انتخاب کنید..."
                                />
                            </div>
                        </div>
                    </div>
                </section>
                <section class="collapse">
                    <div class="header">
                        <span class="title">ویژگی های محصول:</span>
                        <span
                            class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"
                        ></span>
                    </div>
                    <div
                        class="content collapse-content padding-x padding-bottom"
                    >
                        <div class="row" v-if="attributes.length">
                            <div
                                v-for="(attribute, index) in attributes"
                                class="col-12"
                            >
                                <label>{{ attribute.name_fa }}:</label>

                                <Dropdown
                                    dir="rtl"
                                    :options="attribute.values"
                                    v-model="fields.attributes[attribute.id]"
                                    optionValue="id"
                                    optionLabel="value_fa"
                                    class="w-100 p-2"
                                    placeholder="ویژگی را انتخاب کنید..."
                                />
                            </div>
                        </div>
                    </div>
                </section>
                <section v-if="additives.length" class="collapse">
                    <div class="header">
                        <span class="title">افزودنی های محصول:</span>
                        <span
                            class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"
                        ></span>
                    </div>
                    <div
                        class="content collapse-content padding-x padding-bottom"
                    >
                        <div class="d-flex align-items-center gap-4">
                            <div v-for="additive in additives" :key="additive.id" class="d-flex align-items-center">
                                <Checkbox v-model="fields.additives[additive.id]"
                                          :inputId="additive.id" name="additive" :value="additive.id"/>
                                <label class="mx-2" :for="additive.id">{{ additive.name_fa }}</label>
                            </div>
                        </div>
                    </div>
                </section>
            </section>
        </div>

        <VariantModal
            ref="variantModalRef"
            @variantStored="handleVariantStored"
            @variantUpdate="handleVariantUpdate"
        />
    </div>
</template>

<style lang="scss">
[class^="p-"] {
    font-family: 'iransansxv', 'tahoma', sans-serif !important;
}

.p-autocomplete {
    width: 100%;
}

.input-group span.p-dropdown-label.p-inputtext {
    margin-top: -9px !important;
}

.vue-text-editor .ck-content {
    min-height: 150px;
}

.vue-full-editor .ck-content {
    min-height: 190px;
}

.p-dropdown-label {
    font-size: 16px;
    font-weight: 600;
    line-height: 30px;
}

.p-dropdown-item {
    padding: 5px 8px;
    font-size: 14px;
    font-weight: 500;
}

.variant-title {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.variant-disk {
    width: 20px;
    height: 20px;
    border-radius: 50%;
}

.seperator {
    width: 100%;
    height: 1px;
    background: var(--secondary);
    opacity: 0.5;
}

.p-dialog {
    .p-dialog-footer {
        display: flex;
        justify-content: space-between;
    }

    .p-dialog-content {
        display: flex;
        align-items: center;
        justify-content: center;
    }
}
</style>
