<script setup>
import {  onMounted, ref, watch } from 'vue';

const props = defineProps({
    proformaList: Array,
    expiresAt: String,
});

const list = ref([]);
const expiresDate=ref(null);
const determineTitle = (item) => {
    if (item.is_installment) {
        return `${item.items_count} محصول (اقساطی ${item.payments_count} مرحله)`;
    } else {
        return `${item.items_count} محصول (نقدی)`;
    }
};

const determineExpireDate = (item) => {
    const date = new Date(item.expires_at.main).getTime();
    const expiresAtDate = new Date(expiresDate.value);
    const isExpired = date > expiresAtDate.getTime();

    if (item.type.name === 'invoice') {
        return `<p><span class="text-success">پرداخت شده</span> تا ${item.expires_at.jalali.human}</p>`;
    }

    if (item.is_installment) {        
        return `<p>${isExpired===true ? '<span class="text-warning"> منقضی شده</span>' : '<span class="text-success">فعال</span>'} تا ${item.expires_at.jalali.human}</p>`;
    } else {        
        return `<p>${isExpired===true ? '<span class="text-danger"> تمام</span>' : '<span class="text-success">فعال</span>'} تا ${item.expires_at.jalali.human}</p>`;
    }
};

onMounted(() => {
    list.value = props.proformaList;
    expiresDate.value = props.expiresAt;
});
watch(() => props.proformaList, (newValue) => {
    list.value = newValue;
});
watch(() => props.expiresAt, (newValue) => {
    console.log(newValue);
    expiresDate.value = newValue;
});
</script>

<template>
    <div >
        <table v-if="list.length > 0" class="text-center bordered striped item-padding">
            <thead>
                <tr>
                    <th>پیش فاکتورهای قبلی</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(item, index) in list" :key="index">
                    <td> {{ determineTitle(item) }} </td>
                    <td v-html="determineExpireDate(item)"></td>
                    <td>{{ item.final_price.readable }} </td>
                </tr>
            </tbody>
        </table>
        <div v-else class="text-center">
            <p class="text-warning">هیچ پیش فاکتوری ایجاد نشده است</p>
        </div>
    </div>
</template>

