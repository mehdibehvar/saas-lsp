import {initTable} from './modules/table.js';

document.addEventListener('DOMContentLoaded', () => {
    initTable();

    $(document).on('change', 'input[name=tasks]', function () {
        let value = this.value,
            tasksInput = $('input[type=hidden][name=task_ids]'),
            taskIds = tasksInput.val()?.split(',');
        taskIds = taskIds.filter(n => n);

        if ($(this).prop('checked')) {
            taskIds.push(value)
        } else {
            let index = taskIds.indexOf(value);
            if (index !== -1) {
                taskIds.splice(index, 1);
            }
        }

        tasksInput.val(taskIds.join(','));
    });
});
