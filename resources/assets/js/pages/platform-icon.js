$(function () {
  $(document).on('submit', '.search-js', function (e) {
    e.preventDefault();
  });
  $(document).on('change', '.search-js input[name=s]', function (e) {
    e.preventDefault();
    let _this = $(this),
      searchKey = _this.val();

    if (searchKey == '') {
      $('.content .card-grid-icons > div').show();
      return;
    }

    let elements = $(
      '.card-grid-icons > div[data-value*=' +
        searchKey +
        '], .card-grid-icons > div[data-code*=' +
        searchKey +
        '], .card-grid-icons > div[data-keywords*=' +
        searchKey +
        ']',
    );

    $('.card-grid-icons > div').hide();
    $.each(elements, function (index, item) {
      $(item).show();
    });
  });
});
