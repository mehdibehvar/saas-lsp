import select2 from 'select2';
import "../../../../node_modules/select2/dist/css/select2.css";
select2();
window.select2 = select2;
$(function() {
    $('.select2').select2({
        placeholder: 'انتخاب کنید'
    });
    $('.select2-sm').select2({
        placeholder: 'انتخاب کنید',
        selectionCssClass: "sm"
    });
    $('.select2-solid').select2({
        placeholder: 'انتخاب کنید',
        selectionCssClass: "b-0"
    });
    $('.select2-sm-solid').select2({
        placeholder: 'انتخاب کنید',
        selectionCssClass: "sm b-0"
    });
    $(".select2-tags").select2({
        placeholder: 'تایپ کنید',
        tags: true
    });
    $('.select2-ajax').each(function () {
        $(this).select2({
            selectionCssClass: function () {
             return   "w-100 " + $(this).data('class') + "";
            },
            placeholder:function () {
                return $(this).data('placeholder');
            },
            ajax: {
                url: function () {
                    return $(this).data('ajax');
                },
                dataType: 'json',
                data: function (params) {
                    return {
                        s: params.term,
                    };
                },
                processResults: function (data) {
                    let results = data.data.data.map(item => {
                        return {
                            id: item.id,
                            text: item.display_name,
                        };
                    });
                    return {
                        results: results,
                    };
                }
            }
        });
    })
});