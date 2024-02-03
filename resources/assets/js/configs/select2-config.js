import select2 from "select2";
import "../../../../node_modules/select2/dist/css/select2.css";
import templates from "./select2-templates";

select2();
export const select2Base = function (selector, templateName = null) {
    $(selector).each(function () {
        templateName = templateName ?? "default";
        let currentTemplate = $(this).data("template"),
            templateData =
                templates[
                    undefined !== currentTemplate
                        ? currentTemplate
                        : templateName
                ];
        $(this).select2({
            selectionCssClass: $(this).data("class"),
            placeholder: $(this).data("placeholder"),
            escapeMarkup: function (markup) {
                return markup;
            },
            templateResult: templateData.template,
            templateSelection: templateData.selection,
            ajax: {
                url: $(this).data("ajax_url"),
                dataType: "json",
                data: function (params) {
                    return {
                        s: params.term,
                    };
                },
                processResults: function (data) {
                    let values = data.data.terms
                        ? data.data.terms
                        : data.data.data.data;
                    if (values == undefined) {
                        values = data.data.data;
                    }
                    return templateData.getResults(values);
                },
            },
        });
    });
};

export const select2Template = function () {
    select2Base(".select2-template");
};

export const select2Products = function () {
    select2Base(".select2-products", "products");
};

export const select2Standard = function () {
    select2Base(".select2-standard", "default");
};

$(function () {
    $(".select2").select2({
        placeholder: function () {
            return $(this).data("placeholder") ?? "انتخاب کنید";
        },
    });
    $(".select2-sm").select2({
        placeholder: function () {
            return $(this).data("placeholder") ?? "انتخاب کنید";
        },
        selectionCssClass: "sm",
    });
    $(".select2-solid").select2({
        placeholder: function () {
            return $(this).data("placeholder") ?? "انتخاب کنید";
        },
        selectionCssClass: "b-0",
        dropdownCssClass: "b-0",
    });
    $(".select2-sm-solid").select2({
        placeholder: function () {
            return $(this).data("placeholder") ?? "انتخاب کنید";
        },
        selectionCssClass: "sm b-0",
        dropdownCssClass: "b-0",
    });
    $(".select2-tags").select2({
        placeholder: function () {
            return $(this).data("placeholder") ?? "تایپ کنید";
        },
        tags: true,
    });
    $(".select2-tags-sm").select2({
        placeholder: function () {
            return $(this).data("placeholder") ?? "تایپ کنید";
        },
        selectionCssClass: "sm",
        tags: true,
    });
    $(".select2-tags-solid").select2({
        placeholder: function () {
            return $(this).data("placeholder") ?? "تایپ کنید";
        },
        selectionCssClass: "solid",
        tags: true,
    });
    $(".select2-tags-solid-sm").select2({
        placeholder: function () {
            return $(this).data("placeholder") ?? "تایپ کنید";
        },
        selectionCssClass: "solid sm",
        tags: true,
    });

    select2Standard();

    select2Template();

    //Select2 rtl
    let $eventSelect = $(".select2.custom-dropdown");
    $eventSelect.select2();
    $eventSelect.on("select2:opening", function (e) {
        $(".select2-dropdown").parent().remove();
    });
    $eventSelect.on("select2:open", function (e) {
        let select2Dropdown = $(".select2-dropdown");
        select2Dropdown.removeClass("lg md");
        let select2DropdownRightPosition = 0;
        select2DropdownRightPosition =
            $(window).width() -
            (select2Dropdown.offset().left + select2Dropdown.outerWidth());
        select2Dropdown.removeProp("right");
        select2Dropdown
            .css("right", select2DropdownRightPosition)
            .css("left", "inherit !important");
        select2Dropdown.addClass($(this).data("dropdown-css-class"));
    });
});
