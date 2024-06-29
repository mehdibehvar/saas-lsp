import "../../../bootstrap";
import { createApp, defineAsyncComponent } from "vue";
import VueCookies from "vue-cookies";
import Toast, { useToast } from "vue-toastification";
import "./custom-toast-style.scss";
import PrimeVue from "primevue/config";
import "primevue/resources/themes/saga-blue/theme.css";
import "primevue/resources/primevue.min.css";
import "primeicons/primeicons.css";
import ConfirmationService from "primevue/confirmationservice";

const vtoastOptions = {
    position: "top-left",
    timeout: 3000,
    closeOnClick: true,
    pauseOnFocusLoss: true,
    pauseOnHover: true,
    draggable: true,
    draggablePercent: 0.6,
    showCloseButtonOnHover: false,
    hideProgressBar: true,
    closeButton: "button",
    icon: true,
    rtl: true,
};
const uploaderApp = createApp({
    components: {
        "v-uploader": defineAsyncComponent(() =>
            import("@/components/vue/uploader/GeneralUploader.vue")
        ),
        "v-confirmdialog": defineAsyncComponent(() =>
            import("@/components/vue/common/ConfirmDialog.vue")
        ),
    },
});

uploaderApp.use(Toast, {
    transition: "Vue-Toastification__bounce",
    maxToasts: 20,
    newestOnTop: true,
    ...vtoastOptions
});
uploaderApp.use(VueCookies);
uploaderApp.use(PrimeVue, { ripple: true });
uploaderApp.use(ConfirmationService);
uploaderApp.config.globalProperties.toast = useToast();
uploaderApp.mount("#uploader_app");

export default uploaderApp;
