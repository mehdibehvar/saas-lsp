import select2 from 'select2';
import '../../../../node_modules/select2/dist/css/select2.css';
import templates from './select2-templates';
import {filterBuilderService} from "../app/filterBuilderService";

const select2Elements = [
    {selector: '.select2', placeholder: 'انتخاب کنید'},
    {
        selector: '.select2-sm',
        placeholder: 'انتخاب کنید',
        selectionCssClass: 'sm',
    },
    {
        selector: '.select2-solid',
        placeholder: 'انتخاب کنید',
        selectionCssClass: 'b-0',
        dropdownCssClass: 'b-0',
    },
    {
        selector: '.select2-sm-solid',
        placeholder: 'انتخاب کنید',
        selectionCssClass: 'sm b-0',
        dropdownCssClass: 'b-0',
    },
    {selector: '.select2-tags', placeholder: 'تایپ کنید', tags: true},
    {
        selector: '.select2-tags-sm',
        placeholder: 'تایپ کنید',
        selectionCssClass: 'sm',
        tags: true,
    },
    {
        selector: '.select2-tags-solid',
        placeholder: 'تایپ کنید',
        selectionCssClass: 'solid',
        tags: true,
    },
    {
        selector: '.select2-tags-solid-sm',
        placeholder: 'تایپ کنید',
        selectionCssClass: 'solid sm',
        tags: true,
    },
];

export const select2Base = function (selector, templateName = null) {
    
    $(selector).each(function () {
        templateName = templateName ?? 'default';
        let currentTemplate = $(this).data('template'),
            templateData =
                templates[
                    undefined !== currentTemplate ? currentTemplate : templateName
                    ];
        let element = $(this)
        $(this).select2({
            selectionCssClass: $(this).data('class'),
            placeholder: $(this).data('placeholder'),
            escapeMarkup: function (markup) {
                return markup;
            },
            templateResult: templateData.template,
            templateSelection: templateData.selection,
            ajax: {
                url: $(this).data('ajax_url'),
                dataType: 'json',
                delay : 500,
                data: function (params) {
                    const searchableFields = element.data('searchable-fields');
                    const searchValue = params.term ? params.term.trim() : null;

                    return buildSearchParams(searchableFields, searchValue)
                },
                processResults: function (data) {
                    const dataPath = element.data('data_path')
                    let values = dataPath
                        ? data[dataPath]
                        : (data.data.terms ? data.data.terms : data.data.data.data);
                    if (values == undefined) {
                        values = data.data.data;
                    }
                    return templateData.getResults(values);
                },

            },
        });
    });
};

function buildSearchParams(searchableFields, searchValue) {
    if (!searchValue) return {};

    if (!searchableFields) return {s: searchValue.trim()};

    const fieldsArray = searchableFields.split(',').map(field => field.trim());

    const filter = new filterBuilderService('');

    fieldsArray.map(field => filter.addSearchFilter(field, searchValue))

    return filter.setOrJoin().getFilters();
}


export const select2Template = function () {
    select2Base('.select2-template');
};

export const select2Products = function () {
    select2Base('.select2-products', 'products');
};

export const select2Standard = function () {
    select2Base('.select2-standard', 'default');
};

export const initAllSelect2 = function () {
    select2();
    select2Elements.forEach((config) => {
        $(config.selector).select2({
            placeholder: $(this).data('placeholder') ?? config.placeholder,
            selectionCssClass: config.selectionCssClass ?? '',
            dropdownCssClass: config.dropdownCssClass ?? '',
            tags: config.tags || false,
        });
    });
    select2Standard();
    select2Template();
    //Select2 rtl
    let $eventSelect = $('.select2.custom-dropdown');
    $eventSelect.select2();
    $eventSelect.on('select2:opening', function (e) {
        $('.select2-dropdown').parent().remove();
    });
    $eventSelect.on('select2:open', function (e) {
        let select2Dropdown = $('.select2-dropdown');
        select2Dropdown.removeClass('lg md');
        let select2DropdownRightPosition = 0;
        select2DropdownRightPosition =
            $(window).width() -
            (select2Dropdown.offset().left + select2Dropdown.outerWidth());
        select2Dropdown.removeProp('right');
        select2Dropdown
            .css('right', select2DropdownRightPosition)
            .css('left', 'inherit !important');
        select2Dropdown.addClass($(this).data('dropdown-css-class'));
    });
};

export const afterLoadModalInitSelect2 = (modal) => {
 $(`${modal} .select2`).select2();
 select2Base(`${modal} .select2-template`);
 select2Base(`${modal} .select2-standard`, 'default');
}