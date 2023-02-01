import '../bootstrap';
import {createApp, defineAsyncComponent} from 'vue';


const app = createApp({
    components: {
        'v-candidate-form': defineAsyncComponent(() => import('@/default/module/survey/js/candidate/form.vue')),
        'v-survey-editor': defineAsyncComponent(() => import('@/default/module/survey/js/survey-editor/index.vue')),
    },
});
app.mount('#app');

export default app;
