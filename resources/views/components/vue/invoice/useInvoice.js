import { computed, ref } from 'vue';
import { get } from '../../../../assets/js/app/utilities/httpClient/httpClient';
import { getProductsApiUrl } from './constants';
import { unmountApp } from '../../../../assets/js/app/vuejs/themes/second-vue-app';
import { toastErrorMessages } from '@assets/js/app/utilities/v3-errorHandler';
export const useInvoice = (rows) => {
  const products = ref([]);
  const error = ref(false);

  const loadProducts = async () => {
    try {
      const response = await get(getProductsApiUrl);
      if (response.status === true) {
        products.value = response.result;
      } else {
        toastErrorMessages(response);
        error.value = true;
      }
    } catch (error) {
      console.error(error);
    }
  };
  const totalSum = computed(() =>
    rows.value.reduce((sum, row) => sum + row.product?.price.main, 0),
  );
  const totalQuantities = computed(() =>
    rows.value.reduce((sum, row) => sum + row.quantity, 0),
  );
  return {
    totalSum,
    totalQuantities,
    products,
    loadProducts,
    error,
  };
};
export const incrementMonths = (date, incrementBy = 1) => {
  if (!date) {
    return '';
  }
  const newDate = new Date(date);
  newDate.setMonth(newDate.getMonth() + incrementBy);
  return newDate.toISOString().split('T')[0];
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
///unmount app with 500 ms delay(this delay is for closing select2 dropdown) by closing the task-details modal
export const unmountAppByClosingTaskDetailsModal = () => {
  $('#task-details').on('mousedown', function (e) {
    if (e.target.id === 'task-details') {
      setTimeout(() => {
        unmountApp();
      }, 500);
    }
  });
};

export const formatNumberWithCommas = (number) => {
  return number ? number.toLocaleString('en-US') : 0;
};

export const convertPersianToEnglishNumbers = (str) => {
  const persianNumbers = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
  const englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

  return str
    .split('')
    .map((char) => {
      const index = persianNumbers.indexOf(char);
      return index !== -1 ? englishNumbers[index] : char;
    })
    .join('');
};
