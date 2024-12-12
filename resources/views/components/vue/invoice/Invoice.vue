<script setup>
import { computed, onMounted, ref } from "vue";
import axios from "axios";
import AutoComplete from 'primevue/autocomplete';
import { salesflowApi } from "../../../../assets/js/app/utilities/apiPath";
import { get } from "../../../../assets/js/app/utilities/httpClient/httpClient";
import { formatNumberWithCommas } from "./useInvoice";
import Installment from "./Installment.vue";
import Proforma from "./Proforma.vue";
import Loading from 'vue-loading-overlay';

const props = defineProps({
  mobile: String,
});
const invoicesData = ref({ mobile: '', products: [], full_name: '' });
const rows = ref([]);
const discountPercent = ref(0);
const products = ref([]);
const filteredProducts = ref();
const proformaIndex = ref([]);
const loading = ref(false);
const installmentData = ref([]);
function addRow() {
  rows.value = [...rows.value, {
    product: { price: 0, title: "" },
    quantity: 1,
  }];
}

function removeRow(index) {
  rows.value.splice(index, 1);
}

function updateTotal(row) {
  // row.total = row.product ? (row.product.price + row.product.valueAdded) * row.quantity : 0;
}
const handleUpdateInstallment = (data) => {
  installmentData.value = data;
}
function updatePrice(row) {
  console.log(row);
}

const totalSum = computed(() =>
  rows.value.reduce((sum, row) => sum + row.product.price, 0)
);
const searchProducts = async (event) => {
  try {
    // `/lms/product/search?product_search_keyword=${event.query}&without_chapters=true&per_page=20`
    const response = await get("/lms/product/search?without_chapters=true&per_page=100");
    if (response.success) {
      products.value = response.data;
      filteredProducts.value = products.value;
      console.log(products.value);
    } else {
      toast('خطا', 'danger');
    }
  } catch (error) {
    console.error(error);
  }
};
onMounted(async () => {
  try {
    loading.value = true;
    const response = await axios.get(salesflowApi.GETPROFORMAFORMDATA(props.mobile));
    const data = response.data;
    if (data.status === true) {
      invoicesData.value = data.result;
      rows.value = invoicesData.value.products.map((product) => {
        return {
          product: { id: product.id, title: product.title, price: product.price.main },
          quantity: 1,
        };
      });
      loading.value = false;
    }
  } catch (error) {
    console.error("Error fetching invoicesData:", error);
    loading.value = false;
  }
});
onMounted(async () => {
  try {

    const res = await axios.get(salesflowApi.GETPROFORMAIndex(props.mobile));
    proformaIndex.value = res.data;
    console.log(proformaIndex.value);

  } catch (error) {
    console.error("Error fetching :", error);
  }
});

async function handleSubmit() {
  try {
    const dataToSend = rows.value.map((row) => ({
      productId: row.product?.id || null,
      quantity: row.quantity,
    }));

    const response = await axios.post("/lms/invoice/create", {
      rows: dataToSend,
      totalSum: totalSum.value,
      mobile: props.mobile,
      installmentData: installmentData.value
    });

    if (response.status === true) {
      toast("فرم با موفقیت ارسال شد!");
    }
  } catch (error) {
    console.error("Error submitting form:", error);
    toast("ارسال فرم با خطا مواجه شد!");
  }
}
</script>
<template>
  <div class="py-5 d-flex justify-content-center" v-if="loading">
    <Loading v-model:active="loading" :can-cancel="false" :is-full-page="true" :backgroundColor="'var(--primary)'"
      :color="'var(--primary)'" />
  </div>
  <form v-else @submit.prevent="handleSubmit" class="p-4">
    <div class="table-responsive pb-3">
      <table class="text-center bordered striped  item-padding">
        <thead>
          <tr>
            <th colspan="12">
              <div class="d-flex justify-content-between flex-shrink-0 border w-100 fw-500">
                <span>
                  <i class="si-checkbox-square-r fs-20 text-success font-weight-bold ms-2"></i>
                  {{ invoicesData.full_name }} ({{ invoicesData.mobile }})
                </span>
                <span> {{ invoicesData.enrollments_count }} دوره، {{ invoicesData.days_with_us }} روز با ما
                </span>
              </div>
            </th>
          </tr>

        </thead>
        <thead>
          <tr>
            <td>ردیف</td>
            <td>محصول</td>
            <td>تعداد</td>
            <td style="min-width:160px">قیمت واحد (تومان)</td>
            <td>ارزش افزوده</td>
            <td style="min-width:100px">مبلغ کل</td>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(row, index) in rows" :key="index">
            <td>{{ index + 1 }}</td>
            <td>
              <select v-model="row.product" @click="searchProducts" @change="updatePrice(row)" class="select w-100">
                <option selected :value="row.product">
                  {{ row.product.title }}
                </option>
                <option v-if="products" v-for="product in products" :key="product.id" :value="product">
                  {{ product.title }}
                </option>
              </select>
              <!-- <AutoComplete v-model="row.product" optionLabel="title" :suggestions="filteredProducts"
                @complete="searchProducts" placeholder="جستجوی محصول...">
                <template #option="slotProps">
                  <div class="d-flex align-items-center p-1">
                    <i class="icon si-hashtag-circle-r p-1"></i>
                    <div>{{ slotProps.option.title }}</div>
                  </div>
                </template>
<template #header>
                  <div class="font-medium px-3 py-2">Available products</div>
                </template>
</AutoComplete> -->
            </td>
            <td> <input disabled v-model.number="row.quantity" @input="updateTotal(row)"
                class="input text-center w-30 p-0" /></td>
            <td>
              <span class="text-primary">{{ formatNumberWithCommas(row.product.price) }}</span>
            </td>
            <td>
              <span>0</span>
            </td>
            <td>{{ formatNumberWithCommas(row.product.price * row.quantity) }}</td>
            <td>
              <button @click="removeRow(index)" type="button" class="btn btn-circle btn-outline-danger sm"> <i
                  class="si-minus-r"></i>
              </button>
            </td>
          </tr>
          <tr>
            <td class="flex justify-center">
              <button @click="addRow" type="button" class="btn btn-circle btn-success  sm"><i class="si-plus-r"></i>
              </button>
            </td>
            <td>مجموع</td>
            <td>{{ rows.length }}</td>
            <td></td>
            <td></td>
            <td> {{ formatNumberWithCommas(totalSum) }}</td>
            <td></td>
          </tr>
          <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>
              <input v-model.number="discountPercent" class="input" placeholder="تخفیف درصد" />
            </td>
            <td> {{ formatNumberWithCommas((discountPercent / 100) * totalSum) }}</td>
            <td></td>

          </tr>
          <tr>
            <td>
            </td>
            <td></td>
            <td></td>
            <td></td>
            <td>
              مبلغ نهایی
            </td>
            <td class="text-left">{{ formatNumberWithCommas(totalSum - ((discountPercent / 100) * totalSum)) }}</td>
            <td></td>

          </tr>
        </tbody>

      </table>
    </div>
    <div class="table-responsive pb-3 ">
      <Installment :totalPrice="totalSum - ((discountPercent / 100) * totalSum)"
        @updateInstallment="handleUpdateInstallment" />
    </div>
    <div class="footer d-flex justify-content-end">
      <button type="submit" class="btn btn-success">
        صدور پیش فاکتور
      </button>
    </div>
  </form>
  <div class="table-responsive pb-3 ">
    <div class="py-2 d-flex justify-content-center" v-if="loading">
      <Loading v-model:active="loading" :can-cancel="false" :is-full-page="true" :backgroundColor="'var(--primary)'"
        :color="'var(--primary)'" />
    </div>
    <Proforma v-else :proformaList="proformaIndex" />
  </div>
</template>
