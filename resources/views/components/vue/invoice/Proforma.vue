<script setup>
import { onMounted, ref, computed, watch } from 'vue';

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
    list.value.map(item =>
        item.is_installment
            ? `${item.items_count} محصول (اقساطی ${item.payments_count} مرحله)`
            : `${item.items_count} محصول (نقدی)`
    )
);

const expirationStatuses = computed(() =>
    list.value.map(item => {
      if (item.expires_at === null) {
        return '';
      }
      const date = new Date(item.expires_at.main).getTime();
      const today = new Date().setHours(0, 0, 0, 0);
      const isExpired = date < today;

      if (item.type.name === 'invoice') {
        return `<p><span class="text-success">پرداخت شده</span> تا ${item.expires_at.jalali.human}</p>`;
      }
      return `<p>${isExpired ? '<span class="text-danger"> منقضی شده</span>' : '<span class="text-success">فعال</span>'} تا <span>${item.expires_at.jalali.human}</span></p>`;
    })
);

onMounted(() => {
  list.value = props.proformaList;
});
watch(() => props.proformaList, (newValue) => {
  list.value = newValue;
});
</script>

<template>
  <div>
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
        <td>{{ titles[index] }}</td>
        <td v-html="expirationStatuses[index]"></td>
        <td>{{ item.final_price.readable }} تومان</td>
      </tr>
      </tbody>
    </table>
    <div v-else class="text-center">
      <p class="text-warning">هیچ پیش فاکتوری ایجاد نشده است</p>
    </div>
  </div>
</template>
