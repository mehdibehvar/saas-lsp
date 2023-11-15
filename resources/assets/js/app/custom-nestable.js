
$(function() {
    $(document).on('click', '.nestable-collapse-toggle', function (e) {
        let _this = $(this);

        if (
            ($(e.target).hasClass('row-icon') || $(e.target).is('input') || $(e.target).is('label')) &&
            !$(e.target).hasClass('si-arrow-bottom-circle')
        ) {
            return;
        }

        _this.toggleClass('active').closest('.nestable').children('.nestable').toggleClass('active');
        _this.closest('.nestable').toggleClass('active-nestable');
    });
});