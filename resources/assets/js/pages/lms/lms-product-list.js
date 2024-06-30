$(function () {
    $('.btn-export-modal').click(function () {
        const modal = $('#export-modal');
        let id = $(this).data('id');
        modal.css('display', 'flex');
        modal.find('input[name="product_id"]').val(id);
    });
});
