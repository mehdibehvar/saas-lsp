$(function () {
  $(document).on('click', '.accordions .accordion .label', function () {
    let _this = $(this);

    _this.closest('.accordion').toggleClass('expanded');
    $('.accordions .accordion')
      .not(_this.closest('.accordion'))
      .removeClass('expanded');
  });

  $(document).on(
    'click',
    '.classic-accordions .classic-accordion .header',
    function () {
      let _this = $(this);

      _this.closest('.classic-accordion').toggleClass('expanded');
      $('.classic-accordions .classic-accordion')
        .not(_this.closest('.classic-accordion'))
        .removeClass('expanded');
    },
  );
});
