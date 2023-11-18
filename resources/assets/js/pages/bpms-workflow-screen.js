
$(function () {
    let collapseAllTasksState = 'add-class';
$('.collapse-all-tasks').click(function (){
    $(this).children().toggleClass('d-none')
    if(collapseAllTasksState === 'add-class'){
        $('.board-list-card').addClass('collapsed')
        collapseAllTasksState = 'remove-class'
        $(this).attr('data-tooltip','نمایش همه تسک‌ها')
    }else{
        $('.board-list-card').removeClass('collapsed')
        collapseAllTasksState = 'add-class'
        $(this).attr('data-tooltip','بستن همه تسک‌ها')
    }
});

})
