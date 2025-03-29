import { toast } from '../app/toast';
import { unmountApp } from '../app/vuejs/themes/second-vue-app';

// eslint-disable-next-line no-unused-vars
let updateTagsRunning = false;
export default function userTagsEvent() {
  if ($('input.user-tags').length > 0) {
    $(document).on('change', 'input.user-tags', function () {
      const _this = $(this);
      if (updateTagsRunning) {
        _this[0].checked = !_this.is(':checked');
        return;
      }
      updateTagsRunning = true;
      const selectedCount = $('input.user-tags:checked').length;
      const form = _this.closest('form');

      if (selectedCount > 3) {
        _this[0].checked = false;
        toast('شما حداکثر ۳ گزینه می‌توانید انتخاب کنید!', 'danger');
        updateTagsRunning = false;
        return;
      }

      if (_this.is(':checked')) {
        _this.parent().addClass('checked');
      } else {
        _this.parent().removeClass('checked');
      }

      clearTimeout(form.data('submitTimeout'));
      const timeout = setTimeout(() => {
        form.submit();
      }, 100);

      form.data('submitTimeout', timeout);
    });
  }
}

const userTagsLoading = (data) => {
  unmountApp();
  const tag = data.tag,
    target = $(tag.data('target'));

  target.html(
    '<div class="d-flex h-100"><span class="spinner md m-auto text-center"></span></div>',
  );
};

const afterLoadUserTags = (data) => {
  const target = data.tag.data('target');
  $(target).html(data.response);
  // $('.user-tags-container .tags').html();
  userTagsEvent();
};

const updateTags = (data) => {
  let html = '';
  const tags = data.response['result']['tags'];
  for (let i = 0; tags.length > i; ++i) {
    html += `<div class="board-badge bg-secondary-7 text-secondary-85">${tags[i]['name_fa']}</div>`;
  }
  $('.user-tags-container .tags').html(html);
  updateTagsRunning = false;
};

window.userTagsLoading = userTagsLoading;
window.afterLoadUserTags = afterLoadUserTags;
window.updateTags = updateTags;
