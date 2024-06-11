import { select2Standard, select2Template } from '../configs/select2-config';
import { generateCouponCode } from '../app/randoms';
import { initDatepicker } from '../plugins/datepicker/datepicker';
import { toFaNumber } from '../app/number-formatters.js';

const TOOLTIP_SHOW_TASKS = 'نمایش همه تسک‌ها';
const TOOLTIP_HIDE_TASKS = 'بستن همه تسک‌ها';
const ERROR_MESSAGE = 'خطایی رخ داده است';
const SELECTOR_TASK_ITEM = '.task-item';
const SELECTOR_RELATED_TO = '.related_to';
const SELECTOR_COUPON_FORM = '.coupon-form .reload-coupon-code';
const SELECTOR_FA_NUMBER = '.fa-number';
const SELECTOR_STATE = 'select[name=state], input[name=state]';
const SELECTOR_TABS_MODAL = '[data-jsc=tabs-modal] .board-tabs-vertical .item';
const SELECTOR_SHOW_ALL_TASK = '.show-all-task';
const SELECTOR_LEVELS_MENU = '.levels .menu .level, .levels .item';
const SELECTOR_USERS_REFER = 'select.users-refer';
const SELECTOR_USERS_EDIT = '.open-tab-user-edit';
const SELECTOR_USERS_EDIT_BTN = '.tab-user-edit';

const initializeSelect2 = () => {
    select2Template();
    select2Standard();

    $(document).on('change', SELECTOR_RELATED_TO, function () {
        updateRelatedTo($(this));
    });
};

const updateRelatedTo = (_this) => {
    const value = _this.val();
    if (value === null) return;

    const values = value.split(',');
    _this.parent().find('input[name=entity_type]').val(values[0]);
    _this.parent().find('input[name=entity_id]').val(values[1]);
};

const toggleCollapseTasks = (collapseState) => {
    if (collapseState === 'add-class') {
        $('.board-list-card').addClass('collapsed');
        return 'remove-class';
    } else {
        $('.board-list-card').removeClass('collapsed');
        return 'add-class';
    }
};

const handleStateChange = (_this) => {
    const value = _this.val();
    const form = _this.closest('form');
    const isNeedToHideFollowupDate = _this.find('option[value=' + value + ']').hasClass('hidden-followup-date') || _this.hasClass('hidden-followup-date');
    const isNeedToReplaceFollowupDate = _this.find('option[value=' + value + ']').hasClass('replace-followup-date') || _this.hasClass('replace-followup-date');

    if (isNeedToHideFollowupDate) {
        form.find('input[name=next_followup_date]').addClass('d-none');
        form.find('select[name=failureReason]').addClass('d-none');
    } else {
        form.find('input[name=next_followup_date]').removeClass('d-none');
    }

    if (isNeedToReplaceFollowupDate) {
        form.find('input[name=next_followup_date]').addClass('d-none');
        form.find('select[name=failureReason]').removeClass('d-none');
    } else if (!isNeedToHideFollowupDate) {
        form.find('input[name=next_followup_date]').removeClass('d-none');
        form.find('select[name=failureReason]').addClass('d-none');
    }
};

const initializeHandlers = () => {
    let collapseAllTasksState = 'add-class';

    $(document).on('click', '.collapse-all-tasks', function () {
        $(this).children().toggleClass('d-none');
        collapseAllTasksState = toggleCollapseTasks(collapseAllTasksState);
        $(this).attr('data-tooltip', collapseAllTasksState === 'add-class' ? TOOLTIP_SHOW_TASKS : TOOLTIP_HIDE_TASKS);
    });

    $(document).on('click', SELECTOR_TASK_ITEM, function () {
        const target = $(this).data('target');
        $(target).addClass('show').show();
    });

    $(document).on('click', SELECTOR_COUPON_FORM, function (e) {
        e.preventDefault();
        e.stopPropagation();

        const label = $(this).parent().parent().find('input[name=label]');
        label.val(generateCouponCode(label.data('name')));
    });

    $(SELECTOR_FA_NUMBER).each(function (index, elm) {
        $(elm).text(toFaNumber($(elm).text()));
    });

    $(document).on('change', SELECTOR_STATE, function () {
        handleStateChange($(this));
    });

    $(document).on('click', SELECTOR_TABS_MODAL, function (e) {
        e.preventDefault();
        const parent = $(this).closest("[data-jsc=tabs-modal]");
        parent.find('.board-tabs-vertical .item').removeClass('active');
        $(this).addClass('active');
        parent.find(".tab-contents > .tab-content").removeClass('active');
        parent.find(".tab-contents > .tab-content:eq(" + (($(this).index()) - 1) + ")").addClass('active');
    });

    $(document).on('change', SELECTOR_SHOW_ALL_TASK, function () {
        if (this.checked) {
            $('.tasks > div:not(:first-child)').addClass('d-none');
            $('.tasks > div.other-task').removeClass('d-none');
        } else {
            $('.tasks > div.other-task').addClass('d-none');
            $('.tasks > div:not(:first-child):not(.other-task)').removeClass('d-none');
        }
    });

    $(document).on('click', SELECTOR_LEVELS_MENU, function () {
        const target = $(this).data('target');
        $('.all-progress .progress-level').addClass('d-none');
        $('.all-progress .' + target).removeClass('d-none');
    });

    $(document).on('change', SELECTOR_USERS_REFER, function () {
        const name = $(this).find('option:selected').text();
        $(this).closest('form').find('textarea[name=result]').val('انتقال به ' + name);
    });

    $(document).on('click', SELECTOR_USERS_EDIT, function () {
        $(this)
            .parent()
            .parent()
            .find(SELECTOR_USERS_EDIT_BTN)
            .trigger('click');
    });
};

const afterLoadTaskModal = (data) => {
    const target = data.tag.data('target');
    $(target).html(data.response.html);
    initDatepicker();
    initializeSelect2();
    $('form.coupon-form.new input[name=label]').each(function (index, elm) {
        $(elm).val(generateCouponCode($(elm).data('name')));
    });
};

const afterSelectedUser = (data) => {
    const target = data.tag.data('target');
    $(target).html(data.response.html);
    initDatepicker();
    initializeSelect2();
};

const reloadCurrentTask = (data) => {
    const tab = $(data.tag).data('tab');
    const reloadBtn = $('.reload-current-task');
    const ajaxData = reloadBtn.data('ajax');
    let route = ajaxData.route;

    if (tab) {
        route = route + '?tab=' + tab;
        ajaxData.route = route;
        reloadBtn.attr('data-ajax', JSON.stringify(ajaxData));
    }
    reloadBtn.trigger("click");
};

const taskAfterFailedAction = (data) => {
    const response = data.response;
    data.tag.find('#response-message').html('<div class="alert bg-danger" style="line-height:34px">' + response.message + '</div>');
};

window.reloadCurrentTask = reloadCurrentTask;
window.taskAfterFailedAction = taskAfterFailedAction;
window.afterLoadTaskModal = afterLoadTaskModal;
window.afterSelectedUser = afterSelectedUser;

$(function () {
    initializeSelect2();
    updateRelatedTo($(SELECTOR_RELATED_TO));
    initializeHandlers();
});
