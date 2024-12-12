<script setup>
import { onMounted, ref, watch } from 'vue';
import {formatNumberWithCommas} from "./useInvoice";
const props = defineProps({
    totalPrice: Number,
})
const paymentMode = ref('cash');
const totalAmount = ref(0);
const installmentCount = ref(2);

const currentDate = new Date().toLocaleDateString('fa-IR');
const installments = ref([]);
const emit = defineEmits(['updateInstallment']);
// تابع محاسبه اقساط اولیه
const calculateInstallments = () => {
    const baseAmount = Math.floor(totalAmount.value / installmentCount.value);
    const remainder = totalAmount.value % installmentCount.value;

    installments.value = Array.from({ length: installmentCount.value }, (_, i) => ({
        step: i + 1,
        date: new Date(new Date().setMonth(new Date().getMonth() + i)).toLocaleDateString('fa-IR'),
        amount: i === 0 ? baseAmount + remainder : baseAmount,
    }));
    emit('updateInstallment', { installments });
};

// مشاهده تغییر تعداد اقساط
watch(installmentCount, calculateInstallments);

// توزیع تغییر مبلغ بین اقساط دیگر
const adjustInstallments = (changedIndex) => {
    const totalCurrent = installments.value.reduce((sum, inst) => sum + inst.amount, 0);
    const difference = totalAmount.value - totalCurrent;
    const adjustAmount = Math.floor(difference / (installments.value.length - 1));

    installments.value.forEach((inst, index) => {
        if (index !== changedIndex) {
            inst.amount += adjustAmount;
        }
    });
};

// مقداردهی اولیه اقساط
onMounted(() => {
    totalAmount.value = props.totalPrice;
    calculateInstallments();

});

// مشاهده تغییر مقدار totalPrice و به‌روزرسانی totalAmount و اقساط
watch(() => props.totalPrice, (newValue) => { totalAmount.value = newValue; calculateInstallments(); });
</script>
<template>
    <div>
        <div class="d-flex gap-2">
            <label>
                <input type="radio" v-model="paymentMode" value="cash" /> نقدی
            </label>
            <label>
                <input type="radio" v-model="paymentMode" value="installment" /> اقساطی
            </label>
        </div>

        <div v-if="paymentMode === 'cash'">
            <table class="text-center bordered striped  item-padding">
                <thead>
                    <tr>
                        <th>مرحله</th>
                        <th>تاریخ</th>
                        <th>مبلغ</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>پرداخت نقدی</td>
                        <td>{{ currentDate }}</td>
                        <td>{{ formatNumberWithCommas(totalAmount) }} تومان</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="paymentMode === 'installment'">
            <div class="input-group mb-3">
                <label>تعداد اقساط:</label>
                <input type="number" v-model.number="installmentCount" min="1" />
            </div>

            <table class="text-center bordered striped  item-padding">
                <thead>
                    <tr>
                        <th>مرحله</th>
                        <th>تاریخ</th>
                        <th>مبلغ</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(installment, index) in installments" :key="index">
                        <td>{{ installment.step }}</td>
                        <td>{{ installment.date }}</td>
                        <td>
                            <input style="max-with: 200px" class="ltr"
                                type="number" v-model.number="installment.amount"
                                @input="adjustInstallments(index)" />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
<style>
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
}

th,
td {
    border: 1px solid #ddd;
    padding: 0.5rem;
    text-align: center;
}

input[type="number"] {
    width: 100%;
}
</style>
