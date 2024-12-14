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

function splitInstallments(totalAmount, installmentCount) {
    const totalInThousands = Math.round(totalAmount / 1000);
    const baseInstallment = Math.floor(totalInThousands / installmentCount);
    let remainder = totalInThousands % installmentCount;
    const installments = Array(installmentCount).fill(baseInstallment);
    for (let i = 0; i < remainder; i++) {
        installments[i] += 1;
    }
    return installments.map(amount => amount * 1000);
}

const totalAmount = 1105000;
const installmentCount = 6;
const result = splitInstallments(totalAmount, installmentCount);
console.log(result);
