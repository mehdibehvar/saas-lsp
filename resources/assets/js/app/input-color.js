$(document).on('change', 'input[type=color]', function () {
  let _this = $(this),
    color = _this.val();
  _this.parent().find('.base-color').val(color).trigger('change');
});

$(document).on('change', '.base-color', function () {
  let _this = $(this),
    color = $(this).val();

  _this.parent().find('input[type=color]').val(color);
  if (window['setColor']) {
    window.setColor(_this.attr('name'), color);
  }
});
