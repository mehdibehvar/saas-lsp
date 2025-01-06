import { computed } from "vue";

export const formatNumberWithCommas = (number) => {
  return number ? number.toLocaleString('en-US') : 0;
};
export const useInvoice = (rows) => {
  const totalSum = computed(() =>
    rows.value.reduce((sum, row) => sum + row.product.price, 0)
  );
  const totalQuantities = computed(() =>
    rows.value.reduce((sum, row) => sum + row.quantity, 0)
  );
  return { totalSum, totalQuantities };
};

export const incrementDate = (date, incrementMonths = 0, incrementDays = 0) => {
  if (!date) {
    return '';
  }

  const newDate = new Date(date);
  newDate.setMonth(newDate.getMonth() + incrementMonths);
  newDate.setDate(newDate.getDate() + incrementDays);
  return newDate.toISOString().split('T')[0];
};