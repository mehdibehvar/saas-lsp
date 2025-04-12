import {
  afterLoadModalInitSelect2,
  select2Standard,
  select2Template,
} from '../configs/select2-config';
import { generateCouponCode } from '../app/randoms';
import { initDatepicker } from '../plugins/datepicker/datepicker';
import { toFaNumber } from '../app/number-formatters.js';
import { request } from '../app/utilities/httpClient/httpClient';
import InfiniteScroll from '../app/utils/infinite-scroll';
import { v3handleError } from '../app/utilities/v3-errorHandler.js';
import { mountApp, unmountApp } from '../app/vuejs/themes/second-vue-app.js';
import { unmountAppByClosingTaskDetailsModal } from '../../../views/components/vue/invoice/useInvoice.js';
import { cleanErrorFields, createClientUrl } from '../app/utilities/common.js';
import stickyActionDisplay from '../app/dashboard/stickyAction-display';
import userTagsEvent from './user-tags';

const TOOLTIP_SHOW_TASKS = 'نمایش همه تسک‌ها';
const TOOLTIP_HIDE_TASKS = 'بستن همه تسک‌ها';
const SELECTOR_TASK_ITEM = '.task-item';
const SELECTOR_COUPON_FORM = '.coupon-form .reload-coupon-code';
const SELECTOR_FA_NUMBER = '.fa-number';
const SELECTOR_STATE = 'select[name=state], input[name=state]';
const SELECTOR_TABS_MODAL = '[data-jsc=tabs-modal] .board-tabs-vertical .item';
const SELECTOR_SHOW_ALL_TASK = '.show-all-task';
const SELECTOR_LEVELS_MENU = '.levels .menu .level, .levels .item';
const SELECTOR_USERS_REFER = 'select.users-refer';
const SELECTOR_USERS_EDIT = '.open-tab-user-edit';
const SELECTOR_USERS_EDIT_BTN = '.tab-user-edit';
const CREATE_TASK_FORM = '#create_task form';
const CREATE_TASK_USER_INPUT = '#create_task form select[name=user]';
const CREATE_TASK_MOBILE_INPUT = '#create_task form input[name=mobile]';
const CREATE_TASK_EMAIL_INPUT = '#create_task form input[name=email]';
const CREATE_TASK_OWNER_INPUT = '#create_task form select[name=owner]';
const CREATE_TASK_NAME_INPUT = '#create_task form input[name=full_name]';
const CREATE_TASK_ENTITY_INPUT = '#create_task form select.related_to';
const CREATE_TASK_ENTITY_TYPE_INPUT =
  '#create_task form input[name=entity_type]';
const CREATE_TASK_ENTITY_ID_INPUT = '#create_task form input[name=entity_id]';
const TASK_ASSIGNMENT_ROUTE =
  '#create_task form input[name=validate_task_assignment_route]';
const BOARD_LIST_CARDS = '.board-list-cards .simplebar-content-wrapper';
const REMOVE_FILTER_BTN = 'a.remove-filters';
const WORKFLOW_FORM_URL_GENERATOR = 'form#modal-generate-social-link';

let currentTaskMobile;
const initializeSelect2 = () => {
  $('#create_task .select2').select2();
  select2Template();
  select2Standard();
};

const toggleCollapseTasks = (collapseState) => {
  if (collapseState === 'add-class') {
    $('.board-list-card').addClass('collapsed');
    return 'remove-class';
  }
  $('.board-list-card').removeClass('collapsed');
  return 'add-class';
};

const handleStateChange = (_this) => {
  const value = _this.val();
  const form = _this.closest('form');
  const isNeedToHideFollowupDate =
    _this.find(`option[value=${value}]`).hasClass('hidden-followup-date') ||
    _this.hasClass('hidden-followup-date');
  const isNeedToReplaceFollowupDate =
    _this.find(`option[value=${value}]`).hasClass('replace-followup-date') ||
    _this.hasClass('replace-followup-date');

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

export const crmTasknitializeHandlers = () => {
  let collapseAllTasksState = 'add-class';

  $(document).on('click', '.collapse-all-tasks', function () {
    $(this).children().toggleClass('d-none');
    collapseAllTasksState = toggleCollapseTasks(collapseAllTasksState);
    $(this).attr(
      'data-tooltip',
      collapseAllTasksState === 'add-class'
        ? TOOLTIP_SHOW_TASKS
        : TOOLTIP_HIDE_TASKS,
    );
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
    const _this = $(this);
    const parent = _this.closest('[data-jsc=tabs-modal]');
    parent.find('.board-tabs-vertical .item').removeClass('active');
    _this.addClass('active');
    parent.find('.tab-contents > .tab-content').removeClass('active');

    let tabContentIndex = _this.index() - 1;
    if (_this.is('i')) {
      tabContentIndex = tabContentIndex + _this.parent().index();
    }
    parent
      .find(`.tab-contents > .tab-content:eq(${tabContentIndex})`)
      .addClass('active');
    if (_this.attr('id') === 'proforma-invoice-tab') {
      mountApp(currentTaskMobile);
    }
  });

  $(document).on('change', SELECTOR_SHOW_ALL_TASK, function () {
    if (this.checked) {
      $('.tasks > div:not(:first-child)').addClass('d-none');
      $('.tasks > div.other-task').removeClass('d-none');
    } else {
      $('.tasks > div.other-task').addClass('d-none');
      $('.tasks > div:not(:first-child):not(.other-task)').removeClass(
        'd-none',
      );
    }
  });

  $(document).on('click', SELECTOR_LEVELS_MENU, function () {
    const target = $(this).data('target');
    $('.cursor-pointer').each(function () {
      $(this).removeClass('active');
    });
    $(this).addClass('active');

    $('.all-progress .progress-level').addClass('d-none');
    $(`.all-progress .${target}`).removeClass('d-none');
  });

  $(document).on('change', SELECTOR_USERS_REFER, function () {
    const name = $(this).find('option:selected').text();
    $(this)
      .closest('form')
      .find('textarea[name=result]')
      .val(`انتقال به ${name}`);
  });

  $(document).on('click', SELECTOR_USERS_EDIT, function () {
    $(this).parent().parent().find(SELECTOR_USERS_EDIT_BTN).trigger('click');
  });

  $(document).on(
    'change',
    `${CREATE_TASK_USER_INPUT},${CREATE_TASK_MOBILE_INPUT},${
      CREATE_TASK_OWNER_INPUT
    },${CREATE_TASK_EMAIL_INPUT},${CREATE_TASK_NAME_INPUT},${
      CREATE_TASK_ENTITY_INPUT
    }`,
    // eslint-disable-next-line max-lines-per-function
    async function () {
      const form = $(CREATE_TASK_FORM);
      if (form.data('in-processing')) {
        return;
      }
      form.data('in-processing', true);

      const user = $(CREATE_TASK_USER_INPUT).val(),
        mobile = $(CREATE_TASK_MOBILE_INPUT).val(),
        email = $(CREATE_TASK_EMAIL_INPUT).val(),
        owner = $(CREATE_TASK_OWNER_INPUT).val(),
        name = $(CREATE_TASK_NAME_INPUT).val(),
        route = $(TASK_ASSIGNMENT_ROUTE).val(),
        entityType = $(CREATE_TASK_ENTITY_TYPE_INPUT).val(),
        entityId = $(CREATE_TASK_ENTITY_ID_INPUT).val(),
        data = {
          user: user,
          mobile: mobile,
          email: email,
          owner: owner,
          full_name: name,
          entity_type: entityType,
          entity_id: entityId,
        };

      if (route === undefined) {
        form.data('in-processing', false);
        return;
      }

      if (!name || !mobile || !owner) {
        form.data('in-processing', false);
        return;
      }

      const response = await request('post', route, data, {});
      cleanErrorFields(form);
      if (
        response.status === true ||
        response.success ||
        response.status === 200
      ) {
        $('#response-message .alert').addClass('d-none').html('');
        form.find('button[type=submit]').attr('disabled', false);
      } else {
        const data = { response: response, tag: form };
        manualTaskAfterFailedAction(data);
        form.find('button[type=submit]').attr('disabled', true);
      }

      form.data('in-processing', false);
    },
  );

  new InfiniteScroll(BOARD_LIST_CARDS, {
    boardListClass: '.board-list-cards',
    contentSelector: '.simplebar-content',
    targetSelector: '.target-selector',
    offset: 120,
  });

  $(document).on('click', REMOVE_FILTER_BTN, function (e) {
    e.preventDefault();

    document.cookie =
      'crm_scope_filter=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
    window.location.href = this.href;
  });

  unmountAppByClosingTaskDetailsModal();

  $(document).on('change', '#predefined-message', function () {
    const _this = $(this),
      variables = _this.data('variables');
    let message = _this.val();

    for (const key in variables) {
      const value = variables[key];
      message = message.replace(key, value);
    }

    $('#notice-message').val(message);
  });

  $(document).on('change', '.show-message-form', function () {
    const predefinedMessage = $('#predefined-message');
    const noticeMessageParent = $('#notice-message').parent();
    const isChecked = this.checked;

    predefinedMessage.prop('disabled', !isChecked);
    noticeMessageParent.toggleClass('d-none', !isChecked);
  });

  $(document).on('change', WORKFLOW_FORM_URL_GENERATOR, function (e) {
    e.preventDefault();
    const _this = $(this);
    const data = _this.serializeArray();
    const eiItem = data.find((item) => item.name === 'ei');
    if (!eiItem || eiItem.value === undefined || eiItem.value == '') {
      return;
    }

    const keysToIgnore = ['slug'];
    const filteredData = data.filter(
      (item) => item.value !== '' && !keysToIgnore.includes(item.name),
    );
    const queryParam = filteredData
      .map(
        (item) =>
          `${encodeURIComponent(item.name)}=${encodeURIComponent(item.value)}`,
      )
      .join('&');
    const slugItem = data.find((item) => item.name === 'slug');
    const slug = slugItem ? slugItem.value : '';
    const url = createClientUrl(`form/${slug}`, `?${queryParam}`);

    _this.find('button').attr('disabled', false).attr('data-value', url);
  });
};

const afterLoadTaskModal = (data) => {
  currentTaskMobile = data.response.mobile;
  const target = data.tag.data('target');
  $(target).html(data.response.html);
  if ($(target).is(':hidden')) {
    $(target).fadeIn(200).css('display', 'flex');
  }
  initDatepicker();
  afterLoadModalInitSelect2('#task-details');
  $('form.coupon-form.new input[name=label]').each(function (index, elm) {
    $(elm).val(generateCouponCode($(elm).data('name')));
  });
  stickyActionDisplay();
  userTagsEvent();
};

const afterGloballySearch = (data) => {
  const target = data.tag.data('target');
  $(target).html(data.response.html);

  setTimeout(() => {
    new InfiniteScroll(BOARD_LIST_CARDS, {
      boardListClass: '.board-list-cards',
      contentSelector: '.simplebar-content',
      targetSelector: '.target-selector',
      offset: 120,
    });
  }, 0);
};

const taskModalLoading = (data) => {
  unmountApp();
  const tag = data.tag,
    target = $(tag.data('target'));

  target.html(
    '<div class="d-flex h-100"><span class="spinner lg m-auto text-center"></span></div>',
  );
};

const afterSelectedUser = (data) => {
  const target = data.tag.data('target');
  $(target).html(data.response.html);
  $(CREATE_TASK_MOBILE_INPUT).trigger('change');
  initDatepicker();
  initializeSelect2();
};

const reloadCurrentTask = (data) => {
  const tab = $(data.tag).data('tab');
  const reloadBtn = $('.reload-current-task');
  const ajaxData = reloadBtn.data('ajax');
  let route = ajaxData.route;

  if (tab) {
    route = `${route}?tab=${tab}`;
    ajaxData.route = route;
    reloadBtn.attr('data-ajax', JSON.stringify(ajaxData));
  }
  reloadBtn.trigger('click');
};

const taskAfterFailedAction = (data) => {
  const response = data.response;
  const form = data.tag;
  form.find('.error-field').each(function () {
    const errField = $(this);
    errField.remove();
  });
  v3handleError(form, response);
};

const manualTaskAfterFailedAction = (data) => {
  v3handleError(data.tag, data.response);
};

window.reloadCurrentTask = reloadCurrentTask;
window.taskAfterFailedAction = taskAfterFailedAction;
window.manualTaskAfterFailedAction = manualTaskAfterFailedAction;
window.afterLoadTaskModal = afterLoadTaskModal;
window.afterSelectedUser = afterSelectedUser;
window.taskModalLoading = taskModalLoading;
window.afterGloballySearch = afterGloballySearch;
