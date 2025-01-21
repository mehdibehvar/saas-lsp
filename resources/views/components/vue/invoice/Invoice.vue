<script setup>
import { onMounted, ref } from 'vue';
import { salesflowApi } from '../../../../assets/js/app/utilities/apiPath';
import {
  get,
  post,
} from '../../../../assets/js/app/utilities/httpClient/httpClient';
import {
  formatNumberWithCommas,
  incrementDate,
  useInvoice,
} from './useInvoice';
import Installment from './Installment.vue';
import ErrorMsg from '@assets/js/app/vuejs/components/auth/common/ErrorMsg.vue';
import Proforma from './Proforma.vue';
import Loading from 'vue-loading-overlay';
import { toastErrorMessages } from '../../../../assets/js/app/utilities/v3-errorHandler';
import DatePicker from 'vue3-persian-datetime-picker';
import { invoiceMessages } from '../../../../assets/js/app/utilities/static-messages';
import Vselect2 from '../common/vue-select2/Vselect2.vue';
import {
  FORM_DEFAULTS,
  TABLE_CONFIG,
  LOADING_CONFIG,
  DATE_FORMAT,
  SEARCH_PARAMS,
  INITIAL_STATES,
  getProductsApiUrl,
} from './constants';
const props = defineProps({
  mobile: {
    type: String,
    required: true,
  },
});
const invoicesData = ref(INITIAL_STATES.INVOICE_DATA);
const rows = ref([]);
const discountPercent = ref('');
const proformaIndex = ref([]);
const loading = ref(false);
const proformaLoading = ref(false);
const isSure = ref(FORM_DEFAULTS.IS_SURE_FALSE);
const installmentData = ref([]);
const expiresAt = ref('');
const { totalSum, totalQuantities, products, loadProducts, error } =
  useInvoice(rows);
const isInstallment = ref(FORM_DEFAULTS.IS_INSTALLMENT_FALSE);
const addRow = () => {
  rows.value = [
    ...rows.value,
    {
      product: { price: { main: 0 }, title: '', id: null },
      quantity: FORM_DEFAULTS.INITIAL_QUANTITY,
    },
  ];
};

const removeRow = (index) => {
  rows.value.splice(index, 1);
};
const handleUpdateInstallmentMode = (data) => {
  isInstallment.value = data;
};

const handleUpdateInstallment = (data) => {
  installmentData.value = data.installments;
};
const handleSelectProduct = (selectedOption, rowIndex) => {
  const isAlreadySelected = rows.value.some(
    (row, index) => index !== rowIndex && row.product?.id == selectedOption,
  );
  if (isAlreadySelected) {
    rows.value[rowIndex].product = {
      price: { main: 0 },
      title: '',
      id: null,
    };
    toast(invoiceMessages.PRODUCT_DUPLICATE, 'warning');
  } else {
    rows.value[rowIndex].product = products.value.find(
      (product) => product.id == selectedOption,
    );
  }
};

const loadProforma = async () => {
  proformaLoading.value = true;
  try {
    const url =
      salesflowApi.GET_PROFORMA_INDEX +
      `?search=${SEARCH_PARAMS.PROFORMA_TYPES};user.mobile:${props.mobile}&searchFields=${SEARCH_PARAMS.SEARCH_FIELDS}
      &searchJoin=${SEARCH_PARAMS.SEARCH_JOIN}&withCount=${SEARCH_PARAMS.WITH_COUNT}&orderBy=${SEARCH_PARAMS.ORDER_BY}
      &sortedBy=${SEARCH_PARAMS.SORT_DIRECTION}`;

    const response = await get(url);

    if (response.status === true) {
      proformaIndex.value = response.result;
    } else {
      toastErrorMessages(response);
    }
  } catch (error) {
    console.error(error);
  } finally {
    proformaLoading.value = false;
  }
};

const validateDiscount = () => {
  if (discountPercent.value < 0) {
    toast(invoiceMessages.DISCOUNT_MIN, 'warning');
    discountPercent.value = 0;
  } else if (discountPercent.value > 100) {
    toast(invoiceMessages.DISCOUNT_MAX, 'warning');
    discountPercent.value = 100;
  }
};
onMounted(async () => {
  expiresAt.value = incrementDate(new Date(), 0, 2);
  loading.value = true;

  loadProducts();
  loadProforma();

  const response = await get(
    salesflowApi.GET_PROFORMA_SUGGESTED_ITEMS(props.mobile),
  );
  if (response.status === true) {
    invoicesData.value = response.result;
    rows.value = invoicesData.value.products.map((product) => {
      return {
        product: product,
        quantity: FORM_DEFAULTS.INITIAL_QUANTITY,
      };
    });
  } else {
    toastErrorMessages(response);
  }

  loading.value = false;
});

const handleUpdateIsSure = (value) => {
  console.log('value: ',value);
  isSure.value = value === '0' ? '1':'0';
};

const validateEntities = (rows) => {
  for (let row of rows) {
    if (!row.product || !row.product.id) {
      toast(invoiceMessages.PRODUCT_ID_MISSING, 'warning');
      return false;
    }
  }
  return true;
};

async function handleSubmit() {
  if (isSure.value === FORM_DEFAULTS.IS_SURE_FALSE) {
    toast(invoiceMessages.CONFIRM_REQUIRED, 'danger');
    return;
  }
  const isValid = validateEntities(rows.value);
  if (!isValid) return;

  const entitiesData = rows.value.map((row) => ({
    entity_id: row.product.id,
    entity_type: 'lms_products',
    quantity: row.quantity,
  }));

  proformaLoading.value = true;
  const response = await post(salesflowApi.CREATE_INVOICE, {
    type: 2,
    entities: entitiesData,
    mobile: props.mobile,
    installments:
      isInstallment.value === FORM_DEFAULTS.IS_INSTALLMENT_TRUE
        ? installmentData.value
        : null,
    discount_percentage: discountPercent.value
      ? discountPercent.value
      : FORM_DEFAULTS.DEFAULT_DISCOUNT,
    total_price: totalSum.value,
    final_price:
      totalSum.value - (discountPercent.value / 100) * totalSum.value,
    expires_at: expiresAt.value,
    is_installment: isInstallment.value,
    is_sure: isSure.value,
  });
  if (response.status === true) {
    toast(invoiceMessages.SUBMIT_SUCCESS);
    proformaIndex.value = [...proformaIndex.value, response.result];
  } else {
    toastErrorMessages(response);
  }

  proformaLoading.value = false;
}
</script>
<template>
  <div
    v-if="error"
    class="d-flex justify-content-center align-items-center p-4"
  >
    <ErrorMsg />
  </div>
  <div v-else>
    <div class="py-5 d-flex justify-content-center" v-if="loading">
      <Loading
        v-model:active="loading"
        :can-cancel="LOADING_CONFIG.CAN_CANCEL"
        :is-full-page="LOADING_CONFIG.IS_FULL_PAGE"
        :backgroundColor="LOADING_CONFIG.BACKGROUND_COLOR"
        :color="LOADING_CONFIG.COLOR"
      />
    </div>
    <form v-else @submit.prevent="handleSubmit" class="py-4">
      <div class="table-responsive pb-3 invoice-table-parent">
        <table class="invoice-table text-center bordered header-sm">
          <thead>
            <tr>
              <th colspan="6" class="text-secondary pe-3 ps-2">
                <div class="d-flex justify-content-between align-items-center">
                  <span class="fw-700">
                    {{ invoicesData.full_name }} ({{ invoicesData.mobile }})
                  </span>
                  <span class="d-flex align-items-center gap-2">
                    <span class="badge-primary-light sm">
                      <i class="si-video-queue"></i>
                      {{ invoicesData.enrollments_count }} دوره</span
                    >
                    <span class="badge-danger-light sm">
                      <i class="si-heart"></i>
                      {{ invoicesData.days_with_us }} روز با ما</span
                    >
                  </span>
                </div>
              </th>
            </tr>
          </thead>
          <thead class="bg-secondary-3">
            <tr>
              <td class="row-num text-secondary">
                {{ TABLE_CONFIG.COLUMNS.ROW_NUMBER }}
              </td>
              <td class="text-secondary">
                {{ TABLE_CONFIG.COLUMNS.PRODUCT }}
              </td>
              <td
                class="text-secondary"
                :style="{ width: TABLE_CONFIG.STYLES.WIDTH.QUANTITY }"
              >
                {{ TABLE_CONFIG.COLUMNS.QUANTITY }}
              </td>
              <td
                class="text-secondary"
                :style="{ width: TABLE_CONFIG.STYLES.WIDTH.UNIT_PRICE }"
              >
                {{ TABLE_CONFIG.COLUMNS.UNIT_PRICE }}
              </td>
              <td
                class="text-secondary"
                :style="{ width: TABLE_CONFIG.STYLES.WIDTH.VAT }"
              >
                {{ TABLE_CONFIG.COLUMNS.VAT }}
              </td>
              <td
                class="text-secondary"
                :style="{ width: TABLE_CONFIG.STYLES.WIDTH.TOTAL }"
              >
                {{ TABLE_CONFIG.COLUMNS.TOTAL_PRICE }}
              </td>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(row, index) in rows" :key="index">
              <td class="row-num position-relative">
                {{ index + 1 }}
                <div
                  class="position-absolute inset-0 w-100 h-100 d-flex align-items-center justify-content-center"
                >
                  <button
                    @click="removeRow(index)"
                    type="button"
                    class="btn btn-circle btn-light-secondary xs border-radius-base position-absolute"
                  >
                    <i class="si-trash-r"></i>
                  </button>
                </div>
              </td>
              <td class="product-td px-1">
                <Vselect2
                  placeholder="انتخاب محصول"
                  :selectedValue="row.product"
                  :ajaxUrl="getProductsApiUrl"
                  selectionCssClass="sm w-not-important"
                  searchableFields="id,title,slug,price"
                  @update:value="
                    (selectedOption) =>
                      handleSelectProduct(selectedOption, index)
                  "
                ></Vselect2>
              </td>
              <td class="px-1">
                <input
                  disabled
                  v-model.number="row.quantity"
                  @input="updateTotal(row)"
                  class="convert-to-text text-center"
                />
              </td>
              <td>
                <span>{{
                  formatNumberWithCommas(row.product?.price.main)
                }}</span>
              </td>
              <td>
                <span>0</span>
              </td>
              <td class="fw-700">
                {{
                  formatNumberWithCommas(row.product?.price.main * row.quantity)
                }}
              </td>
            </tr>
            <tr>
              <td class="row-num p-1 position-relative">
                <button
                  @click="addRow"
                  type="button"
                  class="btn btn-success sm btn-circle border-radius-base"
                >
                  <i class="si-plus-r"></i>
                </button>
              </td>
              <td class="fw-700">مجموع</td>
              <td class="fw-700">{{ totalQuantities }}</td>
              <td></td>
              <td></td>
              <td class="fw-700">{{ formatNumberWithCommas(totalSum) }}</td>
            </tr>
            <tr>
              <td colspan="4"></td>
              <td class="px-1" style="min-width: 170px">
                <input
                  type="number"
                  v-model.number="discountPercent"
                  :min="FORM_DEFAULTS.MIN_DISCOUNT"
                  :max="FORM_DEFAULTS.MAX_DISCOUNT"
                  @input="validateDiscount"
                  class="input sm"
                  placeholder="درصد تخفیف"
                />
              </td>
              <td class="fw-700">
                {{ formatNumberWithCommas((discountPercent / 100) * totalSum) }}
              </td>
            </tr>
            <tr class="bg-secondary-3">
              <td colspan="4">
                <div>
                  <date-picker
                    placeholder="مهلت پرداخت"
                    name="expires_at"
                    :format="DATE_FORMAT.VALUE_FORMAT"
                    :display-format="DATE_FORMAT.DISPLAY_FORMAT"
                    v-model="expiresAt"
                  >
                  </date-picker>
                </div>
              </td>
              <td class="fw-700">مبلغ نهایی</td>
              <td class="fw-700">
                {{
                  formatNumberWithCommas(
                    totalSum - (discountPercent / 100) * totalSum,
                  )
                }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="table-responsive pb-3">
        <Installment
          :finalPrice="totalSum - (discountPercent / 100) * totalSum"
          :expiresAt="expiresAt"
          @updateInstallment="handleUpdateInstallment"
          @updateInstallmentMode="handleUpdateInstallmentMode"
          @updateIsSure="handleUpdateIsSure"
        />
      </div>
    </form>
    <div class="table-responsive pb-3">
      <div class="py-2 d-flex justify-content-center" v-if="proformaLoading">
        <Loading
          v-model:active="proformaLoading"
          :can-cancel="LOADING_CONFIG.CAN_CANCEL"
          :is-full-page="LOADING_CONFIG.IS_FULL_PAGE"
          :backgroundColor="LOADING_CONFIG.BACKGROUND_COLOR"
          :color="LOADING_CONFIG.COLOR"
        />
      </div>
      <Proforma v-else :proformaList="proformaIndex" :expiresAt="expiresAt" />
    </div>
  </div>
</template>
<style>
.row-num {
  padding-right: 5px !important;
  padding-left: 5px;
  width: 50px;
}
.vpd-year-label {
  height: 36px !important;
}
</style>
