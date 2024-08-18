$(function () {
  $(document).on('submit', '.search-js', function (e) {
    e.preventDefault();
  });
  $(document).on('keyup', '.search-js input[name=s]', function (e) {
    e.preventDefault();
    let _this = $(this),
      searchKey = _this.val();

    if (searchKey == '') {
      $('.content .padding-x > .nestable').show();
      $('.content .nestable')
        .removeClass('active')
        .removeClass('active-nestable');
      return;
    }

    let elements = $(
      '.nestable > .list-row .scrollable div:first-child .title:contains("' +
        searchKey +
        '")',
    )
      .parent()
      .parent()
      .parent()
      .parent()
      .parent();

    $('.content > .padding-x > .nestable').hide();
    $('.content .nestable')
      .removeClass('active')
      .removeClass('active-nestable');
    $.each(elements, function (index, item) {
      let _item = $(item);
      let id = _item.data('id').toString();

      if (id.length <= 2) {
        $('.nestable[data-id=' + id + ']').show();
      }

      while (id.length > 2) {
        id = id.substring(0, id.length - 2);
        item = $('.nestable[data-id=' + id + ']');
        item.addClass('active');
        item.addClass('active-nestable');
        if (id.length <= 2) {
          item.show();
        }
        let listItem = item.find('> .nestable');
        listItem.addClass('active');
      }
    });
  });
});
