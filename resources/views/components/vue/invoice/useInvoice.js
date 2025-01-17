import { computed } from "vue";

export const formatNumberWithCommas = (number) => {
  return number ? number.toLocaleString('en-US') : 0;
};
export const useInvoice = (rows) => {
  const totalSum = computed(() =>
    rows.value.reduce((sum, row) => sum + row.product?.price.main, 0)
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

// API Config
export const API_CONFIG = {
  PER_PAGE: 500,
  ORDER_BY: 'created_at',
  SORT_DIRECTION: 'asc'
};

// Form Defaults
export const FORM_DEFAULTS = {
  INITIAL_QUANTITY: 1,
  MIN_DISCOUNT: 0,
  MAX_DISCOUNT: 100,
  DEFAULT_DISCOUNT: 0,
  EXPIRES_AT_DAYS: 2,
  IS_SURE_FALSE: '0',
  IS_INSTALLMENT_FALSE: '0',
  IS_INSTALLMENT_TRUE: '1'
};

// Table Config
export const TABLE_CONFIG = {
  COLUMNS: {
    ROW_NUMBER: 'ردیف',
    PRODUCT: 'محصول',
    QUANTITY: 'تعداد',
    UNIT_PRICE: 'قیمت واحد (تومان)',
    VAT: 'ارزش افزوده',
    TOTAL_PRICE: 'مبلغ کل',
    ACTIONS: 'حذف'
  },
  STYLES: {
    WIDTH: {
      UNIT_PRICE: '160px',
      VAT: '100px',
      TOTAL: '100px',
      PRODUCT: '150px',
      ACTION: '60px',
      QUANTITY: '60px',
    }
  }
};

// Loading Config
export const LOADING_CONFIG = {
  CAN_CANCEL: false,
  IS_FULL_PAGE: true,
  BACKGROUND_COLOR: 'var(--primary)',
  COLOR: 'var(--primary)'
};

// Date Format Config
export const DATE_FORMAT = {
  VALUE_FORMAT: 'YYYY-MM-DD',
  DISPLAY_FORMAT: 'jYYYY/jMM/jDD'
};

// Search Query Parameters
export const SEARCH_PARAMS = {
  PROFORMA_TYPES: 'type:2,3',
  SEARCH_FIELDS: 'type:in',
  SEARCH_JOIN: 'and',
  WITH_COUNT: 'payments',
  ORDER_BY: 'created_at',
  SORT_DIRECTION: 'asc'
};

// Initial States
export const INITIAL_STATES = {
  INVOICE_DATA: {
    mobile: '',
    products: [],
    full_name: ''
  },
  EMPTY_PRODUCT: {
    price: 0,
    title: '',
    id: null
  }
};