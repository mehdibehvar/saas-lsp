<script setup>
import { ref, watch, onMounted } from 'vue';
import { formatNumberWithCommas } from './useInvoice';
import { incrementMonths, convertPersianToEnglishNumbers } from './useInvoice';
import { toast } from '../../../../assets/js/app/toast';
import DatePicker from 'vue3-persian-datetime-picker';
import { DATE_FORMAT } from './constants';

const props = defineProps({
  finalPrice: { type: Number, required: true },
  expiresAt: { type: String, required: false },
  dueDate: { type: String, required: true },
  proformaLoading: { type: Boolean, required: true },
});

const emit = defineEmits([
  'updateInstallment',
  'updateInstallmentMode',
  'updateIsSure',
  'updateExpiresAt',
  'updateDueDate',
]);

const paymentMode = ref('0');
const installmentCount = ref(2);
const startDate = ref(new Date().toISOString().split('T')[0]);
const installments = ref([{ step: 1, date: '', amount: 0 }]);
const reservedInstallment = ref([]);
const totalAmount = ref(props.finalPrice);
const isSure = ref(false);
const expiresAt = ref(null);
const dueDate = ref(null);
const handleDateChange = () => {
  emit('updateExpiresAt', expiresAt?.value);
};
const handleDueDateChange = () => {
  emit('updateDueDate', dueDate.value);
};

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

onMounted(() => {
  if (props.expiresAt) {
    startDate.value = props.expiresAt;
  } else {
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    startDate.value = tomorrow.toISOString().split('T')[0];
  }
  calculateInstallments();
});

onMounted(() => {
  const tomorrow = new Date();
  tomorrow.setDate(tomorrow.getDate() + 1);

  dueDate.value = tomorrow.toISOString().split('T')[0];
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

  const remainingInstallments =
    installments.value.length - reservedInstallment.value.length;

  const baseAmount =
    Math.floor(difference / remainingInstallments / 1000) * 1000;

  const remainingAmount = difference - baseAmount * remainingInstallments;

  const nonReservedIndices = installments.value
    .map((_, index) => index)
    .filter((index) => !reservedInstallment.value.includes(index));

  nonReservedIndices.forEach((index, i) => {
    if (i === nonReservedIndices.length - 1) {
      installments.value[index].amount += baseAmount + remainingAmount;
    } else {
      installments.value[index].amount += baseAmount;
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

const handleUpdateIsSure = () => {
  emit('updateIsSure', isSure.value);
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
watch(dueDate, (newValue) => {
  emit('updateDueDate', newValue);
});
</script>
<style>
.performa-date-picker-absolute {
  max-width: 220px;
}

@media (max-width: 575.98px) {
  .performa-date-picker-absolute {
    max-width: 130px;
  }
}
</style>
<template>
  <div class="tab-connected mt-4">
    <div class="header">
      <label class="item" :class="{ active: paymentMode === '0' }">
        <input
          class="d-none"
          type="radio"
          @change="handleChangeMode"
          v-model="paymentMode"
          value="0"
        />
        نقدی
      </label>
      <label class="item" :class="{ active: paymentMode !== '0' }">
        <input
          class="d-none"
          type="radio"
          @change="handleChangeMode"
          v-model="paymentMode"
          value="1"
        />
        اقساطی
      </label>
      <div class="start-0 position-absolute mb-2 performa-date-picker-absolute">
        <date-picker
          placeholder="تاریخ انقضای فاکتور"
          name="expires_at"
          :format="DATE_FORMAT.VALUE_FORMAT"
          :display-format="DATE_FORMAT.DISPLAY_FORMAT"
          v-model="expiresAt"
          @change="handleDateChange"
          class="sm"
        >
        </date-picker>
      </div>
    </div>
    <div class="content">
      <div v-if="paymentMode !== '0'" class="input-group sm w-fit">
        <label>تعداد اقساط:</label>
        <input
          type="number"
          v-model.number="installmentCount"
          min="1"
          max="60"
          @input="validateInstallmentCount"
        />
      </div>

      <div v-if="paymentMode === '0'">
        <div class="table-responsive">
          <table class="text-center bordered header-sm header-nowrap-fix">
            <thead>
              <tr>
                <th class="row-num">مرحله</th>
                <th style="min-width: 200px">نوع</th>
                <th style="width: 200px; min-width: 200px">تاریخ</th>
                <th style="width: 200px; min-width: 200px">مبلغ</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="px-1">۱</td>
                <td>پرداخت نقدی</td>
                <td class="px-1">
                  <date-picker
                    placeholder="تاریخ سررسید"
                    name="due_date"
                    :format="DATE_FORMAT.VALUE_FORMAT"
                    :display-format="DATE_FORMAT.DISPLAY_FORMAT"
                    v-model="dueDate"
                    @change="handleDueDateChange"
                    class="sm"
                  ></date-picker>
                </td>
                <td class="px-1">
                  {{ formatNumberWithCommas(totalAmount) }} تومان
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div
          class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mt-4"
        >
          <label class="t-subtitle cursor-pointer">
            <input
              @change="handleUpdateIsSure"
              v-model="isSure"
              type="checkbox"
              name="isSure"
            />
            پیش فاکتور را بررسی کردم و از ثبت آن مطمئن هستم.
          </label>
          <button
            type="submit"
            class="btn sm btn-success"
            :disabled="proformaLoading"
          >
            صدور پیش فاکتور
          </button>
        </div>
      </div>

      <div v-else>
        <div class="table-responsive">
          <table
            class="text-center bordered header-sm striped header-nowrap-fix"
          >
            <thead>
              <tr>
                <th style="min-width: 200px" class="text-end">مرحله</th>
                <th style="width: 200px; min-width: 200px">تاریخ</th>
                <th style="width: 200px; min-width: 200px">مبلغ</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(installment, index) in installments" :key="index">
                <td class="text-end">
                  {{
                    installment.step === 1
                      ? 'پیش پرداخت'
                      : `قسط ${installment.step}`
                  }}
                </td>
                <td class="px-1">
                  <date-picker
                    :display-format="DATE_FORMAT.DISPLAY_FORMAT"
                    :format="DATE_FORMAT.VALUE_FORMAT"
                    v-model="installment.date"
                    class="sm"
                  ></date-picker>
                </td>
                <td class="px-1">
                  <input
                    class="ltr sm"
                    v-model.number="installment.amount"
                    @input="adjustInstallments(index)"
                  />
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div
          class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mt-4"
        >
          <label class="t-subtitle cursor-pointer">
            <input
              type="checkbox"
              name="isSure"
              v-model="isSure"
              @change="handleUpdateIsSure"
            />
            پیش فاکتور را بررسی کردم و از ثبت آن مطمئن هستم.
          </label>
          <button
            type="submit"
            class="btn sm btn-success"
            :disabled="proformaLoading"
          >
            صدور پیش فاکتور
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
