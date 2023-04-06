import '../../bootstrap';
import {createApp, defineAsyncComponent} from 'vue';
import Toast, {useToast} from "vue-toastification";
import "vue-toastification/dist/index.css";
import PrimeVue from "primevue/config";
import "primevue/resources/themes/saga-blue/theme.css";
import 'primevue/resources/primevue.min.css';
import 'primeicons/primeicons.css';
import ConfirmationService from 'primevue/confirmationservice';


const app = createApp({
    components: {
        'v-candidate-form': defineAsyncComponent(() => import('@/app/default/module/survey/js/candidate/form.vue')),
        'v-career-path-form': defineAsyncComponent(() => import('@/app/default/module/lms/js/career-path/form.vue')),
        'v-survey-editor': defineAsyncComponent(() => import('@/app/default/module/survey/js/survey-editor/index.vue')),
        'v-product-editor': defineAsyncComponent(() => import('@/app/default/module/lms/js/product/editor.vue')),
    },
});
app.use(Toast, {});
window.toast = useToast();
app.use(PrimeVue, {ripple: true});
app.use(ConfirmationService);
app.mount('#app');

export default app;
