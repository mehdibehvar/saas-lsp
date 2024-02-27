<script setup>
import { defineEmits, defineProps } from "vue";
const props = defineProps({
    variants: Array,
    effectiveAttribute:Object,
    categoryId:String
});
const emit = defineEmits(["deleteVariant", "editVariant", "createVariant"]);


const deleteVariant=(index)=>{
    emit("deleteVariant",index);
}
const createVariant=()=>{
    emit("createVariant");
}
const editVariant=(variant,index)=>{
    emit("editVariant",variant,index);
}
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
</script>

<template>
    <div class="col-12 mt-5">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <span><b>قیمت ها</b></span>
            </div>
            <div class="d-flex gap-2">
                <button
                    @click="createVariant"
                    v-if="
                        effectiveAttribute.values &&
                        effectiveAttribute.values.length
                    "
                    class="w-100 btn-primary"
                >
                    افزودن قیمت بر اساس
                    {{ effectiveAttribute?.name_fa }}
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
                v-for="(variant, index) in variants.data"
                class="list-row sm grid"
            >
                <div
                    class="d-flex align-items-center justify-content-between px-2 py-1"
                >
                    <div class="variant-title">
                        <div
                            class="variant-disk"
                            :style="{
                                backgroundColor: variant.value?.color_code,
                            }"
                        ></div>
                        <span>{{ variant.value?.value_fa }}</span>
                    </div>
                    <div class="d-flex flex-column gap-1">
                        <span>
                            قیمت اصلی :
                            {{ number_format(variant.price) }}
                            تومان</span
                        >
                        <div class="seperator"></div>
                        <span
                            >قیمت با تخفیف :
                            {{ number_format(variant.price_percent) }}
                            تومان</span
                        >
                    </div>
                    <div class="d-flex flex-column justify-items-center gap-1">
                        <button
                            class="btn"
                            @click="editVariant(variant, index)"
                        >
                            <i class="si si-edit-r"></i>
                        </button>
                        <button class="btn" @click="deleteVariant(index)">
                            <i class="si si-trash-r"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
