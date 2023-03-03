import '../../bootstrap';
import '../../validations';
import {createApp, defineAsyncComponent} from 'vue';
import Toast, {useToast} from "vue-toastification";
import "vue-toastification/dist/index.css";


const app = createApp({
    components: {
        'v-survey-form': defineAsyncComponent(() => import('@/front/default/pages/survey/js/survey/index.vue')),
    },
});
app.use(Toast, {});
window.toast = useToast();
app.mount('#app');

export default app;
