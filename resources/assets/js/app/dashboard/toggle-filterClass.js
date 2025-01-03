export const initFilterBtn = () => {
  if ($('.filter-btn').length === 0) {
    return;
  }
  $('.filter-btn').on('click', function () {
    $('.filter-content').toggleClass('d-none');
  });
};
