import { request } from "./httpClient/httpClient";
import Attachment from '../attachment.js';
$(function () {
    const featureTemplate = $("#feature-template");
    const featuresContent = $("#features-content");

    function initializeSelect2(selectElement) {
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
});
const selectedFiles=(form)=> {
    const matchedFiles = form.find('input[type="file"]');
    const files = {};
    Object.keys(matchedFiles).forEach(function (key) {
        if (!isNaN(parseInt(key))) {
            const inputFiles = matchedFiles[key].files;
            if (inputFiles.length > 0) {
                files[matchedFiles[key].name] = matchedFiles[key].files[0];
            }
        }
    });
    return files;
}
const uploadFiles=async (form)=> {
    const files = selectedFiles(form);
    if (Object.keys(files).length === 0) {
        return Promise.all([]);
    }
   const response= Promise.all(Object.keys(files).map(function (fileName) {
        return new Promise(function (resolve, reject) {
            const attachment = new Attachment(form, fileName);
            attachment.onSuccess(function (response) {
                resolve({name: fileName, response: JSON.stringify(response.data.data)});
            });
            attachment.onError(function (response) {
                reject({name: fileName, response: JSON.stringify(response.responseJSON.data)});
            })
            attachment.upload(files[fileName]);
        })
    }));
    return response;
}
const handleSubmit=async (url,formPayload)=>{
    try {
        const method = "PUT";
        const response = await request(method, url, formPayload);
        if (response.status) {
            window.location.href="/core/brand/list"
        } else {
            toast(response.message.text,'danger')
        }
    } catch (error) {
        console.log(error);
        toast(error.message?error.message:"خطایی رخ داده","danger")
    }
}

$(function () {
    const addFeatureForm = $("#add_feature");
    const url = addFeatureForm.attr("action");
    const featuresContent = $("#features-content");
    let formData = {};
    
    addFeatureForm.on("submit", async function (e) {
        e.preventDefault();
        const inputs = addFeatureForm.find('input[class="ordinary"]');
        const isMain = addFeatureForm.find('input[type="checkbox"]').is(':checked');
        const description = addFeatureForm.find("textarea").val();

        try {
            const files = await uploadFiles(addFeatureForm);
            const logo = files[0]?.response;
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
                };
            });

            if (featureItems.length > 0) {
                featureItems.each(function (index, e) {
                    const typeSelect = $(this).data("type");
                    const inputs = $(this).find("input");
                    let typeObject = {};
                    inputs.each(function () {
                        const inputValue = $(this).val();
                        const inputName = $(this).attr("name");
                        typeObject = {
                            ...typeObject,
                            [inputName]: inputValue,
                        };
                    });
                    const featureObject = { [`${typeSelect}-${index}`]: { ...typeObject } };
                    formData = { ...formData, ...featureObject };
                });
            }

            await handleSubmit(url, formData);
        } catch (error) {
            console.log(error);
        }
    });
});

