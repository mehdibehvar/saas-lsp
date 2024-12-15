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

export const  incrementMonths=(date, incrementBy = 1)=>{
  if (!date) {
    return '';
  }
  const newDate = new Date(date);
  newDate.setMonth(newDate.getMonth() + incrementBy);  
  return newDate.toISOString().split('T')[0];
}