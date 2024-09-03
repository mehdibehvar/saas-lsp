$(function () {
  $('.list-row .scrollable').scroll(function () {
    let header = $(this).parent().parent().parent().find('.list-row');
    let headerScrollable = header.find('.scrollable');
    let scrollLeft = $(this).scrollLeft();
    headerScrollable.animate(
      {
        scrollLeft: scrollLeft + 'px',
      },
      0,
    );
  });
});
