<script setup>
import { ref, watch, onMounted } from 'vue';
import { incrementMonths, convertPersianToEnglishNumbers } from './useInvoice';
import { toast } from '../../../../assets/js/app/toast';
import DatePicker from 'vue3-persian-datetime-picker';
import { DATE_FORMAT } from './constants';
const props = defineProps({
  finalPrice: { type: Number, required: true },
  expiresAt: { type: String, required: true },
});

const emit = defineEmits(['updateInstallment', 'updateInstallmentMode']);

const paymentMode = ref('0');
const installmentCount = ref(2);
const startDate = ref(new Date().toISOString().split('T')[0]);
const installments = ref([{ step: 1, date: '', amount: 0 }]);
const reservedInstallment = ref([]);
const totalAmount = ref(props.finalPrice);

const calculateInstallments = () => {
  // محاسبه دقیق مبلغ هر قسط بدون رند کردن اولیه
  const exactInstallmentAmount = Math.floor(
    totalAmount.value / installmentCount.value,
  );

  // رند کردن مبلغ هر قسط به هزار تومان پایین‌تر (برای همه اقساط به جز آخری)
  const roundedInstallmentAmount =
    Math.floor(exactInstallmentAmount / 1000) * 1000;

  // محاسبه مبلغ باقیمانده برای قسط آخر
  const totalRoundedAmount =
    roundedInstallmentAmount * (installmentCount.value - 1);
  const lastInstallmentAmount = totalAmount.value - totalRoundedAmount;

  installments.value = Array.from(
    { length: installmentCount.value },
    (_, i) => {
      return {
        step: i + 1,
        date: incrementMonths(startDate.value, i),
        amount:
          i === installmentCount.value - 1
            ? lastInstallmentAmount
            : roundedInstallmentAmount,
      };
    },
  );

  emit('updateInstallment', { installments: installments.value });
};

onMounted(async () => {
  startDate.value = props.expiresAt;
});

const handleChangeMode = () => {
  emit('updateInstallmentMode', paymentMode.value);
};
const handleAmountChange = (index) => {
  const amount = installments.value[index].amount
    ? installments.value[index].amount.toString()
    : '0';
  const input = convertPersianToEnglishNumbers(amount);

  installments.value[index].amount = parseInt(input, 10);
};
watch(installmentCount, calculateInstallments);

const adjustInstallments = (changedIndex) => {
  handleAmountChange(changedIndex);
  if (!reservedInstallment.value.includes(changedIndex)) {
    reservedInstallment.value = [...reservedInstallment.value, changedIndex];
  }

  if (installments.value.length === reservedInstallment.value.length) {
    toast('بقیه اقساط باید تغییر کنند.', 'warning');
    reservedInstallment.value = [];
    return;
  }

  const totalCurrent = installments.value.reduce(
    (sum, inst) => sum + inst.amount,
    0,
  );
  const difference = totalAmount.value - totalCurrent;
  const dividedDifference =
    difference / (installments.value.length - reservedInstallment.value.length);
  const adjustAmount = Math.floor(dividedDifference);
  const floorAmount = (dividedDifference - adjustAmount)*(installments.value.length - reservedInstallment.value.length);

  installments.value.forEach((inst, index) => {
    if (!reservedInstallment.value.includes(index)) {
      if (index === installments.value.length - 1) {
        inst.amount += (adjustAmount + Math.ceil(floorAmount));
      } else {
        inst.amount += adjustAmount;
      }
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

watch(
  () => props.finalPrice,
  (newValue) => {
    totalAmount.value = newValue;
    calculateInstallments();
    reservedInstallment.value = [];
  },
);
watch(
  () => props.expiresAt,
  (newValue) => {
    startDate.value = newValue;
    calculateInstallments();
  },
);
</script>
<template>
  <div>
    <div class="d-flex gap-2">
      <label>
        <input
          type="radio"
          @change="handleChangeMode"
          v-model="paymentMode"
          value="0"
        />
        نقدی
      </label>
      <label>
        <input
          type="radio"
          @change="handleChangeMode"
          v-model="paymentMode"
          value="1"
        />
        اقساطی
      </label>
    </div>

    <div v-if="paymentMode === '0'">
      <table class="text-center bordered striped item-padding">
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
            <td>1</td>
            <td>پرداخت نقدی</td>
            <td>
              <date-picker
                :format="DATE_FORMAT.VALUE_FORMAT"
                :display-format="DATE_FORMAT.DISPLAY_FORMAT"
                v-model="startDate"
                disabled
              ></date-picker>
            </td>
            <td>{{ totalAmount }} تومان</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-else>
      <div class="input-group mb-3">
        <label>تعداد اقساط:</label>
        <input
          type="number"
          v-model.number="installmentCount"
          min="1"
          max="60"
          @input="validateInstallmentCount"
        />
      </div>

      <table class="text-center bordered striped item-padding">
        <thead>
          <tr>
            <th>مرحله</th>
            <th>تاریخ</th>
            <th>مبلغ</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(installment, index) in installments" :key="index">
            <td>
              {{
                installment.step === 1
                  ? 'پیش پرداخت'
                  : `قسط ${installment.step}`
              }}
            </td>
            <td>
              <date-picker
                :display-format="DATE_FORMAT.DISPLAY_FORMAT"
                :format="DATE_FORMAT.VALUE_FORMAT"
                v-model="installment.date"
              ></date-picker>
            </td>
            <td>
              <input
                class="ltr"
                v-model.number="installment.amount"
                @input="adjustInstallments(index)"
              />
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
