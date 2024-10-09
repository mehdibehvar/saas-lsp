import { select2Standard } from '../../configs/select2-config';

function updateDistributionPlanForm(selectedAlgorithm) {
  if (selectedAlgorithm === 'manual') {
    $('#owner_candidates')
      .attr('disabled', true)
      .parent()
      .parent()
      .addClass('d-none');

    $('#distribution_manager')
      .attr('disabled', false)
      .parent()
      .parent()
      .removeClass('d-none');
  } else {
    $('#owner_candidates')
      .attr('disabled', false)
      .parent()
      .parent()
      .removeClass('d-none');

    $('#distribution_manager')
      .attr('disabled', true)
      .parent()
      .parent()
      .addClass('d-none');
  }
}

$(function () {
  $('.workflow-variable-type').each(function (index, elm) {
    if ($(elm).val() == 'select') {
      $(elm).closest('form').find('.select-choices').removeClass('d-none');
    }
  });

  $(document).on('change', '.workflow-variable-type', function () {
    let _this = $(this),
      form = _this.closest('form');

    if (_this.val() == 'select') {
      form.find('.select-choices').removeClass('d-none');
    } else {
      form.find('.select-choices').addClass('d-none');
    }
  });

  updateDistributionPlanForm($('.distribution-plan-algorithm-1').val());

  $(document).on('change', '.distribution-plan-algorithm-1', function () {
    updateDistributionPlanForm($(this).val());
  });

  $(document).on('click', '#add-item', function () {
    let wrapper = $('#dedicated-follower-items'),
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
        let _elm = $(elm);
        if (_elm.attr('name').indexOf('entity') != -1) {
            _elm.attr('name', 'dedicated_owner_candidates[' + counter + '][entity]')
        } else {
            _elm.attr('name', 'dedicated_owner_candidates[' + counter + '][owners][]')
        }
    });

    $('#dedicated-follower-items').append(content);
    select2Standard();
  });
});
