$(function () {
    $(".js-redirect").on('click',function(e) {
        e.preventDefault();
        window.location = $(this).data("link");
    });
})