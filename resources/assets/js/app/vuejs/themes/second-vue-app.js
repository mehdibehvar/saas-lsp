import { createApp } from 'vue';
import Invoice from '@/components/vue/invoice/Invoice.vue';
import PrimeVue from 'primevue/config';

let mountedFlag = false;
let secondAppInstance = null;

export const mountApp = (currentTaskMobile) => {
  const vueAppContainer = document.getElementById('second-app');

  if (!mountedFlag) {
    secondAppInstance = createApp(Invoice, { mobile: currentTaskMobile });
    secondAppInstance.use(PrimeVue, { ripple: true });
    secondAppInstance.mount(vueAppContainer);

    mountedFlag = true;
  }
};

export const unmountApp = () => {
  const vueAppContainer = document.getElementById('second-app');

  if (mountedFlag && secondAppInstance) {
    secondAppInstance.unmount();
    vueAppContainer.innerHTML = '';
    mountedFlag = false;
    secondAppInstance = null;
  }
};
