import { select2Standard } from '../../configs/select2-config';

$(function () {
  $(document).on('change', '.workflow-variable-type', function () {
    const _this = $(this),
      form = _this.closest('form');

    if (_this.val() === 'select') {
      form.find('.select-choices').removeClass('d-none');
    } else {
      form.find('.select-choices').addClass('d-none');
    }

    if (_this.val() === 'file') {
      form.find('.file').removeClass('d-none');
    } else {
      form.find('.file').addClass('d-none');
    }
  });

  $(document).on('click', '#add-item', function () {
    const wrapper = $('#dedicated-follower-items'),
      content = $(this)
        .parent()
        .find('.dedicated-follower-item:first-of-type')
        .clone(),
      counter = wrapper.find('.dedicated-follower-item').length,
      selects = content.find('select');
    selects.val('');
    selects.find('option').remove();
    content.find('.select2-container').remove();
    wrapper.data('counter', counter);

    selects.each(function (index, elm) {
      const _elm = $(elm);
      if (_elm.attr('name').indexOf('entity') != -1) {
        _elm.attr('name', `dedicated_owner_candidates[${counter}][entity]`);
      } else {
        _elm.attr('name', `dedicated_owner_candidates[${counter}][owners][]`);
      }
    });

    $('#dedicated-follower-items').append(content);
    select2Standard();
  });
});
export const initWorkflowVariableType = () => {
  if ($('.workflow-variable-type').length === 0) {
    return;
  }
  $('.workflow-variable-type').each(function (index, elm) {
    if ($(elm).val() == 'select') {
      $(elm).closest('form').find('.select-choices').removeClass('d-none');
    }
  });
};
