import { initTable } from './modules/table.js';
import {
  checkSelectedRows,
  showTasksByPeriod,
  toggleCheckboxes,
  updateRowCount,
  updateSelectAllCheckbox,
  updateSelectedCount,
  updateTotalSelectedCount,
} from './modules/utils';

function updateTaskIds(_this) {
  const tasksInput = $('input[type=hidden][name=task_ids]'),
    inputs = _this.closest('#task-table').find('input[name=tasks]:visible');

  if (_this.prop('checked')) {
    const values = $.map(inputs, function (elm) {
      return elm.value;
    });
    tasksInput.val(values.join(','));
  } else {
    tasksInput.val('');
  }
}

function beforeDispatch(response) {
  const form = response.tag;
  if (form.length === 0 || form.find('button[type=submit]').length === 0)
    return;
  form
    .find('button[type=submit]')
    .addClass('spinner-left success')
    .attr('disabled', 'disabled')
    .text('در حال توزیع ...');
  form.find('button[type=submit] > i').remove();
}

function afterFailedDispatch(response) {
  const form = response.tag;

  form
    .find('button[type=submit]')
    .removeClass('spinner-left')
    .removeClass('success')
    .attr('disabled', false)
    .text('توزیع');
}

const updateSidebarState = () => {
  const selectAllCheckbox = document.getElementById('select-all-tr-checkbox');
  const table = document.querySelector('table.striped.primary');
  const showTasksByPeriodButton = document.getElementById(
    'show-tasks-by-period',
  );
  const tasksByPeriodResult = document.getElementById('tasks-by-period-result');

  if (selectAllCheckbox) {
    selectAllCheckbox.addEventListener('click', () => {
      toggleCheckboxes(selectAllCheckbox, table);
      showTasksByPeriod(table);
      checkSelectedRows(table);
    });
  }

  const checkboxes = table.querySelectorAll('.tr-checkbox');
  checkboxes.length > 0 &&
    checkboxes.forEach((checkbox) => {
      checkbox.addEventListener('change', () => {
        updateSelectedCount(table);
        updateSelectAllCheckbox(table);
        showTasksByPeriod(table);
        checkSelectedRows(table);
      });
    });

  if (showTasksByPeriodButton) {
    showTasksByPeriodButton.addEventListener('click', () => {
      showTasksByPeriod(table);
      if (tasksByPeriodResult.classList.contains('d-none')) {
        tasksByPeriodResult.classList.remove('d-none');
      } else {
        tasksByPeriodResult.classList.add('d-none');
      }
    });
  }

  updateRowCount(table);
  checkSelectedRows(table);
  updateTotalSelectedCount(table);
};

export const initializeManualPage = () => {
  if ($('.page-crm-manual-task-distribution').length > 0) {
    initTable();

    $('input[name=tasks]').length > 0 &&
      $(document).on('change', 'input[name=tasks]', function () {
        const _this = $(this);
        const value = _this.val();
        const tasksInput = $('input[type=hidden][name=task_ids]');
        let taskIds = tasksInput.val()
          ? tasksInput
              .val()
              .split(',')
              .filter((n) => n)
          : [];

        if (_this.prop('checked')) {
          value !== undefined && taskIds.push(value);
        } else {
          const index = taskIds.indexOf(value);
          if (index !== -1) {
            taskIds.splice(index, 1);
          }
        }

        tasksInput.val(taskIds.join(','));
      });

    $('#select-all-tr-checkbox').length > 0 &&
      $(document).on('change', '#select-all-tr-checkbox', function () {
        updateTaskIds($(this));
      });

    $('#tr-search-input').length > 0 &&
      $(document).on('keyup', '#tr-search-input', function () {
        updateTaskIds($('#task-table tr:first-of-type input[name=tasks]'));
      });

    $('.alert .close').length > 0 &&
      $(document).on('click', '.alert .close', function () {
        $(this).closest('.alert').remove();
      });

    updateSidebarState();
  }
};

window.beforeDispatch = beforeDispatch;
window.afterFailedDispatch = afterFailedDispatch;
