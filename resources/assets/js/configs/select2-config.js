import select2 from 'select2';
import "../../../../node_modules/select2/dist/css/select2.css";
import templates from "./select2-templates";

select2();

export const select2Ajax = function (selector, callback) {
    $(selector).each(function () {
        $(this).select2({
            dir: $(this).data('dir') ?? 'rtl',
            selectionCssClass: "w-100 " + $(this).data('class'),
            placeholder: $(this).data('placeholder'),
            data: [$(this).data('default_value')],
            ajax: {
                url: function () {
                    return $(this).data('ajax_url');
                },
                dataType: 'json',
                data: function (params) {
                    return {
                        s: params.term,
                    };
                },
                processResults: function (data) {
                    return callback(data);
                }
            }
        });
    });
};

export const select2Template = function () {
    $('.select2-template').each(function () {
        let customTemplateFn = $(this).data('template'),
            customTemplate = templates[customTemplateFn];

        $(this).select2({
            selectionCssClass: "w-100 " + $(this).data('class'),
            placeholder: $(this).data('placeholder'),
            escapeMarkup: function (markup) {
                return markup;
            },
            templateResult: customTemplate.template,
            templateSelection: customTemplate.selection,
            ajax: {
                url: function () {
                    return $(this).data('ajax_url');
                },
                dataType: 'json',
                data: function (params) {
                    return {
                        s: params.term,
                    };
                },
                processResults: customTemplate.getResults,
            },
        });
    });
};

export const select2Products = function () {
    select2Ajax('.select2-products', function (data) {
        return {
            results: data.data.data.map(item => {
                return {
                    id: item.table + ',' + item.id,
                    text: item.table_fa + ' > ' + item.title,
                };
            }),
        };
    });
};

export const select2Standard = function () {
    select2Ajax('.select2-standard', function (data) {
        let values = data.data.data.data;
        if (values == undefined) {
            values = data.data.data;
        }

        return {
            results: values.map(item => {
                return {
                    id: item.key,
                    text: item.value,
                };
            }),
        };
    });
};

$(function () {
    $('.select2').select2({
        placeholder: function () {
            return $(this).data('placeholder') ?? 'انتخاب کنید';
        },
    });
    $('.select2-sm').select2({
        placeholder: function () {
            return $(this).data('placeholder') ?? 'انتخاب کنید';
        },
        selectionCssClass: "sm",
    });
    $('.select2-solid').select2({
        placeholder: function () {
            return $(this).data('placeholder') ?? 'انتخاب کنید';
        },
        selectionCssClass: "b-0",
        dropdownCssClass: "b-0",
    });
    $('.select2-sm-solid').select2({
        placeholder: function () {
            return $(this).data('placeholder') ?? 'انتخاب کنید';
        },
        selectionCssClass: "sm b-0",
        dropdownCssClass: "b-0",
    });
    $(".select2-tags").select2({
        placeholder: function () {
            return $(this).data('placeholder') ?? 'تایپ کنید';
        },
        tags: true,
    });
    $(".select2-tags-sm").select2({
        placeholder: 'تایپ کنید',
        selectionCssClass: "sm",
        tags: true,
    });
    $(".select2-tags-solid").select2({
        placeholder: 'تایپ کنید',
        selectionCssClass: "solid",
        tags: true,
    });
    $(".select2-tags-solid-sm").select2({
        placeholder: 'تایپ کنید',
        selectionCssClass: "solid sm",
        tags: true,

    select2Ajax('.select2-ajax', function (data) {
        return {
            results: data.data.data.map(item => {
                return {
                    id: item.id,
                    text: item.display_name,
                };
            }),
        };
    });

    select2Standard();

    select2Template();

    select2Products();

    //Select2 rtl
    let $eventSelect = $(".select2.custom-dropdown");
    $eventSelect.select2();
    $eventSelect.on("select2:opening", function (e) {
        $('.select2-dropdown').parent().remove()
    });
    $eventSelect.on("select2:open", function (e) {
        let select2Dropdown = $('.select2-dropdown')
        select2Dropdown.removeClass('lg md')
        let select2DropdownRightPosition = 0;
        select2DropdownRightPosition = ($(window).width() - (select2Dropdown.offset().left + select2Dropdown.outerWidth()));
        select2Dropdown.removeProp('right')
        select2Dropdown.css('right', select2DropdownRightPosition).css('left', 'inherit !important')
        select2Dropdown.addClass($(this).data('dropdown-css-class'))
    });
});
