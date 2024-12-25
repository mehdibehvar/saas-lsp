
export const initializeListRowDropdown = () => {
    $(function ($) {
        // Open/close dropdown in list row
        $('.list-row .scrollable .dropdown').on('click', function () {
          $('.list-row .scrollable .dropdown').not(this).removeClass('show');
          listRowDropDown($(this));
        });
        $(window).on('scroll', function () {
          listRowDropDown();
        });
        $('.list-row .scrollable').on('scroll', function () {
          listRowDropDown();
        });
        function listRowDropDown(listRowTarget) {
          let listRow;
          if (listRowTarget) {
            listRow = listRowTarget;
          } else {
            listRow = $('.list-row .scrollable .dropdown.show');
          }

          let positionTop = listRow.offset()?.top;
          let positionLeft = listRow.offset()?.left;
          let height = listRow.outerHeight();
          let width = listRow.outerWidth();
          let menu = listRow.find('.menu');
          menu.css('top', positionTop - $(window).scrollTop() + height + 'px');
          if (listRow.hasClass('right')) {
            menu.css('left', positionLeft + (width - menu.outerWidth()) + 'px');
          } else if (listRow.hasClass('left')) {
            menu.css('left', positionLeft + 'px');
          }
        }
      });
}
