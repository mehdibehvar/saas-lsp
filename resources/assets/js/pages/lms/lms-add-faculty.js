import {  select2Base } from "../../configs/select2-config";

$(function () {
const facultyTemplate=$("#faculty-template");
const facultiesContent=$("#faculty-content");

    $(document).on('click', '.add-faculty', function(e){
        e.preventDefault();
        var div=$("<div></div>");
        var tmp=facultyTemplate.clone();
        tmp.removeClass("d-none");
        tmp.removeAttr('id');
        div.addClass('bg-success-10')
        div.append(tmp);
       var currentSelect=div.find('.user-faculty');
        select2Base(currentSelect,'users')
        facultiesContent.append(div);

    });
    $(document).on('click', '.delete-faculty', function(e){
        e.preventDefault();
        $(this).closest("div .faculty-item").remove();
    });
    $('input[type=checkbox].faculty-is-main').on("change",function(){
        var target = 0;
        if ($(this).is(':checked')) {
            target = 1
        }
        $(this).parent().find('input[type=hidden]').val(target);
    });
});
