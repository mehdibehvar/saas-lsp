import { publicApi } from "./apiPath.js";
import { request } from "./httpClient/httpClient";
import { endLoading, startLoading } from "./loading.js";

$(function () {
    const updateTarget = $('.update-target');
    const targetParent=updateTarget.parent()
    const updateTasksNumber = async (url, method) => {

        const selectedItems = $('#update-form-select2').select2('data');

        const formPayload = $('.update-live-form').serializeArray();
        const payload = {};
        formPayload.forEach(item => {
            if (item.name === 'products_filter') {
                payload['products_filter'] = selectedItems.map((item => item.id));
            } else {
                payload[item.name] = item.value;
            }
        });

        try {
            startLoading(targetParent, 'spinner-right');
            updateTarget.hide()
            const response = await request(method, url, payload);
            if (response.status) {
                endLoading(targetParent, 'spinner-right');
                updateTarget.show()
                $('.tasks-number').text(response.data.tasknum);
            } else {
                endLoading(targetParent, 'spinner-right');
                updateTarget.show()
                toast(response.message.text, 'danger');
            }
        } catch (error) {
            console.log(error);
            throw Error("update live form error")
        }
    }
    const triggerUpdate = () => {
        updateTasksNumber(publicApi.GETTASKSNUMBER, "post");
    };
    $('.update-live-form input, .update-live-form select').on('change', triggerUpdate);

    const observeGDateChange = (element) => {
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.type === 'attributes' && mutation.attributeName === 'data-gdate') {
                    triggerUpdate();
                }
            });
        });

        observer.observe(element, { attributes: true });
    };

    $('.update-live-form .datepicker').each(function () {
        observeGDateChange(this);
    });
});
