import '../../../bootstrap';
import { createApp, defineAsyncComponent } from 'vue';
import VueCookies from 'vue-cookies';
import CKEditor from '@ckeditor/ckeditor5-vue';
import Toast, { useToast } from 'vue-toastification';
import PrimeVue from 'primevue/config';
import { createPinia } from 'pinia';
import 'primevue/resources/themes/saga-blue/theme.css';
import 'primevue/resources/primevue.min.css';
import 'primeicons/primeicons.css';
import ConfirmationService from 'primevue/confirmationservice';
import Vue3PersianDatetimePicker from 'vue3-persian-datetime-picker';
import { useUploaderConfigStore } from '../stores/uploaderStore';

import { checkLogin } from '../../utilities/check-login';
import {
  initCkeditor,
  initCkeditorMini,
  initCkeditorText,
} from '../../../plugins/ckeditor/ckeditor';
import { initCkeditorScripts, miniOptions, options } from '../../../plugins/ckeditor/init-ckeditor';
import { initAllSelect2 } from '../../../configs/select2-config';
import Cookies from 'js-cookie';
import { initDatepicker } from '../../../plugins/datepicker/datepicker';
import { crmTasknitializeHandlers } from '../../../pages/crm-tasks';
const token = Cookies.get('token');
if (token) {
  checkLogin.setIsLogin(true);
}

const pinia = createPinia();
const vtoastOptions = {
  position: 'top-right',
  timeout: 5000,
  closeOnClick: true,
  pauseOnFocusLoss: true,
  pauseOnHover: true,
  draggable: false,
  draggablePercent: 0.6,
  showCloseButtonOnHover: false,
  hideProgressBar: true,
  closeButton: 'button',
  icon: false,
  rtl: true,
};
const app = createApp({
  components: {
    'v-career-path-form': defineAsyncComponent(
      () => import('@/modules/lms/js/career-path/form.vue'),
    ),
    'v-candidate-form': defineAsyncComponent(
      () => import('@/modules/survey/js/candidate/form.vue'),
    ),
    'v-shop-product-form': defineAsyncComponent(
      () => import('@/modules/shop/js/product/form.vue'),
    ),
    'v-product-editor': defineAsyncComponent(
      () => import('@/modules/lms/js/product/editor.vue'),
    ),
    'v-survey-editor': defineAsyncComponent(
      () => import('@/modules/survey/js/survey-editor/index.vue'),
    ),
    'v-survey-form': defineAsyncComponent(
      () => import('@/pages/survey/js/form.vue'),
    ),
    'v-survey-result': defineAsyncComponent(
      () => import('@/pages/survey/js/result.vue'),
    ),
    'v-widget-manager': defineAsyncComponent(
      () => import('@/modules/dashboard/js/WidgetManager.vue'),
    ),
    'v-ckeditor': defineAsyncComponent(
      () => import('@/components/vue/common/VueCkeditor.vue'),
    ),
    'v-lottory': defineAsyncComponent(() => import('@/Lottory.vue')),
    'v-tab-content': defineAsyncComponent(
      () => import('@/components/vue/tab-content/TabContent.vue'),
    ),
    'v-uploader': defineAsyncComponent(
      () => import('@/components/vue/uploader/GeneralUploader.vue'),
    ),
    'v-confirmdialog': defineAsyncComponent(
      () => import('@/components/vue/common/ConfirmDialog.vue'),
    ),
    'v-auth-page': defineAsyncComponent(
      () => import('../components/auth/AuthPage.vue'),
    ),
    'v-onboarding-page': defineAsyncComponent(
      () => import('../components/auth/OnboardingPage.vue'),
    ),
    'v-loading': defineAsyncComponent(() => import('@/Loading.vue')),
  },
});

app.use(Toast, {
  transition: 'Vue-Toastification__bounce',
  maxToasts: 20,
  newestOnTop: true,
  ...vtoastOptions,
});
app.use(VueCookies);
app.use(CKEditor);
app.use(PrimeVue, { ripple: true });
app.use(pinia);
app.use(ConfirmationService);
app.config.globalProperties.toast = useToast();
app.use(Vue3PersianDatetimePicker, {
  name: 'DatePicker',
  props: {
    color: 'var(--primary)',
    border: 'none',
  },
});
const initializeApp = async () => {
  const { getAllowedConfigs } = useUploaderConfigStore();
  if (checkLogin.getIsLoggedIn() && window.location.pathname !== '/login') {
    await getAllowedConfigs();
  }

  app.mount('#app');
  initCkeditorScripts()
  if (!window.ckEditorInitialized) {
    initCkeditor();
    initCkeditorMini();
    initCkeditorText();
    window.ckEditorInitialized = true;
  }
  initAllSelect2();
  initDatepicker();
  crmTasknitializeHandlers();
};

initializeApp();

export default app;
