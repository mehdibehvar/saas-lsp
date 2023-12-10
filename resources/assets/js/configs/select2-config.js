import select2 from 'select2';
import "../../../../node_modules/select2/dist/css/select2.css";

select2();

export const select2Ajax = function (selector, callback) {
    $(selector).each(function () {
        $(this).select2({
            selectionCssClass: "w-100 " + $(this).data('class'),
            dropdownCssClass: $(this).data('dropdown-class'),
            placeholder:function () {
                return $(this).data('placeholder');
            },
            ajax: {
                url: function () {
                    return $(this).data('ajax_select');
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
}
export const select2DropdownRtl = function (){
    let $eventSelect = $(".select2");
    $eventSelect.select2();
    $eventSelect.on("select2:select", function (e) {
        let select2Dropdown = $('.select2-dropdown')
        let select2DropdownRightPosition = ($(window).width() - (select2Dropdown.offset().left + select2Dropdown.outerWidth()));
        select2Dropdown.css('right', select2DropdownRightPosition).css('left', 'inherit !important')
        let dropdownSize = $(this).closest('select').data('dropdown-class')
        console.log(dropdownSize)
    });
}

$(function() {
    $('.select2').select2({
        placeholder: 'انتخاب کنید',
        width: 'resolve',

    });
    $('.select2-sm').select2({
        placeholder: 'انتخاب کنید',
        selectionCssClass: "sm",
        width: 'resolve',

    });
    $('.select2-solid').select2({
        placeholder: 'انتخاب کنید',
        selectionCssClass: "b-0",
        dropdownCssClass: "b-0",
        width: 'resolve',

    });
    $('.select2-sm-solid').select2({
        placeholder: 'انتخاب کنید',
        selectionCssClass: "sm b-0",
        dropdownCssClass: "b-0",
        width: 'resolve',

    });
    $(".select2-tags").select2({
        placeholder: 'تایپ کنید',
        tags: true,
        width: 'resolve',

    });

    select2Ajax('.select2-ajax', function (data) {
        let results = data.data.data.map(item => {
            return {
                id: item.id,
                text: item.display_name,
            };
        });
        return {
            results: results,
        };
    });
    let $eventSelect = $(".select2");
    $eventSelect.select2();
    $eventSelect.on("select2:closing", function (e) {
        $eventSelect.select2("destroy").select2();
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

