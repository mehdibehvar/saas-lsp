<script setup>
import { onMounted, ref, computed, watch } from 'vue';
import { createClientUrl } from '@assets/js/app/utilities/common';

const props = defineProps({
  proformaList: {
    type: Array,
    required: false,
  },
  expiresAt: {
    type: String,
    required: true,
  },
});
const list = ref([]);

const titles = computed(() =>
  list.value.map((item) =>
    item.is_installment
      ? `${item.items_count} محصول (اقساطی ${item.payments_count} مرحله)`
      : `${item.items_count} محصول (نقدی)`,
  ),
);

const expirationStatuses = computed(() =>
  list.value.map((item) => {
    const date = item.expires_at
      ? new Date(item.expires_at.main).getTime()
      : null;
    const today = new Date().setHours(0, 0, 0, 0);
    const isExpired = date && date < today;
    if (item.type.name === 'INVOICE') {
      if (item.payments) {
        let totalAmountPaid = 0;
        item.payments.forEach((payment) => {
          if (payment.status.name === 'PAID') {
            totalAmountPaid += payment.amount.main;
          }
        });
        if (totalAmountPaid === item.total_price.main) {
          return `<p><span class="text-primary fw-700">تکمیل شده</span></p>`;
        }
      }
      return `<p><span class="text-success">پرداخت شده</span></p>`;
    }
    if (item.status.value === 'canceled') {
      return `<p><span class="text-danger fw-700">لغو شده</span></p>`;
    }
    if (isExpired) {
      return `<p><span class="text-danger"> منقضی شده</span></p>`;
    }

    let desc = '';
    if (item.expires_at) {
      desc = ` تا <span>${item.expires_at.jalali.human}</span>`;
    }
    return `<p><span class="text-success">فعال</span>${desc}</p>`;
  }),
);

onMounted(() => {
  list.value = props.proformaList;
});
watch(
  () => props.proformaList,
  (newValue) => {
    list.value = newValue;
  },
);
</script>
<template>
  <div>
    <div v-if="list.length > 0" class="d-flex flex-column gap-3">
      <span class="t-text fw-700">پیش فاکتورهای قبلی</span>
      <div>
        <div class="list-row grid" v-for="(item, index) in list" :key="index">
          <div class="content">
            <div class="scrollable">
              <div class="list-col">
                <span class="title">
                  {{ titles[index] }}
                </span>
              </div>
              <div class="separator si-calendar-dates-r"></div>
              <div class="list-col lg">
                <span
                  class="subtitle"
                  v-html="expirationStatuses[index]"
                ></span>
              </div>
            </div>

            <span class="subtitle">{{ item.final_price.readable }} تومان</span>
            <a
              :href="createClientUrl('/inv/', item.hash_id)"
              class="icon si-external-link-r xs"
              target="_blank" data-tooltip="صفحه پرداخت فاکتور"
            ></a>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="text-center">
      <span class="t-text fw-700 text-warning"
        >هیچ پیش فاکتوری ایجاد نشده است</span
      >
    </div>
  </div>
</template>
