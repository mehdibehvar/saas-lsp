import {request} from "./httpClient/httpClient";
import Attachment from '../attachment.js';
import {endLoading, startLoading} from "./loading.js";

const addFeatureForm = $("#add_feature");
const saveBtn = addFeatureForm.find("button[type='submit']");
$(function () {
    const featureTemplate = $("#feature-template");
    const featuresContent = $("#features-content");

    function initializeSelect2(selectElement)
    {
        selectElement.select2({});
        selectElement.on("select2:select", function (e) {
            let option = e.params.data;
            let featureItem = selectElement.closest(".feature-item");
            featureItem.find(".feature-label").text(option.text);
            featureItem.data("type", option.element.value);
        });
    }

    $(document).on("click", "#add-feature", function (e) {
        e.preventDefault();
        let newFeature = featureTemplate
            .clone()
            .removeClass("d-none")
            .removeAttr("id")
            .addClass("bg-success-10");
        let currentSelect = newFeature.find(".feature-select2");
        initializeSelect2(currentSelect);
        featuresContent.append(newFeature);
    });

    $(document).on("click", ".delete-feature", function (e) {
        e.preventDefault();
        $(this).closest(".feature-item").remove();
    });


    $(document).on("click", "#add-supervisor", function () {
        let selectedUser = $("#supervisors_user_id").select2('data');
        let selectedType = $("#feature-type").select2('data');
        console.log(selectedUser, selectedType);

        let newRow = `<div class="list-row grid mx-0">
                                    <div class="content mx-0">
                                        <div class="scrollable">
                                        <input type="hidden" name="supervisors[user_id]" value="${selectedUser[0].id}">
                                        <input type="hidden" name="supervisors[type]" value="${selectedType[0].id}">
                                            <div class="list-col sm">
                                                <span class="title">${selectedUser[0].displayName}</span>
                                                <span class="subtitle">${selectedType[0].text}</span>
                                            </div>
                                            <a href="#" class="row-icon ha-show btn-circle sm si-trash remove-supervisor"></a>
                                        </div>
                                    </div>
                                </div>`;
        $("#supervisor-container").append(newRow);
    });

    $("#supervisor-container").on("click", ".remove-supervisor", function () {
        $(this).closest(".list-row").remove();
    });
});
const selectedFiles = (form) => {
    const matchedFiles = form.find('input[type="file"]').not("#vInputFile");
    const files = {};

    Object.keys(matchedFiles).forEach((key) => {
        const input = matchedFiles[key];
        if (!isNaN(parseInt(key)) && input.files.length > 0) {
            files[input.name] = input.files[0];
        }
    });

    return files;
};
const uploadFiles = async(form) => {
    const files = selectedFiles(form);

    if (Object.keys(files).length === 0) {
        return Promise.resolve([]);
    }

    const promises = Object.keys(files).map((fileName) => {
        return new Promise((resolve, reject) => {
            const attachment = new Attachment(form, fileName);

            attachment.onSuccess((response) => {
                resolve({name: fileName, response: JSON.stringify(response.data.data)});
            });

            attachment.onError((response) => {
                reject({name: fileName, response: JSON.stringify(response.responseJSON.data)});
            });

            attachment.upload(files[fileName]);
        });
    });

    return Promise.all(promises);
};

const handleSubmit = async(url, method, formPayload) => {
    try {
        const response = await request(method, url, formPayload);
        if (response.status) {
            toast('با موفقیت انجام شد','success')
            endLoading(saveBtn)
        } else {
            endLoading(saveBtn)
            toast(response.message.text, 'danger')
        }
    } catch (error) {
        endLoading(saveBtn)
        console.log(error);
        toast(error.message ? error.message : "خطایی رخ داده", "danger")
    }
}

$(function () {
    const url = addFeatureForm.attr("action");
    const method = addFeatureForm.attr("method");
    const featuresContent = $("#features-content");
    let formData = {};

    addFeatureForm.on("submit", async function (e) {
        e.preventDefault();
        const inputs = addFeatureForm.find('input[class="ordinary"]');
        const isMain = addFeatureForm.find('input[type="checkbox"]').is(':checked');
        const description = addFeatureForm.find("textarea").val();
        const parent_id = addFeatureForm.find("#parent").val();
        const city_id = addFeatureForm.find("#city").val();
        let supervisors = getSupervisorsData();
        function getSupervisorsData()
        {
            let supervisorsData = [];
            $("#supervisor-container .list-row").each(function () {
                let userId = $(this).find("input[name^='supervisors']").filter("[name$='[user_id]']").val();
                let type = $(this).find("input[name^='supervisors']").filter("[name$='[type]']").val();
                supervisorsData.push({user_id: userId, type: type});
            });
            return supervisorsData;
        }

        try {
            startLoading(saveBtn)
            const files = await uploadFiles(addFeatureForm);
            const uploadedData=addFeatureForm.find('input[name="logo"]').val()
            const logo =uploadedData;
            const featureItems = featuresContent.find(".feature-item");

            inputs.each(function () {
                let inputValue = $(this).val();
                let inputName = $(this).attr("name");
                const inputObject = {
                    [inputName]: inputValue,
                };
                formData = {
                    ...formData,
                    ...inputObject,
                    description,
                    isMain,
                    logo,
                    parent_id,
                    city_id,
                    supervisors,
                };
            });

            if (featureItems.length > 0) {
                featureItems.each(function (index, e) {
                    const typeSelect = $(this).find('#feature-type').val();
                    const inputs = $(this).find("input");
                    let typeObject = {};
                    inputs.each(function () {
                        const inputValue = $(this).val();
                        const inputName = $(this).attr("name");
                        typeObject = {
                            ...typeObject,
                            [inputName]: inputValue,
                            type: typeSelect
                        };
                    });
                    const featureObject = {[`${typeSelect}-${index}`]: {...typeObject}};
                    formData = {...formData, ...featureObject};
                });
            }

            await handleSubmit(url, method, formData);
        } catch (error) {
            endLoading(saveBtn)
            console.log(error);
        }
    });
});

