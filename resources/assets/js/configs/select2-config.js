import select2 from 'select2';
import "../../../../node_modules/select2/dist/css/select2.css";
select2();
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
});
 