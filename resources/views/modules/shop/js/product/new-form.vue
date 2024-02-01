<script setup>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import Dropdown from "primevue/dropdown";
import AutoComplete from "primevue/autocomplete";
import VariantModal from "./components/variant-modal.vue";
import ConfirmDialog from "primevue/confirmdialog";
import {
    editor,
    editorConfig,
    textEditorConfig,
} from "@/../assets/js/plugins/ckeditor/init-ckeditor";

import { ref, onMounted, defineComponent } from "vue";
import axios from "axios";

defineComponent({
    components: {
        Dropdown,
        Loading,
        AutoComplete,
        ConfirmDialog,
        VariantModal,
    },
});
const props = defineProps({
    actionForm: String,
    // statuses: Array,
    // storageApiKey: String,
    // productId: Number,
});

const authToken = ref("");
const statuses = ref([
    {
        value: "draft",
        label: "پیش نویس",
    },
    {
        value: "onsale",
        label: "در حال فروش",
    },
    {
        value: "hide",
        label: "مخفی",
    },
]);
const categoryId = ref(null);
const isLoading = ref(false);
const categories = ref([]);
const attributes = ref([
    {
        name_fa: "طعم",
        values: [
            { label_fa: "1تست لیبل", id: "21" },
            { label_fa: "2تست لیبل", id: "22" },
            { label_fa: "3تست لیبل", id: "23" },
        ],
    },
    {
        name_fa: "وزن محصول",
        values: [
            { label_fa: "1تست لیبل", id: "21" },
            { label_fa: "2تست لیبل", id: "22" },
            { label_fa: "3تست لیبل", id: "23" },
        ],
    },
    {
        name_fa: "تعداد شمع",
        values: [
            { label_fa: "1تست لیبل", id: "21" },
            { label_fa: "2تست لیبل", id: "22" },
            { label_fa: "3تست لیبل", id: "23" },
        ],
    },
]);
const effectiveAttribute = ref({});
const brands = ref([]);
const recommendProducts = ref([]);
const selectedRecommendProduct = ref(null);
const uploadPercent = ref(0);
const fields = ref({
    title_fa: "",
    title_en: "",
    brand: "",
    category: { name_fa: " دسته بندی تست" },
    slug: "",
    short_description: "",
    long_description: "",
    status: "default",
    attributes: [],
    gallery_images: [],
    recommended_products: [],
    variants: [],
});

const save = () => {
    isLoading.value = true;
    // updating...
    if (props.actionForm === "update") {
        fields.value.product_id = props.productId;
    }
    axios
        .post("/shop/product/save", { ...fields.value })
        .then((res) => {
            toast.success(res.data.message);
            isLoading.value = false;
            if (props.actionForm === "create") {
                window.location.href = "/shop/product/list";
            }
        })
        .catch((res) => {
            isLoading.value = false;
            if (res.response.status === 422) {
                toast.error(res.response.data.message);
            } else {
                toast.error("خطایی رخ داده است");
            }
        });
};
const searchCategory = async (event) => {
    try {
        const res = await axios.get(
            `/core/term/list?type=category&module=shop&s=${event.query}`,
            {
                headers: {
                    Authorization: `Bearer ${authToken.value}`,
                },
            }
        );
        categories.value = res.data.data.terms.data;
    } catch (error) {
        console.log(error);
    }
};
const selectCategory = async () => {
    try {
        isLoading.value = true;
        const res = await axios.get(
            `/core/attribute/list?entity=shop_product&category_id=${fields.value.category.id}`,
            {
                headers: { Authorization: `Bearer ${authToken.value}` },
            }
        );

        attributes.value = res.data.data.attributes.data;
    } catch (error) {
        console.error(error);
    } finally {
        isLoading.value = false;
    }
};

const searchBrand = (event) => {
    axios
        .get(`/core/brand/list?s=${event.query}`, {
            headers: { Authorization: `Bearer ${authToken.value}` },
        })
        .then((res) => {
            brands.value = res.data.data.brands.data;
        })
        .catch((error) => {
            console.error(error);
        });
};

const searchRecommendProduct = (event) => {
    const nti = fields.value.recommended_products
        .map((item) => `nti[]=${item.id}`)
        .join("&");
    axios
        .get(
            `/shop/product/list?s=${event.query}&category_id=${fields.value.category.id}&${nti}`,
            {
                headers: { Authorization: `Bearer ${authToken.value}` },
            }
        )
        .then((res) => {
            recommendProducts.value = res.data.data.products.data;
        })
        .catch((error) => {
            console.error(error);
        });
};

const addRecommendProduct = () => {
    if (selectedRecommendProduct) {
        fields.value.recommended_products.push(selectedRecommendProduct);
        selectedRecommendProduct = null;
    }
};

const deleteRecommendProduct = (index) => {
    fields.value.recommended_products.splice(index, 1);
};

const uploadImage = async () => {
    const onUploadProgress = (progressEvent) => {
        const { loaded, total } = progressEvent;
        let percent = Math.floor((loaded * 100) / total);
        if (percent <= 100) {
            uploadPercent.value = percent;
        }
    };

    const file = document.getElementById("file-input").files[0];
    const formData = new FormData();
    formData.append("file", file);
    formData.append("api_key", props.storageApiKey);

    try {
        const uploadUrl = storage_action_url() + "/process.php";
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

        const imageRes = await axios.post("/shop/product/images", {
            file: res.data.data.data,
        });
        uploadPercent.value = 0;
        fields.value.gallery_images.push(imageRes.data.data);
    } catch (error) {
        uploadPercent.value = 0;
        console.error(error);
    }
};

const selectPrimaryImage = (index) => {
    fields.value.gallery_images.forEach((image) => {
        image.is_main = false;
    });
    fields.value.gallery_images[index].is_main = true;
};

const deleteImage = (index) => {
    const confirmOptions = {
        message: "آیا از حذف این تصویر مطمئنید ؟",
        header: "تاییدیه حذف",
        acceptLabel: "بلی",
        rejectLabel: "نه",
        accept: () => {
            fields.value.gallery_images.splice(index, 1);
        },
    };

    $confirm.require(confirmOptions);
};

const deleteVariant = (index) => {
    const confirmOptions = {
        message: `آیا از حذف این قیمت بر اساس ${effectiveAttribute.value.name_fa} مطمئنید ؟`,
        header: "تاییدیه حذف",
        acceptLabel: "بلی",
        rejectLabel: "نه",
        accept: () => {
            fields.value.variants.splice(index, 1);
        },
    };

    $confirm.require(confirmOptions);
};

const createVariant = () => {
    const attribute = effectiveAttribute.value;
    $refs["variant-modal"].forceRender();
    $refs["variant-modal"].show(attribute);
};

const editVariant = (variant, index) => {
    const attribute = effectiveAttribute.value;
    $refs["variant-modal"].forceRender();
    $refs["variant-modal"].assignEditFields(variant, index, attribute);
};

const storage_action_url = () => $("link#storage_url").attr("href");

const number_format = (number, decimals, dec_point, thousands_sep) => {
    number = (number + "").replace(/[^0-9+\-Ee.]/g, "");
    const n = !isFinite(+number) ? 0 : +number;
    const prec = !isFinite(+decimals) ? 0 : Math.abs(decimals);
    const sep = typeof thousands_sep === "undefined" ? "," : thousands_sep;
    const dec = typeof dec_point === "undefined" ? "." : dec_point;

    const toFixedFix = (n, prec) => {
        const k = Math.pow(10, prec);
        return "" + Math.round(n * k) / k;
    };

    let s = (prec ? toFixedFix(n, prec) : "" + Math.round(n)).split(".");

    if (s[0].length > 3) {
        s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }

    if ((s[1] || "").length < prec) {
        s[1] = s[1] || "";
        s[1] += new Array(prec - s[1].length + 1).join("0");
    }

    return s.join(dec);
};

onMounted(() => {
    authToken.value = $cookies.get("token");
    console.log(props);
    if (props.actionForm === "update") {
        isLoading.value = true;

        axios
            .get(`/shop/product/${props.productId}/edit`)
            .then((res) => {
                isLoading.value = false;
                fields.value = res.data.data.product;
                // attributes.value = res.data.data.attributes;
                effectiveAttribute.value = res.data.data.effective_attribute;
                isLoading.value = false;
            })
            .catch((error) => {
                isLoading.value = false;
                console.log(error);
            });
    } else {
        isLoading.value = true;
        const searchParams = new URLSearchParams(window.location.search);
        categoryId.value = searchParams.get("category_id");

        axios
            .get(`/shop/product/add?category_id=${categoryId.value}`)
            .then((res) => {
                isLoading.value = false;

                //  fields.value.category = res.data.data.category;

                attributes.value = res.data.data.attributes;
                effectiveAttribute.value = res.data.data.effective_attribute;
                // fields.value.status = props.statuses;
            })
            .catch((error) => {
                isLoading.value = false;
                // Handle error
            });
    }
});
</script>

<template>
    <div class="dash-content">
        <ConfirmDialog />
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
                        <div class="col-lg-10 padding-y">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <div class="input-group">
                                        <label>عنوان فارسی</label>
                                        <input
                                            type="text"
                                            v-model="fields.title_fa"
                                        />
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group ltr">
                                        <label>English Title</label>
                                        <input
                                            type="text"
                                            v-model="fields.title_en"
                                            class="ltr"
                                        />
                                    </div>
                                </div>
                                <div class="col-6">
                                    <AutoComplete
                                        option-label="name_fa"
                                        v-model="fields.brand"
                                        :suggestions="brands"
                                        @complete="searchBrand"
                                        placeholder="جستجوی برند..."
                                    />
                                </div>
                                <div class="col-6">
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
                                    <ckeditor
                                        dir="rtl"
                                        :editor="editor"
                                        v-model="fields.short_description"
                                        :config="textEditorConfig"
                                        placeholder="توضیحات کوتاه قلاب را وارد کنید"
                                    ></ckeditor>
                                </div>
                                <div class="col-12 vue-full-editor">
                                    <label class="my-2 fw-700"
                                        >توضیحات کامل محصول</label
                                    >
                                    <ckeditor
                                        :editor="editor"
                                        :config="editorConfig"
                                        v-model="fields.long_description"
                                    ></ckeditor>
                                </div>

                                <div class="col-12 mt-5">
                                    <div
                                        class="d-flex align-items-center justify-content-between"
                                    >
                                        <div
                                            class="d-flex align-items-center gap-2"
                                        >
                                            <span><b>قیمت ها</b></span>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button
                                                @click="createVariant"
                                                v-if="
                                                    effectiveAttribute.values &&
                                                    effectiveAttribute.values
                                                        .length
                                                "
                                                class="w-100 btn-primary"
                                            >
                                                افزودن قیمت بر اساس
                                                {{
                                                    effectiveAttribute?.name_fa
                                                }}
                                            </button>
                                            <a
                                                class="w-100 btn-primary"
                                                v-else
                                                target="_blank"
                                                :href="`/core/attribute/list?entity=shop_product&category_id=' ${categoryId}
                                                    '&menu=shop`"
                                            >
                                                افزودن ویژگی
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <div
                                            v-for="(
                                                variant, index
                                            ) in fields.variants"
                                            class="list-row sm grid"
                                        >
                                            <div
                                                class="d-flex justify-content-between align-items-center px-2 py-1"
                                            >
                                                <div
                                                    class="d-flex align-items-center justify-items-center gap-2"
                                                >
                                                    <div
                                                        style="
                                                            width: 20px;
                                                            height: 20px;
                                                            border-radius: 50%;
                                                        "
                                                        :style="{
                                                            backgroundColor:
                                                                variant.value
                                                                    .color_code,
                                                        }"
                                                    ></div>
                                                    <span>{{
                                                        variant.value.value_fa
                                                    }}</span>
                                                </div>
                                                <div class="d-flex gap-2">
                                                    <span>
                                                        قیمت اصلی :
                                                        {{
                                                            number_format(
                                                                variant.price
                                                            )
                                                        }}
                                                        تومان</span
                                                    >
                                                    |
                                                    <span
                                                        >قیمت با تخفیف :
                                                        {{
                                                            number_format(
                                                                variant.price_percent
                                                            )
                                                        }}
                                                        تومان</span
                                                    >
                                                </div>
                                                <div
                                                    class="d-flex justify-items-center gap-2"
                                                >
                                                    <button
                                                        class="btn"
                                                        @click="
                                                            editVariant(
                                                                variant,
                                                                index
                                                            )
                                                        "
                                                    >
                                                        <i
                                                            class="si si-edit-r"
                                                        ></i>
                                                    </button>
                                                    <button
                                                        class="btn"
                                                        @click="
                                                            deleteVariant(index)
                                                        "
                                                    >
                                                        <i
                                                            class="si si-trash-r"
                                                        ></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 mt-5">
                                    <div
                                        class="d-flex align-items-center justify-content-between"
                                    >
                                        <div>
                                            <span
                                                ><b>گالری تصاویر محصول</b></span
                                            >
                                        </div>
                                        <div class="d-flex gap-2">
                                            <input
                                                type="file"
                                                accept="image/*"
                                                class="d-none"
                                                name="file"
                                                id="file-input"
                                            />
                                            <label
                                                class="btn-outline-primary w-100"
                                                for="file-input"
                                                id="file-label"
                                            >
                                                <i class="si-plus-r"></i> انتخاب
                                                فایل
                                            </label>
                                            <button
                                                @click="uploadImage()"
                                                class="btn-primary w-100"
                                            >
                                                آپلود تصویر جدید
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-12">
                                            <div class="progress">
                                                <div
                                                    class="progress-bar"
                                                    style="--bg: var(--primary)"
                                                    :style="{
                                                        width:
                                                            uploadPercent + '%',
                                                    }"
                                                    v-if="uploadPercent > 0"
                                                >
                                                    % {{ uploadPercent }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div
                                            v-for="(
                                                image, index
                                            ) in fields.gallery_images"
                                            class="col-lg-3"
                                        >
                                            <img
                                                :src="
                                                    storage_action_url() +
                                                    '/s/' +
                                                    image.attachment.url
                                                "
                                                alt=""
                                                class="w-100 h-100"
                                            />
                                            <div
                                                class="d-flex justify-content-center align-items-center gap-2 mt-2"
                                            >
                                                <button
                                                    @click="deleteImage(index)"
                                                    class="btn"
                                                >
                                                    <i class="si si-trash"></i>
                                                </button>
                                                <button
                                                    @click="
                                                        selectPrimaryImage(
                                                            index
                                                        )
                                                    "
                                                    class="btn"
                                                    :class="{
                                                        'btn-primary':
                                                            image.is_main,
                                                    }"
                                                >
                                                    <i class="si si-target"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 mt-5">
                                    <div
                                        class="d-flex align-items-center gap-3"
                                    >
                                        <div>
                                            <span><b>محصولات پیشنهادی</b></span>
                                        </div>
                                        <div>
                                            <AutoComplete
                                                placeholder="جستجو در بین محصولات"
                                                option-label="title_fa"
                                                v-model="
                                                    selectedRecommendProduct
                                                "
                                                :suggestions="recommendProducts"
                                                @complete="
                                                    searchRecommendProduct
                                                "
                                            />
                                        </div>
                                        <div>
                                            <button
                                                @click="addRecommendProduct"
                                                class="btn-outline-primary w-100"
                                            >
                                                <i class="si si-plus-r"></i>
                                                افزودن
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div
                                        v-for="(
                                            product, index
                                        ) in fields.recommended_products"
                                        class="list-row sm grid"
                                    >
                                        <div
                                            class="d-flex justify-content-between align-items-center px-2"
                                        >
                                            <div>
                                                <img
                                                    src="https://fakeimg.pl/50x50"
                                                    alt=""
                                                />
                                            </div>
                                            <div class="d-flex gap-2">
                                                <span
                                                    >{{ product.title_fa }}
                                                </span>
                                                |
                                                <span>{{
                                                    product.category?.name_fa
                                                }}</span>
                                            </div>
                                            <div>
                                                <span>2.500.000 تومان</span>
                                            </div>
                                            <div>
                                                <button
                                                    class="btn"
                                                    @click="
                                                        deleteRecommendProduct(
                                                            index
                                                        )
                                                    "
                                                >
                                                    <i
                                                        class="si si-trash-r"
                                                    ></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
                        <div class="row">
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
                                    optionLabel="label_fa"
                                    class="w-100 p-2"
                                    placeholder="ویژگی را انتخاب کنید..."
                                />
                            </div>
                        </div>
                    </div>
                </section>
            </section>
        </div>

        <VariantModal ref="variant-modal" />
    </div>
</template>

<style>
.p-autocomplete {
    width: 100%;
}
/* .p-autocomplete .p-button  {
    background: var(--input-group-label-bg);
}
.p-autocomplete .p-button  svg{
   color: var(--secondary);
  width: 24px;
} */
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
</style>
