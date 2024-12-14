<script setup>
import { onMounted, ref, watch } from 'vue';
import { formatNumberWithCommas } from "./useInvoice";
import { toast } from '../../../../assets/js/app/toast';
const props = defineProps({
    finalPrice: Number,
})
const paymentMode = ref('0');
const totalAmount = ref(0);
const installmentCount = ref(2);
const startDate = ref(new Date());
const installments = ref([]);
const reservedInstallment = ref([]);
const emit = defineEmits(['updateInstallment', 'updateInstallmentMode']);
// تابع محاسبه اقساط اولیه
const calculateInstallments = () => {
    const totalInThousands = Math.round(totalAmount.value / 1000);
    const baseAmount = Math.floor(totalInThousands / installmentCount.value);
    const remainder = totalInThousands % installmentCount.value;

    installments.value = Array.from({ length: installmentCount.value }, (_, i) => ({
        step: i + 1,
        date: new Date(new Date().setMonth(new Date().getMonth() + i)).toLocaleDateString('fa-IR'),
        amount: i === 0 ? (baseAmount + remainder) * 1000 : baseAmount * 1000,
    }));
    emit('updateInstallment', { installments: installments.value });
};
const handleChangeMode = () => {
    emit('updateInstallmentMode', paymentMode.value);
}
// مشاهده تغییر تعداد اقساط
watch(installmentCount, calculateInstallments);

// توزیع تغییر مبلغ بین اقساط دیگر
const adjustInstallments = (changedIndex) => {

    if (!reservedInstallment.value.includes(changedIndex)) {
        reservedInstallment.value = [...reservedInstallment.value, changedIndex];
    }

    if (installments.value.length === reservedInstallment.value.length) {
        toast('بقیه اقساط باید تغییر کنند.', 'warning');
        reservedInstallment.value = [];
        return;
    }

    const totalCurrent = installments.value.reduce((sum, inst) => sum + inst.amount , 0);
    const difference = totalAmount.value - totalCurrent;
    const adjustAmount = Math.floor(difference / (installments.value.length - reservedInstallment.value.length));

    installments.value.forEach((inst, index) => {
        if (!reservedInstallment.value.includes(index)) {
            inst.amount += adjustAmount;
        }
    });
};

// مقداردهی اولیه اقساط
onMounted(() => {
    totalAmount.value = props.finalPrice;
    calculateInstallments();
});

// مشاهده تغییر مقدار totalPrice و به‌روزرسانی totalAmount و اقساط
watch(() => props.finalPrice, (newValue) => {
    totalAmount.value = newValue; calculateInstallments();
    reservedInstallment.value = [];
});

</script>
<template>
    <div>
        <div class="d-flex gap-2">
            <label>
                <input type="radio" @change="handleChangeMode" v-model="paymentMode" value="0" /> نقدی
            </label>
            <label>
                <input type="radio" @change="handleChangeMode" v-model="paymentMode" value="1" /> اقساطی
            </label>
        </div>

        <div v-show="paymentMode === '0'">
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
                        <td>1</td>
                        <td>پرداخت نقدی</td>
                        <td>{{ startDate.toLocaleDateString('fa-IR') }}</td>
                        <td>{{ formatNumberWithCommas(totalAmount) }} تومان</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-show="paymentMode === '1'">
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
                        <td>{{ installment.step === 1 ? "پیش پرداخت" : `قسط ${installment.step}` }}</td>
                        <!-- <td> <input type="text" name="proforma" class="datepicker  datepicker-start sm"
                                placeholder="تاریخ شروع" @input="handleSetDate"></td> -->
                        <td>{{ installment.date }}</td>
                        <td>
                            <input class="ltr" v-model.number="installment.amount" @input="adjustInstallments(index)" />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
