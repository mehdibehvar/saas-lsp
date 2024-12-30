<script setup>
import { onMounted, ref } from 'vue';
import { salesflowApi } from '../../../../assets/js/app/utilities/apiPath';
import {
  get,
  post,
} from '../../../../assets/js/app/utilities/httpClient/httpClient';
import { formatNumberWithCommas, useInvoice } from './useInvoice';
import Installment from './Installment.vue';
import Proforma from './Proforma.vue';
import Loading from 'vue-loading-overlay';
import { toastErrorMessages } from '../../../../assets/js/app/utilities/v3-errorHandler';
import DatePicker from 'vue3-persian-datetime-picker';

const props = defineProps({
  mobile: String,
});
const invoicesData = ref({ mobile: '', products: [], full_name: '' });
const rows = ref([]);
const discountPercent = ref('');
const products = ref([]);
const filteredProducts = ref();
const proformaIndex = ref([]);
const loading = ref(false);
const proformaLoading = ref(false);
const isSure = ref('0');
const installmentData = ref([]);
const expiresAt = ref('');

const { totalSum, totalQuantities } = useInvoice(rows);
const isInstallment = ref('0');
const addRow = () => {
  rows.value = [
    ...rows.value,
    {
      product: { price: 0, title: '' },
      quantity: 1,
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
const handleSelectProduct = (event, rowIndex) => {
  const selectedProduct = JSON.parse(event.target.value);
  const isAlreadySelected = rows.value.some(
    (row, index) => row.product.id === selectedProduct.id && index !== rowIndex,
  );
  if (isAlreadySelected) {
    event.target.value = JSON.stringify({ id: null, price: 0, title: '' });
    toast('محصول قبلا انتخاب شده است', 'warning');
  } else {
    rows.value[rowIndex].product = selectedProduct;
  }
};
const searchProducts = async (event) => {
  try {
    // `/lms/product/search?product_search_keyword=${event.query}&without_chapters=true&per_page=20`
    const response = await get(
      '/lms/product/search?without_chapters=true&per_page=100',
    );
    if (response.success) {
      products.value = response.data;
      filteredProducts.value = products.value;
    } else {
      toast('خطا', 'danger');
    }
  } catch (error) {
    console.error(error);
  }
};
const validateDiscount = () => {
  if (discountPercent.value < 0) {
    toast('تخفیف نمی تواند کمتر از 0% باشد', 'warning');
    discountPercent.value = 0;
  } else if (discountPercent.value > 100) {
    toast('تخفیف نمی تواند  بیش از 100% باشد', 'warning');
    discountPercent.value = 100;
  }
};
onMounted(async () => {
  try {
    loading.value = true;
    searchProducts();
    const response = await get(salesflowApi.GETPROFORMAFORMDATA(props.mobile));
    if (response.status === true) {
      invoicesData.value = response.result;
      rows.value = invoicesData.value.products.map((product) => {
        return {
          product: {
            id: product.id,
            title: product.title,
            price: product.price.main,
          },
          quantity: 1,
        };
      });
      loading.value = false;
    } else {
      toastErrorMessages(response);
      loading.value = false;
    }
  } catch (error) {
    console.error('Error fetching invoicesData:', error);
  }
});
onMounted(async () => {
  try {
    proformaLoading.value = true;

    const url =
      salesflowApi.GETPROFORMAIndex +
      '?search=type:2,3;user.mobile:' +
      props.mobile +
      '&searchFields=type:in&searchJoin=and&withCount=payments&orderBy=created_at&sortedBy=desc';

    const response = await get(url);

    if (response.status === true) {
      proformaIndex.value = response.result;
      proformaLoading.value = false;
    } else {
      toastErrorMessages(response);
      proformaLoading.value = false;
    }
  } catch (error) {
    console.error('Error fetching :', error);
  }
});

async function handleSubmit() {
  try {
    const entitiesData = rows.value.map((row) => ({
      entity_id: row.product?.id || null,
      entity_type: 'lms_products',
      quantity: row.quantity,
    }));
    if (isSure.value === '0') {
      toast('پیش فاکتور را بررسی کرده و از ثبت آن مطمئن شوید', 'danger');
      return;
    }
    proformaLoading.value = true;
    const response = await post(salesflowApi.CREATEINVOICE, {
      type: 2,
      entities: entitiesData,
      mobile: props.mobile,
      installments: isInstallment.value === '1' ? installmentData.value : null,
      discount_percentage: discountPercent.value ? discountPercent.value : 0,
      total_price: totalSum.value,
      final_price:
        totalSum.value - (discountPercent.value / 100) * totalSum.value,
      expires_at: expiresAt.value,
      is_installment: isInstallment.value,
      is_sure: isSure.value,
    });
    if (response.status === true) {
      toast('فرم با موفقیت ارسال شد!');
      proformaIndex.value = [response.result, ...proformaIndex.value];
      proformaLoading.value = false;
    } else {
      toastErrorMessages(response);
      proformaLoading.value = false;
    }
  } catch (error) {
    console.log('Error submitting form:', error);
  }
}
</script>
<template>
  <div class="py-5 d-flex justify-content-center" v-if="loading">
    <Loading
      v-model:active="loading"
      :can-cancel="false"
      :is-full-page="true"
      :backgroundColor="'var(--primary)'"
      :color="'var(--primary)'"
    />
  </div>
  <form v-else @submit.prevent="handleSubmit" class="p-4">
    <div class="table-responsive pb-3">
      <table class="text-center bordered striped item-padding">
        <thead>
          <tr>
            <th colspan="12">
              <div
                class="d-flex justify-content-between flex-shrink-0 border w-100 fw-500"
              >
                <span>
                  <i
                    class="si-checkbox-square-r fs-20 text-success font-weight-bold ms-2"
                  ></i>
                  {{ invoicesData.full_name }} ({{ invoicesData.mobile }})
                </span>
                <span>
                  {{ invoicesData.enrollments_count }} دوره،
                  {{ invoicesData.days_with_us }} روز با ما
                </span>
              </div>
            </th>
          </tr>
        </thead>
        <thead>
          <tr>
            <td class="row-num">ردیف</td>
            <td>محصول</td>
            <td>تعداد</td>
            <td style="min-width: 160px">قیمت واحد (تومان)</td>
            <td style="min-width: 100px">ارزش افزوده</td>
            <td style="min-width: 100px">مبلغ کل</td>
            <td>حذف</td>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(row, index) in rows" :key="index">
            <td class="row-num">{{ index + 1 }}</td>
            <td class="product-td">
              <select
                class="select2 select2-standard"
                @change="handleSelectProduct($event, index)"
              >
                <option :value="JSON.stringify(row.product)" selected>
                  {{ row.product.title || 'انتخاب محصول' }}
                </option>
                <option
                  v-if="products"
                  v-for="product in products"
                  :key="product.id"
                  :value="JSON.stringify(product)"
                >
                  {{ product.title }}
                </option>
              </select>
            </td>
            <td>
              <input
                disabled
                v-model.number="row.quantity"
                @input="updateTotal(row)"
                class="input text-center p-0"
              />
            </td>
            <td>
              <span class="text-primary">{{
                formatNumberWithCommas(row.product.price)
              }}</span>
            </td>
            <td>
              <span>0</span>
            </td>
            <td>
              {{ formatNumberWithCommas(row.product.price * row.quantity) }}
            </td>
            <td>
              <button
                @click="removeRow(index)"
                type="button"
                class="btn btn-circle btn-outline-danger xs"
              >
                <i class="si-minus-r"></i>
              </button>
            </td>
          </tr>
          <tr>
            <td class="row-num">
              <button
                @click="addRow"
                type="button"
                class="btn btn-circle btn-success xs"
              >
                <i class="si-plus-r"></i>
              </button>
            </td>
            <td>مجموع</td>
            <td>{{ totalQuantities }}</td>
            <td></td>
            <td></td>
            <td>{{ formatNumberWithCommas(totalSum) }}</td>
            <td></td>
          </tr>
          <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td style="min-width: 170px">
              <input
                type="number"
                v-model.number="discountPercent"
                min="0"
                max="100"
                @input="validateDiscount"
                class="input"
                placeholder="تخفیف درصد"
              />
            </td>
            <td>
              {{ formatNumberWithCommas((discountPercent / 100) * totalSum) }}
            </td>
            <td></td>
          </tr>
          <tr>
            <td></td>
            <td style="min-width: 300px">
              <div>
                <date-picker
                  placeholder="مهلت پرداخت"
                  name="expires_at"
                  format="YYYY-MM-DD"
                  display-format="jYYYY/jMM/jDD"
                  v-model="expiresAt"
                >
                </date-picker>
              </div>
            </td>
            <td></td>
            <td></td>
            <td>مبلغ نهایی</td>
            <td class="text-left">
              {{
                formatNumberWithCommas(
                  totalSum - (discountPercent / 100) * totalSum,
                )
              }}
            </td>
            <td></td>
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
      />
    </div>
    <div class="footer d-flex justify-content-between mt-2">
      <div>
        <label class="bg-transparent flex-grow-1 min-w-fit cursor-pointer">
          <input v-model="isSure" type="checkbox" name="isSure" /> پیش فاکتور را
          بررسی کردم و از ثبت آن مطمئن هستم.
        </label>
      </div>
      <button type="submit" class="btn btn-success">صدور پیش فاکتور</button>
    </div>
  </form>
  <div class="table-responsive pb-3">
    <div class="py-2 d-flex justify-content-center" v-if="proformaLoading">
      <Loading
        v-model:active="proformaLoading"
        :can-cancel="false"
        :is-full-page="true"
        :backgroundColor="'var(--primary)'"
        :color="'var(--primary)'"
      />
    </div>
    <Proforma v-else :proformaList="proformaIndex" :expiresAt="expiresAt" />
  </div>
</template>
<style>
.row-num {
  padding-right: 5px !important;
  padding-left: 5px;
}
.product-td {
  width: 150px;
}
.vpd-year-label {
  height: 36px !important;
}
</style>
