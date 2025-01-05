export const initListRowSearch = () => {
  if ($('#search').length === 0) {
    return;
  }
  $('#search').on('input', function () {
    let searchText = $(this).val().toLowerCase();
    $('.list-row').each(function () {
      let code = $(this).find('input[name="code"]').val().toLowerCase();
      let description = $(this)
        .find('input[name="description"]')
        .val()
        .toLowerCase();
      let entityTitle = $(this)
        .find('.select2 option:selected')
        .text()
        .toLowerCase();
      if (
        code.includes(searchText) ||
        description.includes(searchText) ||
        entityTitle.includes(searchText)
      ) {
        $(this).show();
      } else {
        $(this).hide();
      }
    });
  });
};
