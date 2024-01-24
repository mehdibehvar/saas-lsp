$(document).on('click', '.link-redirect', function () {
    window.location.replace($(this).data('redirect'));
});
