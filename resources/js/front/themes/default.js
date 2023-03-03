import '../../bootstrap';
import '../../validations';
import PrimeVue from "primevue/config";
import "primevue/resources/themes/saga-blue/theme.css";
import 'primevue/resources/primevue.min.css';
import 'primeicons/primeicons.css';
import {createApp, defineAsyncComponent} from 'vue';
import Toast, {useToast} from "vue-toastification";
import "vue-toastification/dist/index.css";


const app = createApp({
    components: {
        'v-survey-form': defineAsyncComponent(() => import('@/front/default/pages/survey/js/survey/index.vue')),
    },
});
app.use(Toast, {});
app.use(PrimeVue, {ripple: true});
window.toast = useToast();
app.mount('#app');

export default app;
