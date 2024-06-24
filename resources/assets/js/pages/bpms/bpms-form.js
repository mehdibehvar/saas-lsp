function updateDistributionPlanForm(selectedAlgorithm) {
    if (selectedAlgorithm === 'manual') {
        $('.distribution-plan-algorithm-2')
            .attr('disabled', true)
            .parent().parent()
            .addClass('d-none');

        $('#owner_candidates')
            .attr('disabled', true)
            .parent().parent()
            .addClass('d-none');

        $('#distribution_manager')
            .attr('disabled', false)
            .parent().parent()
            .removeClass('d-none');
    } else {
        $('.distribution-plan-algorithm-2')
            .attr('disabled', false)
            .parent().parent()
            .removeClass('d-none');

        $('#owner_candidates')
            .attr('disabled', false)
            .parent().parent()
            .removeClass('d-none');

        $('#distribution_manager')
            .attr('disabled', true)
            .parent().parent()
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
            form = _this.closest('form')

        if (_this.val() == 'select') {
            form.find('.select-choices').removeClass('d-none')
        } else {
            form.find('.select-choices').addClass('d-none')
        }
    });

    updateDistributionPlanForm($('.distribution-plan-algorithm-1').val());

    $(document).on('change', '.distribution-plan-algorithm-1', function () {
        updateDistributionPlanForm($(this).val());
    });
});
