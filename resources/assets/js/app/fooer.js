// Footer
$(function () {
  $(document).on('click', '.list-row [data-jsc^=footer]', function (e) {
    e.preventDefault();
    let _this = $(this);

    if (_this.is('.active')) {
      Utils.closeAllFooters();
    } else {
      Utils.closeAllFooters();
      _this
        .addClass('active')
        .closest('.list-row')
        .addClass('active')
        .find('.' + _this.data('jsc'))
        .show();
    }
  });
});
