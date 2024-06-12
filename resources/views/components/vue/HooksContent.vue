<script setup>
import { ref, onMounted, defineComponent, watch } from "vue";
import { get } from "../../../assets/js/app/utilities/httpClient/httpClient";
import hookCopyBtns from "./hook-copy-btns.vue";
import { useToast } from "vue-toastification";
import Loading from "vue-loading-overlay";
import Paginator from 'primevue/paginator';

defineComponent({
    components: {
        hookCopyBtns,
        Loading
    }
})
const pageNum=ref(0);
const vtoast = useToast();
const isLoading = ref(false);
const hooksList = ref([{ title_fa: 'هوک دو', status: "pishnevis", status_fa: 'پیشنویس' },
{ title_fa: 'هوک یک', status: "published", status_fa: 'منتشرشده' }]);
const fetchHooksData = async () => {
    try {
      isLoading.value = true;
      const response = await get('http://lsp.test/cms/hook/list');
      if (response.status) {
        hooksList.value = response;
      } else {
        vtoast.error(response.message.text || "خطایی رخ داده است");
      }
    } catch (error) {
      vtoast.error("خطایی رخ داده است");
    } finally {
      isLoading.value = false;
    }
}
onMounted(() => {
    fetchHooksData()
})
watch(pageNum,(next,prev) => {
    console.log(prev);
    console.log(pageNum.value);
    console.log(rowsPerPageOptions);
})

</script>
<template>
        <div v-if="isLoading" class="text-center p-4">
        <Loading v-model:active="isLoading" :can-cancel="false" :is-full-page="false" :backgroundColor="'primary-50'"
            :color="'#1a77f3'" />
    </div>
    <div  v-else class="list lg inline b-0 hoverable-list padding-top">
        <div v-if="hooksList" v-for="(hook, index) in hooksList" class="justify-content-between">
            <div class="d-flex g-1">
                <i class="icon si-anchor"></i>
                <span>{{ hook.title_fa }}</span>
            </div>
            <div>
                <div v-if="hook.status == 'published'" class="d-flex align-items-center">
                    <span class="dropdown left rtl border-radius-50 d-block">
                        <button class="row-icon btn-circle sm si-copy-r"></button>
                        <div class="menu xl p-2 gap-2">
                            <hookCopyBtns />
                        </div>
                    </span>
                    <!-- <span>{{ hook.status_fa }}</span> -->
                </div>
                <a v-else href="#" class="d-flex gap-1">
                    <i class="icon si-external-link-r text-warning"></i>
                    {{ hook.status_fa }}
                </a>
            </div>
        </div>
        <div v-else>
            <span class="text-secondary-30 justify-content-center">
                <span>هیچ قلاب مرتبطی یافت نشد!</span>
            </span>
        </div>
        <div class="paginator-section">
            <Paginator v-model:first="pageNum"  :rows="10" :totalRecords="100" :rowsPerPageOptions="[5, 10, 20]"></Paginator>
        </div>
    </div>
</template>
<style scoped lang="scss">
.paginator-section{
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 16px;
    direction: ltr;
}

</style>