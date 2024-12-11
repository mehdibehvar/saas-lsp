import { createApp } from 'vue';
import Invoice from '@/components/vue/invoice/Invoice.vue';
import PrimeVue from 'primevue/config';
let mountedFlag = false;
export const mountApp = (currentTaskMobile) => {
  const vueAppContainer = document.getElementById('second-app');
  const secondApp = createApp(Invoice, { mobile: currentTaskMobile });
  secondApp.use(PrimeVue, { ripple: true });
  if (mountedFlag === false) {
    secondApp.mount(vueAppContainer);
    mountedFlag = true;
  }
};
