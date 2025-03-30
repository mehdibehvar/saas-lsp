import { toast } from '../app/toast';
import { unmountApp } from '../app/vuejs/themes/second-vue-app';

let updateTagsRunning = false;

export default function userTagsEvent() {
  const userTagsInputs = $('input.user-tags');
  if (userTagsInputs.length === 0) return;

  $(document).on('change', 'input.user-tags', function () {
    const _this = $(this);
    const form = _this.closest('form');

    if (updateTagsRunning) {
      _this[0].checked = !_this[0].checked;
      return;
    }

    const currentCheckedCount = $('input.user-tags:checked').not(_this).length;
    if (_this.is(':checked') && currentCheckedCount >= 3) {
      _this[0].checked = false;
      toast('شما حداکثر ۳ گزینه می‌توانید انتخاب کنید!', 'danger');
      return;
    }

    updateTagsRunning = true;
    _this.parent().toggleClass('checked', _this.is(':checked'));
    clearTimeout(form.data('submitTimeout'));
    const timeout = setTimeout(() => {
      form.submit();
    }, 100);

    form.data('submitTimeout', timeout);
  });
}

const userTagsLoading = (data) => {
  if (!data?.tag) return;

  unmountApp();
  const target = $(data.tag.data('target'));

  target.html(
    '<div class="d-flex h-100"><span class="spinner md m-auto text-center"></span></div>',
  );
};

const afterLoadUserTags = (data) => {
  const target = data.tag.data('target');
  $(target).html(data.response);
  userTagsEvent();
};

const updateTags = (data) => {
  const html = data.response.result.tags
    .map(
      (tag) =>
        `<div class="board-badge bg-secondary-7 text-secondary-85">${tag.name_fa}</div>`,
    )
    .join('');

  $('.user-tags-container .tags').html(html);

  // Update the selectedIds parameter in the ajax button's URL
  const actionBtn = $('.action-btn[data-jsc="ajax-request"]');
  const ajaxData = actionBtn.data('ajax');
  if (ajaxData && ajaxData.route) {
    const url = new URL(ajaxData.route);
    const selectedIds = data.response.result.tags
      .map((tag) => tag.id)
      .join(',');
    url.searchParams.set('selectedIds', selectedIds);
    ajaxData.route = url.toString();
    actionBtn.attr('data-ajax', JSON.stringify(ajaxData));
  }

  updateTagsRunning = false;
};

window.userTagsLoading = userTagsLoading;
window.afterLoadUserTags = afterLoadUserTags;
window.updateTags = updateTags;
