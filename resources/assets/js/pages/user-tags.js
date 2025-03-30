import { toast } from '../app/toast';
import { unmountApp } from '../app/vuejs/themes/second-vue-app';

let updateTagsRunning = false;
let pendingRequest = null;

export default function userTagsEvent() {
  const userTagsInputs = $('input.user-tags');
  if (userTagsInputs.length === 0) return;

  $(document).on('change', 'input.user-tags', async function (e) {
    e.preventDefault();
    const _this = $(this);
    const form = _this.closest('form');

    if (updateTagsRunning) {
      _this[0].checked = !_this[0].checked;
      return;
    }

    const currentCheckedCount = $('input.user-tags:checked').not(_this).length;
    if (currentCheckedCount >= 3) {
      _this[0].checked = false;
      toast('شما حداکثر ۳ گزینه می‌توانید انتخاب کنید!', 'danger');
      return;
    }

    try {
      updateTagsRunning = true;
      _this.parent().toggleClass('checked', _this.is(':checked'));

      if (pendingRequest) {
        clearTimeout(pendingRequest);
      }

      pendingRequest = setTimeout(() => {
        submitForm(form)
          .catch((error) => {
            console.error('Error submitting form:', error);
            toast('خطا در ارسال اطلاعات', 'danger');
          })
          .finally(() => {
            updateTagsRunning = false;
            pendingRequest = null;
          });
      }, 300);
    } catch (error) {
      console.error('Error:', error);
      updateTagsRunning = false;
      _this[0].checked = !_this[0].checked;
      toast('خطا در پردازش درخواست', 'danger');
    }
  });
}

async function submitForm(form) {
  return new Promise((resolve, reject) => {
    form.submit();
    resolve();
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
