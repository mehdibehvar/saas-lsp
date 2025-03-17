import { lmsProductApi } from '@assets/js/app/utilities/apiPath';
import { filterBuilderService } from '../../../../assets/js/app/filterBuilderService';

// API Config
export const API_CONFIG = {
  PER_PAGE: 500,
  ORDER_BY: 'created_at',
  SORT_DIRECTION: 'asc',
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
  IS_INSTALLMENT_TRUE: '1',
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
    ACTIONS: 'حذف',
  },
  STYLES: {
    WIDTH: {
      PRODUCT: '200px',
      UNIT_PRICE: '160px',
      VAT: '160px',
      TOTAL: '160px',
      ACTION: '60px',
      QUANTITY: '60px',
    },
  },
};

// Loading Config
export const LOADING_CONFIG = {
  CAN_CANCEL: false,
  IS_FULL_PAGE: true,
  BACKGROUND_COLOR: 'var(--primary)',
  COLOR: 'var(--primary)',
};

// Date Format Config
export const DATE_FORMAT = {
  VALUE_FORMAT: 'YYYY-MM-DD',
  DISPLAY_FORMAT: 'jYYYY/jMM/jDD',
};

// Initial States
export const INITIAL_STATES = {
  INVOICE_DATA: {
    mobile: '',
    products: [],
    full_name: '',
  },
  EMPTY_PRODUCT: {
    price: 0,
    title: '',
    id: null,
  },
};

export const getProductsApiUrl = new filterBuilderService(
  lmsProductApi.PRODUCT_INDEX,
)
  .addSort(API_CONFIG.ORDER_BY, API_CONFIG.SORT_DIRECTION)
  .setPerPage(API_CONFIG.PER_PAGE)
  .buildURL();
