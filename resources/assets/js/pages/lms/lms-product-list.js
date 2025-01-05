export const initLmsProductList = () => {
  if ($('.btn-export-modal').length === 0) {
    return
  }
  $('.btn-export-modal').click(function () {
    const modal = $('#export-modal');
    let id = $(this).data('id');
    modal.css('display', 'flex');
    modal.find('input[name="entity_id"]').val(id);
  });
}
