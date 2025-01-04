<script setup>
import { onMounted, ref, watch } from 'vue';
import { formatNumberWithCommas, incrementMonths } from "./useInvoice";
import { toast } from '../../../../assets/js/app/toast';
import DatePicker from 'vue3-persian-datetime-picker';
const props = defineProps({
    finalPrice: Number,
    expiresAt: String,
})
const paymentMode = ref('0');
const totalAmount = ref(0);
const installmentCount = ref(2);
const startDate = ref(new Date().toISOString().split('T')[0]);
const installments = ref([{ step: 1, date: '', amount: 0 }]);
const reservedInstallment = ref([]);
const emit = defineEmits(['updateInstallment', 'updateInstallmentMode']);

const calculateInstallments = () => {
    const totalInThousands = Math.round(totalAmount.value / 1000);
    const baseAmount = Math.floor(totalInThousands / installmentCount.value);
    const remainder = totalInThousands % installmentCount.value;

    installments.value = Array.from({ length: installmentCount.value }, (_, i) => {
        return {
            step: i + 1,
            date: incrementMonths(startDate.value, i),
            amount: i === 0 ? (baseAmount + remainder) * 1000 : baseAmount * 1000,
        };
    });
    emit('updateInstallment', { installments: installments.value });
};

const handleChangeMode = () => {
    emit('updateInstallmentMode', paymentMode.value);
}
watch(installmentCount, calculateInstallments);

const adjustInstallments = (changedIndex) => {

    if (!reservedInstallment.value.includes(changedIndex)) {
        reservedInstallment.value = [...reservedInstallment.value, changedIndex];
    }

    if (installments.value.length === reservedInstallment.value.length) {
        toast('بقیه اقساط باید تغییر کنند.', 'warning');
        reservedInstallment.value = [];
        return;
    }

    const totalCurrent = installments.value.reduce((sum, inst) => sum + inst.amount, 0);
    const difference = totalAmount.value - totalCurrent;
    const adjustAmount = Math.floor(difference / (installments.value.length - reservedInstallment.value.length));

    installments.value.forEach((inst, index) => {
        if (!reservedInstallment.value.includes(index)) {
            inst.amount += adjustAmount;
        }
    });
};
const validateInstallmentCount = () => {    
  if (installmentCount.value > 60) {
    toast('حداکثر تعداد اقساط 60 است.', 'warning');
    installmentCount.value = 60;
  } else if (installmentCount.value < 1) {
    toast('حداقل تعداد اقساط 1 است.', 'warning');
    installmentCount.value = 1;
  }
};
onMounted(() => {
    totalAmount.value = props.finalPrice;
    if (props.expiresAt) {
        startDate.value = props.expiresAt;
    }
    calculateInstallments();
});

watch(() => props.finalPrice, (newValue) => {
    totalAmount.value = newValue;
    calculateInstallments();
    reservedInstallment.value = [];
});
watch(() => props.expiresAt, (newValue) => {
    startDate.value = newValue;
    calculateInstallments();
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
                        <th></th>
                        <th>تاریخ</th>
                        <th>مبلغ</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="row-num">1</td>
                        <td>پرداخت نقدی</td>
                        <td>
                            <div>
                                <date-picker format="YYYY-MM-DD" display-format="jYYYY/jMM/jDD" v-model="startDate" disabled>
                                </date-picker>
                            </div>
                        </td>
                        <td>{{ formatNumberWithCommas(totalAmount) }} تومان</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-show="paymentMode === '1'">
            <div class="input-group mb-3">
                <label>تعداد اقساط:</label>
                <input type="number"  v-model.number="installmentCount" min="1" max="60" @input="validateInstallmentCount" />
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
                        <td>
                            <div>
                                <date-picker placeholder="تاریخ سر رسید قسط" name="inst_expires_at" 
                                    display-format="jYYYY/jMM/jDD" format="YYYY-MM-DD" v-model="installment.date">
                                </date-picker>
                            </div>
                        </td>
                        <td>
                            <input class="ltr" v-model.number="installment.amount" @input="adjustInstallments(index)" />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
