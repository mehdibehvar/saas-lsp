$(function () {
    const featureTemplate = $("#feature-template");
    const featuresContent = $("#features-content");

    function initializeSelect2(selectElement) {
        selectElement.select2({});
        selectElement.on("select2:select", function (e) {
            let option = e.params.data;
            let featureItem = selectElement.closest(".feature-item");
            featureItem.find(".feature-label").text(option.text);
            featureItem.find(".feature-value").attr('name', option.element.value);
        });
    }

    $(document).on("click", "#add-feature", function (e) {
        e.preventDefault();
        let newFeature = featureTemplate.clone().removeClass("d-none").removeAttr("id").addClass("bg-success-10");
        let currentSelect = newFeature.find(".feature-select2");
        initializeSelect2(currentSelect);
        featuresContent.append(newFeature);
    });

    $(document).on("click", ".delete-feature", function (e) {
        e.preventDefault();
        $(this).closest(".feature-item").remove();
    });
});
