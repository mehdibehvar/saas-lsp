$(function () {
  $('.article-type').change(function () {
    const type = $(this).val();
    const terminologyOptionEl = $('#terminology_options');
    if (type === 'terminology' || type === 'encyclopedia') {
      terminologyOptionEl.removeClass('d-none');
      terminologyOptionEl.addClass('d-block');
    } else {
      terminologyOptionEl.removeClass('d-block');
      terminologyOptionEl.addClass('d-none');
    }
  });
});
