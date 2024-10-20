const fallbackCopyTextToClipboard = (value) => {
  const textArea = document.createElement('textarea');
  textArea.value = value;
  document.body.appendChild(textArea);
  textArea.select();
  document.execCommand('copy');
  document.body.removeChild(textArea);
};

$(function () {
  $(document).on('click', '[data-jsc=copy]', function (e) {
    e.stopPropagation();
    e.preventDefault();
    const _this = $(this),
      value = _this.attr('data-value');

    const copyContent = async () => {
      if (navigator.clipboard) {
        try {
          await navigator.clipboard.writeText(value);
          _this.addClass('text-success');
          toast('با موفقیت کپی شد', 'success', 2000);
        } catch (err) {
          console.error('Failed to copy: ', err);
        } finally {
          _this.removeClass('text-success');
        }
      } else {
        fallbackCopyTextToClipboard(value);
        _this.addClass('text-success');
        toast('با موفقیت کپی شد', 'success', 2000);
        setTimeout(() => _this.removeClass('text-success'), 2000);
      }
    };
    copyContent();
  });
});
