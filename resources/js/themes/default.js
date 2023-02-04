import '../bootstrap';
import {createApp, defineAsyncComponent} from 'vue';

import PrimeVue from "primevue/config";
import "primevue/resources/themes/saga-blue/theme.css";
import 'primevue/resources/primevue.min.css';
import 'primeicons/primeicons.css';


const app = createApp({
    components: {
        'v-candidate-form': defineAsyncComponent(() => import('@/default/module/survey/js/candidate/form.vue')),
        'v-survey-editor': defineAsyncComponent(() => import('@/default/module/survey/js/survey-editor/index.vue')),
    },
});
app.use(PrimeVue, {ripple: true});
app.mount('#app');

export default app;
