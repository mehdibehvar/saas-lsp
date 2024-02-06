$(function () {
    const featureTemplate = $("#feature-template");
    const featuresContent = $("#features-content");
    $(document).on("click", "#add-feature", function (e) {
        e.preventDefault();
        let tmp = featureTemplate.clone();
        tmp.removeClass("d-none");
        tmp.removeAttr("id");
        tmp.addClass("bg-success-10");

        let currentSelect = tmp.find(".feature-select2");
        $(currentSelect).select2({
        });
        featuresContent.append(tmp);
        featuresContent.find(".feature-select2").each((index,item)=>{
            $(item).on("select2:select", function (e) {
                $(item).closest(".feature-item").find(".feature-label").text(e.params.data.text);
            })
        });
    });
    $(document).on("click", ".delete-feature", function (e) {
        e.preventDefault();
        $(this).closest("div .feature-item").remove();
    });


});
