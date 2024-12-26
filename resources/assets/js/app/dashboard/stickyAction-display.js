export default function stickyActionDisplay() {
  $('.sticky-action .action-btn').on('click', function () {
    $(this.parentNode).toggleClass('show');
  });
  $('body').on('click', function (event) {
    if (
      !$(event.target).is(
        '.sticky-action,.sticky-action *,.pdp-default,.pdp-default *,.yearSelect,.yearSelect *,.monthSelect,.monthSelect *,.pdp-header, .pdp-header *, .pdp-footer, .pdp-footer *',
      )
    ) {
      $('.sticky-action').removeClass('show');
    }
  });
}
