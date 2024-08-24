import {publicApi} from "./apiPath.js";
import {request} from "./httpClient/httpClient";
import {endLoading, startLoading} from "./loading.js";

$(function () {
    const updateTarget = $('.update-target');
    const targetParent = updateTarget.parent()
    const updateTasksNumber = async (url, method) => {
        const formPayload = document.querySelector('.update-live-form');

        const json = formDataToJson(formPayload);

        startLoading(targetParent, 'spinner-right');
        updateTarget.hide()
        const response = await request(method, url, json);
        if (response.status) {
            endLoading(targetParent, 'spinner-right');
            updateTarget.show()
            $('.tasks-number').text(response.data.result.count);
        } else {
            endLoading(targetParent, 'spinner-right');
            updateTarget.show()
            toast(response.message.text+'<br>'+response.errors.map(obj => obj.message).join('<br>'), 'danger');
        }
    }
    const triggerUpdate = () => {
        updateTasksNumber(publicApi.GETTASKSNUMBER, "post");
    };
    $('.update-live-form input:not([exculde="true"]), .update-live-form select:not([exculde="true"])').on('change', triggerUpdate);

    const observeGDateChange = (element) => {
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.type === 'attributes' && mutation.attributeName === 'data-gdate') {
                    triggerUpdate();
                }
            });
        });

        observer.observe(element, {attributes: true});
    };

    $('.update-live-form .datepicker').each(function () {
        observeGDateChange(this);
    });

    function update(data, keys, value) {
        if (keys.length === 0) return value;

        let key = keys.shift();

        if (key === undefined || key === '') {
            data = data || [];
            key = data.length;
        } else if (!isNaN(key)) {
            key = +key;
            data = data || [];
        } else {
            data = data || {};
        }

        data[key] = update(data[key], keys, value);
        return data;
    }

    function formDataToJson(form) {
        return Array.from((new FormData(form)).entries()).reduce((data, [field, value]) => {
            let [_, prefix, keys] = field.match(/^([^\[]+)((?:\[[^\]]*\])*)/);

            if (keys) {
                keys = Array.from(keys.matchAll(/\[([^\]]*)\]/g), m => m[1]);
                value = update(data[prefix], keys, value);
            }
            data[prefix] = value;
            return data;
        }, {});
    }
});
