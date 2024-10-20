import { initTable } from './modules/table.js';

function updateTaskIds(_this) {
    let tasksInput = $('input[type=hidden][name=task_ids]'),
        inputs = _this.closest('#task-table').find('input[name=tasks]:visible');

    if (_this.prop('checked')) {
        let values = $.map(inputs, function (elm) {
            return elm.value;
        });
        tasksInput.val(values.join(','));
    } else {
        tasksInput.val('');
    }
}

function beforeDispatch(response) {
    let form = response.tag;

    form.find('button[type=submit]')
        .addClass('spinner-left success')
        .attr('disabled', 'disabled')
        .text('در حال توزیع ...');
    form.find('button[type=submit] > i')
        .remove();
}

function afterFailedDispatch(response) {
    let form = response.tag;

    form.find('button[type=submit]')
        .removeClass('spinner-left').removeClass('success')
        .attr('disabled', false)
        .text('توزیع');
}

document.addEventListener('DOMContentLoaded', () => {
  initTable();

  $(document).on('change', 'input[name=tasks]', function () {
    let _this = $(this),
      value = _this.val(),
      tasksInput = $('input[type=hidden][name=task_ids]'),
      taskIds = tasksInput.val()?.split(',');
    taskIds = taskIds.filter((n) => n);

    if (_this.prop('checked')) {
      taskIds.push(value);
    } else {
      let index = taskIds.indexOf(value);
      if (index !== -1) {
        taskIds.splice(index, 1);
      }
    }

    tasksInput.val(taskIds.join(','));
  });

  $(document).on('change', '#select-all-tr-checkbox', function () {
      updateTaskIds($(this));
  });

  $(document).on('keyup', '#tr-search-input', function () {
      updateTaskIds($('#task-table tr:first-of-type input[name=tasks]'));
  });

  $(document).on('click', '.alert .close', function () {
      $(this).closest('.alert').remove();
  });
});

window.beforeDispatch = beforeDispatch;
window.afterFailedDispatch = afterFailedDispatch;
