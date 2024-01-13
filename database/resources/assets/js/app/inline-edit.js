// inline edit
$(function() {
    $(document).on('click', '[data-jsc=edit]', function (e) {
        e.preventDefault();
        let _this = $(this),
            contentbox = _this.closest('.content-box');

        contentbox.addClass('d-none');
        contentbox.next('.edit-box').removeClass('d-none');
    });
    
    $(document).on('click', '[data-jsc=close-edit]', function (e) {
        e.preventDefault();
        let _this = $(this),
            editBox = _this.closest('.edit-box');

        editBox.addClass('d-none');
        editBox.prev('.content-box').removeClass('d-none');
    });
});