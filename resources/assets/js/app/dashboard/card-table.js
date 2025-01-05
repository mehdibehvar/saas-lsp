export const initCardTable = () => {
  const cardTable = $('.card-table');
  if (cardTable.length === 0) {
    return;
  }
  $('.card-table .activable .header label').on('click', function (e) {
    e.preventDefault();
    let parent = $(this).closest('.activable');
    parent.toggleClass('disable');
    let checkBox = parent.find('input');
    checkBox.prop('checked', !checkBox.is(':checked'));
    console.log(checkBox);
  });
};
