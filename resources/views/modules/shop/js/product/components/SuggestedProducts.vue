<script setup>
import AutoComplete from "primevue/autocomplete";

import { defineEmits, defineProps,ref } from "vue";
const props = defineProps({
    categoryId: Number,
    recProducts: Array,
});
const selectedRecommendProduct = ref(null);
const recommendProducts = ref([]);

const emit = defineEmits(["addRecommendProduct","deleteRecommendProduct"]);
const addRecommendProduct = () => {
    emit("addRecommendProduct", selectedRecommendProduct);
};
const deleteRecommendProduct = (index) => {
    emit("deleteRecommendProduct",index);
};
const searchRecommendProduct = (event) => {
    const nti = props.recProducts.map((item) => `nti[]=${item.id}`).join("&");
    // `/shop/product/list?s=${event.query}&category_id=${props.categoryId}&${nti}`,
    axios
        .get(route('shop.api.admin.v3.product.index', { s: event.query, category_id: props.categoryId, nti }))
        .then((res) => {
            recommendProducts.value = res.data.result;
        })
        .catch((error) => {
            console.error(error);
        });
};
</script>

<template>
    <div class="col-12 mt-5">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <div>
                <span><b>محصولات پیشنهادی</b></span>
            </div>

            <div>
                <AutoComplete
                    placeholder="جستجو در بین محصولات"
                    option-label="title_fa"
                    v-model="selectedRecommendProduct"
                    :suggestions="recommendProducts"
                    @complete="searchRecommendProduct"
                />
            </div>

                <button
                    @click="addRecommendProduct"
                    class="btn-outline-primary"
                >
                    <i class="si si-plus-r"></i>
                    افزودن
                </button>
        </div>
    </div>
    <div class="col-12">
        <div
            v-for="(product, index) in recProducts"
            class="list-row sm grid"
        >
            <div class="d-flex justify-content-between align-items-center px-2">
                <div>
                    <img width="50" :src="product.main_image?.attachment?.full_url" alt="" />
                </div>
                <div class="d-flex gap-2">
                    <span>{{ product?.title_fa }} </span>
                    |
                    <span>{{ product.category?.name_fa }}</span>
                </div>
                <div>
                    <span>{{product.variants[0]?.price_percent.human}}</span>
                </div>
                <div>
                    <button class="btn" @click="deleteRecommendProduct(index)">
                        <i class="si si-trash-r"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
